<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                FileUpload::make('avatar')
                    ->label('Avatar')
                    ->image()
                    ->preserveFilenames()
                    ->directory('avatar')
                    ->disk('public')
                    ->visibility('public')
                    ->avatar()
                    ->imageEditor()
                    ->circleCropper(),
                DatePicker::make('dob'),
                TextInput::make('institute_name'),
                Toggle::make('is_active')
                    ->required(),
                Select::make('role')
                    ->options([
            'student' => 'Student',
            'instructor' => 'Instructor',
            'mentor' => 'Mentor',
            'moderator' => 'Moderator',
            'admin' => 'Admin',
            'super_admin' => 'Super admin',
        ])
                    ->default('student')
                    ->required(),
                TextInput::make('job'),
                TextInput::make('meta'),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Textarea::make('two_factor_secret')
                    ->columnSpanFull(),
                Textarea::make('two_factor_recovery_codes')
                    ->columnSpanFull(),
                DateTimePicker::make('two_factor_confirmed_at'),
            ]);
    }
}
