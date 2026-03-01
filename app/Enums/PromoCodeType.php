<?php
// app/Enums/PromoCodeType.php
namespace App\Enums;

enum PromoCodeType: string
{
    case PERCENT = 'percent';
    case FIXED = 'fixed';
}