<?php

namespace App\Filament\Admin\Resources\Sessions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                ->label('User')
                ->searchable()
                ->sortable(),
                TextColumn::make('user.email')
                ->label('Email')
                ->searchable()
                ->sortable(),
                TextColumn::make('user.phone')
                ->label('Phone')
                ->searchable()
                ->sortable(),
                TextColumn::make('ip_address'),
                TextColumn::make('user_agent'),
                TextColumn::make('last_activity')->dateTime(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
