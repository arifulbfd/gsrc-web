<?php

namespace App\Filament\Admin\Resources\Media\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('format')
                    ->required(),
                FileUpload::make('path')
                    ->acceptedFileTypes(['application/pdf', 'image/png', 'image/jpeg', 'image/jpg'])
                    ->maxSize(1024)
                    ->disk('public')
                    ->directory('uploads')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->required(),
                Toggle::make('is_visable')
                    ->required(),
            ]);
    }
}
