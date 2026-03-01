<?php

namespace App\Filament\Admin\Resources\PromoCodes\Schemas;

use App\Models\PromoCode;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PromoCodeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code'),
                TextEntry::make('course_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('discount')
                    ->numeric(),
                TextEntry::make('type')
                    ->badge(),
                TextEntry::make('expires_at')
                    ->dateTime()
                    ->placeholder('-'),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('limit')
                    ->numeric(),
                TextEntry::make('limit_count')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (PromoCode $record): bool => $record->trashed()),
            ]);
    }
}
