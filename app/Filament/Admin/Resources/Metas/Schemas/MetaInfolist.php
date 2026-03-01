<?php

namespace App\Filament\Admin\Resources\Metas\Schemas;

use App\Models\Meta;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MetaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('key'),
                TextEntry::make('value')
                    ->columnSpanFull(),
                TextEntry::make('type')
                    ->placeholder('-'),
                TextEntry::make('categories')
                    ->placeholder('-'),
                KeyValueEntry::make('options'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Meta $record): bool => $record->trashed()),
            ]);
    }
}
