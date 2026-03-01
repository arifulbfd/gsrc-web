<?php

namespace App\Filament\Admin\Resources\Enrollments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('course_id')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(['completed' => 'Completed', 'enrolled' => 'Enrolled', 'cancelled' => 'Cancelled'])
                    ->default('enrolled')
                    ->required(),
                DateTimePicker::make('completed_at'),
                TextInput::make('meta'),
            ]);
    }
}
