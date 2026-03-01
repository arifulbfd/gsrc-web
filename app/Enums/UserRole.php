<?php
// app/Enums/UserRole.php
namespace App\Enums;

enum UserRole: string
{
    case STUDENT = 'student';
    case INSTRUCTOR = 'instructor';
    case MENTOR = 'mentor';
    case MODERATOR = 'moderator';
    case ADMIN = 'admin';
    case SUPER_ADMIN = 'super_admin';
}