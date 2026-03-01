<?php

namespace App\Filament\Admin\Resources\PromoCodes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PromoCodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required(),
                TextInput::make('course_id')
                    ->numeric(),
                TextInput::make('discount')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('type')
                    ->options(['percent' => 'Percent', 'fixed' => 'Fixed'])
                    ->default('percent')
                    ->required(),
                DateTimePicker::make('expires_at'),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('limit')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('limit_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('meta'),
            ]);
    }
}
