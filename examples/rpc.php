<?php

require __DIR__ . '/../vendor/autoload.php';

use DigitalSloth\ZnnPhp\Model\Primitives\Address;
use DigitalSloth\ZnnPhp\Zenon;

$znn = new Zenon($argv[1] ?? 'https://node.zenonhub.io:35997');
$a = Address::parse(Address::PILLAR);

print_r($znn->pillar->getQsrRegistrationCost()->toString());
echo "\n";
print_r($znn->pillar->checkNameAvailability('test'));
echo "\n";
print_r($znn->pillar->getAll(0, 5)->toJson());
print_r(array_map(fn ($pillar) => $pillar->toJson(), $znn->pillar->getByOwner($a)));
print_r($znn->pillar->getByName('DeeZNNutz.com')?->toJson());
print_r($znn->pillar->getDelegatedPillar($a)?->toJson());
print_r($znn->pillar->getDepositedQsr($a)->toString());
echo "\n";
print_r($znn->pillar->getUncollectedReward($a)->toJson());
print_r($znn->pillar->getFrontierRewardByPage($a, 0, 20)->toJson());
