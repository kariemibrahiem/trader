<?php

namespace App\Enums;

// Enum لأنواع معاملات المحفظة
enum WalletTransactionEnums: string
{
    case WITHDRAW = 'withdraw'; // سحب من المحفظة
    case DEPOSIT = 'deposit';   // إيداع في المحفظة
}
