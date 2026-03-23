<?php

namespace App\Enums;

enum AuthProvider: string
{
    case Google = 'google';
    case Facebook = 'facebook';
}
