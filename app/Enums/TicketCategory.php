<?php

namespace App\Enums;

enum TicketCategory: string
{
    case ACCOUNT = 'ACCOUNT';
    case TECHNICAL = 'TECHNICAL';
    case BUG = 'BUG';
    case BUSINESS = 'BUSINESS';
}
