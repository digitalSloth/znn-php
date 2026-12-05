<?php

namespace DigitalSloth\ZnnPhp\Test\Unit\Providers;

use DigitalSloth\ZnnPhp\Model\Embedded\Phase;
use DigitalSloth\ZnnPhp\Model\Embedded\PillarVote;
use DigitalSloth\ZnnPhp\Model\Embedded\Project;
use DigitalSloth\ZnnPhp\Model\Embedded\ProjectList;
use DigitalSloth\ZnnPhp\Model\Embedded\VoteBreakdown;
use DigitalSloth\ZnnPhp\Model\Primitives\Hash;
use DigitalSloth\ZnnPhp\Zenon;
use PHPUnit\Framework\Attributes\DataProvider;

class AcceleratorProviderTest extends ProviderTestCase
{
    public static function methods(): array
    {
        return [
            ['embedded.accelerator.getAll', fn (Zenon $z) => $z->accelerator->getAll(15, 2), [15, 2], ProjectList::class],
            ['embedded.accelerator.getProjectById', fn (Zenon $z) => $z->accelerator->getProjectById(Hash::parse('f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260')), ['f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260'], Project::class],
            ['embedded.accelerator.getPhaseById', fn (Zenon $z) => $z->accelerator->getPhaseById(Hash::parse('a331c580fdcfc2b985ce7900250ad72a0d787e1e078ad0d8b79ec9a21a2d5571')), ['a331c580fdcfc2b985ce7900250ad72a0d787e1e078ad0d8b79ec9a21a2d5571'], Phase::class],
            ['embedded.accelerator.getVoteBreakdown', fn (Zenon $z) => $z->accelerator->getVoteBreakdown(Hash::parse('f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260')), ['f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260'], VoteBreakdown::class],
        ];
    }

    #[DataProvider('methods')]
    public function testMethod(string $rpcMethod, \Closure $call, array $params, string $class): void
    {
        $znn = $this->zenon([$this->rpcFixture($rpcMethod)]);

        $actual = $call($znn);

        $this->assertRpcCall($rpcMethod, $params);
        $this->assertInstanceOf($class, $actual);
        $this->assertSame($class::fromJson($this->fixture("rpc/$rpcMethod.json")['result'])->toJson(), $actual->toJson());
    }

    public function testPageSizeAboveMaxThrowsBeforeRequest(): void
    {
        $znn = $this->zenon([]);

        try {
            $znn->accelerator->getAll(0, 1025);
            $this->fail('expected InvalidArgumentException');
        } catch (\InvalidArgumentException) {
            $this->assertSame([], $this->history);
        }
    }

    public function testGetPillarVotesReturnsPillarVotes(): void
    {
        $znn = $this->zenon([$this->rpcFixture('embedded.accelerator.getPillarVotes')]);
        $hashes = [Hash::parse('f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260'), Hash::parse('a331c580fdcfc2b985ce7900250ad72a0d787e1e078ad0d8b79ec9a21a2d5571'), Hash::parse('d53b639ead38c38336232c40199b1f77927bcd338d853a6b5c67b962d27d2319')];

        $votes = $znn->accelerator->getPillarVotes('DeeZNNutz.com', $hashes);

        $this->assertRpcCall('embedded.accelerator.getPillarVotes', ['DeeZNNutz.com', ['f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260', 'a331c580fdcfc2b985ce7900250ad72a0d787e1e078ad0d8b79ec9a21a2d5571', 'd53b639ead38c38336232c40199b1f77927bcd338d853a6b5c67b962d27d2319']]);
        $expected = $this->fixture('rpc/embedded.accelerator.getPillarVotes.json')['result'];
        $this->assertCount(count($expected), $votes);

        foreach ($votes as $index => $vote) {
            $this->assertInstanceOf(PillarVote::class, $vote);
            $this->assertSame(PillarVote::fromJson($expected[$index])->toJson(), $vote->toJson());
        }
    }

    public function testGetPillarVotesKeepsNullEntries(): void
    {
        $znn = $this->zenon([$this->rpcResult([null])]);

        $this->assertSame([null], $znn->accelerator->getPillarVotes('DeeZNNutz.com', [Hash::parse('f86c185058d7ed83bc959b57db335f7b3b5f4ed752293a5e7714654a74a82260')]));
    }

    public function testGetPillarVotesWithoutHashesSendsEmptyList(): void
    {
        $znn = $this->zenon([$this->rpcResult([])]);

        $this->assertSame([], $znn->accelerator->getPillarVotes('DeeZNNutz.com', []));
        $this->assertRpcCall('embedded.accelerator.getPillarVotes', ['DeeZNNutz.com', []]);
    }
}
