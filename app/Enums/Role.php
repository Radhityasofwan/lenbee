<?php

namespace App\Enums;

enum Role: string
{
    case SYSTEM_ADMIN = 'system_admin';
    case ADMIN = 'admin';
    case OWNER = 'owner';
    case TEACHER = 'teacher';
    case STUDENT = 'student';
    case PARENT = 'parent';

    /**
     * Mengembalikan label yang bisa dibaca manusia untuk setiap peran.
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::SYSTEM_ADMIN => 'System Admin',
            self::ADMIN        => 'Admin',
            self::OWNER        => 'Owner',
            self::TEACHER      => 'Pengajar',
            self::STUDENT      => 'Siswa',
            self::PARENT       => 'Orang Tua',
        };
    }
}