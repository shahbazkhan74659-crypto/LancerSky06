<?php

namespace App\Enums;

/** What an experience picture is for. */
enum ImagePurpose: string
{
    case Certificate = 'certificate';
    case Screenshot = 'screenshot';
    case Gallery = 'gallery';

    /** How many pictures the gallery holds. The others hold one. */
    public const GALLERY_SLOTS = 4;

    /**
     * Which pictures an experience of this type and layout takes.
     *
     * @return array<int, self>
     */
    public static function allowedFor(ExperienceType $type, ?FreelanceKind $kind): array
    {
        return match (true) {
            $type === ExperienceType::Internship => [self::Certificate],
            $type === ExperienceType::Projects, $kind === FreelanceKind::Website => [self::Screenshot],
            $kind === FreelanceKind::Logo => [self::Gallery],
            default => [],
        };
    }
}
