<?php

namespace DigitalSloth\ZnnPhp;

use DigitalSloth\ZnnPhp\Exceptions\ApiException;
use DigitalSloth\ZnnPhp\Exceptions\HttpException;
use DigitalSloth\ZnnPhp\Exceptions\TransactionException;
use DigitalSloth\ZnnPhp\Model\Embedded\GetRequiredPowParam;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Model\Primitives\HashHeight;
use DigitalSloth\ZnnPhp\Providers\Accelerator;
use DigitalSloth\ZnnPhp\Providers\Bridge;
use DigitalSloth\ZnnPhp\Providers\Htlc;
use DigitalSloth\ZnnPhp\Providers\Ledger;
use DigitalSloth\ZnnPhp\Providers\Liquidity;
use DigitalSloth\ZnnPhp\Providers\Pillar;
use DigitalSloth\ZnnPhp\Providers\Raw;
use DigitalSloth\ZnnPhp\Providers\Plasma;
use DigitalSloth\ZnnPhp\Providers\Sentinel;
use DigitalSloth\ZnnPhp\Providers\Spork;
use DigitalSloth\ZnnPhp\Providers\Stake;
use DigitalSloth\ZnnPhp\Providers\Stats;
use DigitalSloth\ZnnPhp\Providers\Swap;
use DigitalSloth\ZnnPhp\Providers\Token;
use DigitalSloth\ZnnPhp\Wallet\KeyPair;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;

class Zenon
{
    public Accelerator $accelerator;

    public Bridge $bridge;

    public Htlc $htlc;

    public Ledger $ledger;

    public Liquidity $liquidity;

    public Pillar $pillar;

    public Plasma $plasma;

    public Sentinel $sentinel;

    public Spork $spork;

    public Stake $stake;

    public Stats $stats;

    public Swap $swap;

    public Token $token;

    private Raw $raw;

    private ?\Closure $powProvider = null;

    public function __construct(
        string $nodeUrl = 'http://127.0.0.1:35997',
        private readonly int $chainIdentifier = AccountBlockTemplate::DEFAULT_CHAIN_IDENTIFIER,
        ?ClientInterface $httpClient = null,
    ) {
        if (! in_array(strtolower((string) parse_url($nodeUrl, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            throw new \InvalidArgumentException("invalid node url $nodeUrl; should start with http:// or https://");
        }

        $client = $httpClient ?? new Client(['base_uri' => $nodeUrl]);

        $this->accelerator = new Accelerator($client);
        $this->bridge = new Bridge($client);
        $this->htlc = new Htlc($client);
        $this->ledger = new Ledger($client);
        $this->liquidity = new Liquidity($client);
        $this->pillar = new Pillar($client);
        $this->plasma = new Plasma($client);
        $this->sentinel = new Sentinel($client);
        $this->spork = new Spork($client);
        $this->stake = new Stake($client);
        $this->stats = new Stats($client);
        $this->swap = new Swap($client);
        $this->token = new Token($client);
        $this->raw = new Raw($client);
    }

    /**
     * Sends one JSON-RPC call and returns its decoded result. With $associative false, JSON objects decode as stdClass, so an empty object stays distinct from an empty array.
     *
     * @param list<mixed> $params
     * @throws HttpException|ApiException
     */
    public function request(string $method, array $params = [], bool $associative = true): mixed
    {
        return $this->raw->call($method, $params, $associative);
    }

    /**
     * Sets the proof-of-work provider, a callable receiving the pow hash hex and the difficulty and returning the nonce hex. Null restores the built-in generator.
     */
    public function setPowProvider(?callable $provider): void
    {
        $this->powProvider = $provider === null ? null : \Closure::fromCallable($provider);
    }

    /**
     * Fills in the chain position, plasma, proof-of-work, hash and signature of a block.
     *
     * @throws TransactionException|HttpException|ApiException
     */
    public function prepareBlock(AccountBlockTemplate $block, KeyPair $keyPair): AccountBlockTemplate
    {
        $block->address = $keyPair->getAddress();
        $block->publicKey = $keyPair->getPublicKey();
        $block->chainIdentifier = $this->chainIdentifier;

        $frontier = $this->ledger->getFrontierAccountBlock($block->address);
        $momentum = $this->ledger->getFrontierMomentum();

        if ($frontier !== null) {
            $block->height = $frontier->height + 1;
            $block->previousHash = $frontier->hash;
        } else {
            $block->height = 1;
            $block->previousHash = Hash::empty();
        }

        $block->momentumAcknowledged = new HashHeight($momentum->hash, $momentum->height);

        if ($block->blockType->isReceive()) {
            $this->validateReceive($block);
        }

        $plasma = $this->plasma->getRequiredPoWForAccountBlock(
            new GetRequiredPowParam($block->address, $block->blockType, $block->toAddress, $block->data)
        );

        if ($plasma->requiredDifficulty > 0) {
            $difficulty = $plasma->requiredDifficulty;
            $block->fusedPlasma = $plasma->availablePlasma;
            $block->difficulty = $difficulty;

            if ($this->powProvider !== null) {
                $nonce = ($this->powProvider)($block->powHash()->toString(), $difficulty);

                if (! is_string($nonce) || ! Pow::isValid($block->powHash(), $nonce, $difficulty)) {
                    throw new TransactionException('invalid pow nonce from provider');
                }
            } else {
                $nonce = Pow::generate($block->powHash(), $difficulty);
            }

            $block->nonce = $nonce;
        } else {
            $block->fusedPlasma = $plasma->requiredFusedPlasma ?? $plasma->basePlasma;
            $block->difficulty = 0;
            $block->nonce = '0000000000000000';
        }

        $block->hash = $block->computeHash();
        $block->signature = $keyPair->sign($block->hash->core);

        return $block;
    }

    /**
     * Prepares, signs and publishes a block.
     *
     * @throws TransactionException|HttpException|ApiException
     */
    public function send(AccountBlockTemplate $block, KeyPair $keyPair): AccountBlockTemplate
    {
        return $this->ledger->publishRawTransaction($this->prepareBlock($block, $keyPair));
    }

    private function validateReceive(AccountBlockTemplate $block): void
    {
        if ($block->fromBlockHash->core === Hash::empty()->core) {
            throw new TransactionException('fromBlockHash cannot be empty for receive blocks');
        }

        $sendBlock = $this->ledger->getAccountBlockByHash($block->fromBlockHash);

        if ($sendBlock === null) {
            throw new TransactionException("send block not found: {$block->fromBlockHash}");
        }

        if (! $sendBlock->toAddress->equals($block->address)) {
            throw new TransactionException(
                "send block toAddress {$sendBlock->toAddress} does not match block address {$block->address}"
            );
        }

        if ($block->data !== '') {
            throw new TransactionException('receive blocks cannot have data');
        }
    }
}
