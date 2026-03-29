<?php

namespace App\Modules\CourseScraper\Enums;

enum CategoryType: string
{
    case PROGRAMMING = 'Programming';
    case MARKETING = 'Marketing';
    case DESIGN = 'Design';
    case BUSINESS = 'Business';
    case ENGINEERING = 'Engineering';
    case OTHER = 'Other';

    public static function fromString(string $value): self
    {
        return match (strtolower(trim($value))) {
            'programming', 'برمجة', 'البرمجة' => self::PROGRAMMING,
            'marketing', 'تسويق', 'التسويق' => self::MARKETING,
            'design', 'تصميم', 'جرافيكس' => self::DESIGN,
            'business', 'إدارة أعمال', 'بيزنس' => self::BUSINESS,
            'engineering', 'هندسة', 'الهندسة' => self::ENGINEERING,
            default => self::OTHER,
        };
    }
}
