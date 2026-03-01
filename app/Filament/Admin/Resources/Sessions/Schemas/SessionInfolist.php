<?php

namespace App\Filament\Admin\Resources\Sessions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SessionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')->label('Session ID'),
                TextEntry::make('user.name')->label('User'),
                TextEntry::make('ip_address')->label('IP Address'),
                TextEntry::make('user_agent')->label('Device Info'),
                TextEntry::make('last_activity')->dateTime(),
            ]);
    }
}
