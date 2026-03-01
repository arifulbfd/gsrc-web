<?php
// app/Enums/EnrollmentStatus.php
namespace App\Enums;

enum EnrollmentStatus: string
{
    case COMPLETED = 'completed';
    case ENROLLED = 'enrolled';
    case CANCELLED = 'cancelled';
}