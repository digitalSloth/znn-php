<?php

namespace DigitalSloth\ZnnPhp\Model\Embedded;

enum AcceleratorProjectStatus: int
{
    case Voting = 0;
    case Active = 1;
    case Paid = 2;
    case Closed = 3;
    case Completed = 4;
}
