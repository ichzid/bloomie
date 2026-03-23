<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Bca = 'bca';
    case Mandiri = 'mandiri';
    case Bni = 'bni';
    case Dana = 'dana';
    case Gopay = 'gopay';
    case Ovo = 'ovo';
}
