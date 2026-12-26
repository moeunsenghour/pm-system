<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case PM = 'pm';
    case ProductOwner = 'product_owner';
    case Developer = 'developer';
    case QA = 'qa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::PM => 'PM',
            self::ProductOwner => 'Product Owner',
            self::Developer => 'Developer',
            self::QA => 'QA',
        };
    }

    public function canCreateProjects(): bool
    {
        return match ($this) {
            self::Admin, self::PM => true,
            default => false,
        };
    }

    public function canViewAllProjects(): bool
    {
        return match ($this) {
            self::Admin, self::PM, self::ProductOwner => true,
            self::Developer, self::QA => false,
        };
    }
}
