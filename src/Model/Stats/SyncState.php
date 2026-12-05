<?php

namespace DigitalSloth\ZnnPhp\Model\Stats;

enum SyncState: int
{
    case Unknown = 0;
    case Syncing = 1;
    case SyncDone = 2;
    case NotEnoughPeers = 3;
}
