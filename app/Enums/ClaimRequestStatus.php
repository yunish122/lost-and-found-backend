<?php

namespace App\Enums;

enum ClaimRequestStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
}
