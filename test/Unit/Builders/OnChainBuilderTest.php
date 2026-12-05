<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Builders;

use DigitalSloth\ZnnPhp\Abi\Abi;
use DigitalSloth\ZnnPhp\Abi\Contracts\Accelerator as AcceleratorContract;
use DigitalSloth\ZnnPhp\Abi\Contracts\Pillar as PillarContract;
use DigitalSloth\ZnnPhp\Abi\Contracts\Plasma as PlasmaContract;
use DigitalSloth\ZnnPhp\Abi\Contracts\Stake as StakeContract;
use DigitalSloth\ZnnPhp\Model\Nom\AccountBlockTemplate;
use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Providers\Accelerator;
use DigitalSloth\ZnnPhp\Providers\Pillar;
use DigitalSloth\ZnnPhp\Providers\Plasma;
use DigitalSloth\ZnnPhp\Providers\Stake;
use DigitalSloth\ZnnPhp\Test\TestCase;
use GuzzleHttp\Client;
use phpseclib3\Math\BigInteger;

class OnChainBuilderTest extends TestCase
{
    public function testStakeCollectReward(): void
    {
        $fixture = $this->fixture('builders/stake-collect-reward.json');

        $this->assertMatchesChain($fixture, (new Stake(new Client()))->collectReward());
    }

    public function testPlasmaFuse(): void
    {
        $fixture = $this->fixture('builders/plasma-fuse.json');
        $decoded = $this->decode(new PlasmaContract(), 'Fuse', $fixture);

        $block = (new Plasma(new Client()))->fuse(Address::parse($decoded[0]), new BigInteger($fixture['amount']));

        $this->assertMatchesChain($fixture, $block);
    }

    public function testPillarDelegate(): void
    {
        $fixture = $this->fixture('builders/pillar-delegate.json');
        $decoded = $this->decode(new PillarContract(), 'Delegate', $fixture);

        $this->assertMatchesChain($fixture, (new Pillar(new Client()))->delegate($decoded[0]));
    }

    public function testStakeStake(): void
    {
        $fixture = $this->fixture('builders/stake-stake.json');
        $decoded = $this->decode(new StakeContract(), 'Stake', $fixture);

        $block = (new Stake(new Client()))->stake((int) $decoded[0], new BigInteger($fixture['amount']));

        $this->assertMatchesChain($fixture, $block);
    }

    public function testStakeCancel(): void
    {
        $fixture = $this->fixture('builders/stake-cancel.json');
        $decoded = $this->decode(new StakeContract(), 'Cancel', $fixture);

        $this->assertMatchesChain($fixture, (new Stake(new Client()))->cancel(Hash::parse($decoded[0])));
    }

    public function testAcceleratorCreateProject(): void
    {
        $fixture = $this->fixture('builders/accelerator-create-project.json');
        $decoded = $this->decode(new AcceleratorContract(), 'CreateProject', $fixture);

        $block = (new Accelerator(new Client()))->createProject(
            $decoded[0],
            $decoded[1],
            $decoded[2],
            new BigInteger($decoded[3]),
            new BigInteger($decoded[4]),
        );

        $this->assertMatchesChain($fixture, $block);
        $this->assertSame('100000000', $fixture['amount']);
    }

    public function testAcceleratorVoteByName(): void
    {
        $fixture = $this->fixture('builders/accelerator-vote-by-name.json');
        $decoded = $this->decode(new AcceleratorContract(), 'VoteByName', $fixture);

        $block = (new Accelerator(new Client()))->voteByName(Hash::parse($decoded[0]), $decoded[1], (int) $decoded[2]);

        $this->assertMatchesChain($fixture, $block);
    }

    private function decode(Abi $abi, string $method, array $fixture): array
    {
        $decoded = $abi->decode($method, base64_decode($fixture['data']));

        return array_map(fn (mixed $value) => $value instanceof BigInteger ? $value->toString() : $value, $decoded);
    }

    private function assertMatchesChain(array $fixture, AccountBlockTemplate $block): void
    {
        $this->assertSame(bin2hex(base64_decode($fixture['data'])), bin2hex($block->data));
        $this->assertSame($fixture['toAddress'], $block->toAddress->toString());
        $this->assertSame($fixture['tokenStandard'], $block->tokenStandard->toString());
        $this->assertSame($fixture['amount'], $block->amount->toString());
    }
}
