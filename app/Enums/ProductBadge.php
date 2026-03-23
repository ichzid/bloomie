<?php

namespace App\Enums;

enum ProductBadge: string
{
    case Terlaris = 'Terlaris';
    case Premium = 'Premium';
    case Hits = 'Hits';
    case Unik = 'Unik';
    case Eksklusif = 'Eksklusif';
    case Populer = 'Populer';
}
