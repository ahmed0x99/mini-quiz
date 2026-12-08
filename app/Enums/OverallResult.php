<?php

namespace App\Enums;

enum OverallResult: string
{
    case Compliant = 'compliant';
    case NonCompliant = 'non_compliant';
}
