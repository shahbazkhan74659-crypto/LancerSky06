<?php

namespace App\Enums;

/** The three layouts of a freelance experience. Other types have none. */
enum FreelanceKind: string
{
    case Logo = 'logo';
    case Website = 'website';
    case Seo = 'seo';
}
