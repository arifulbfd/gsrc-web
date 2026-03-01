<?php

namespace App\Filament\Admin\Resources\Metas\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MetaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->required(),
                RichEditor::make('value')
                    ->required(),
                TextInput::make('type'),
                TextInput::make('categories'),
                KeyValue::make('options')
                    ->reorderable()
                    ->dehydrateStateUsing(function ($state) {
                        return collect($state)->toArray();
                    })
                    ->rules([
                        function () {
                            return function (string $attribute, $entry, $fail) {
                                $allowedKey = [
                                    'image',
                                    'icon.facebook',
                                    'icon.linkedin',
                                    'icon.youtube',
                                    'icon.email',
                                    'icon.whatsapp',
                                    'icon.telegram',
                                    'icon.telephone',
                                    'icon.website',
                                    'icon.google',
                                    'name',
                                    'role',
                                    'specialization',
                                    'bio'
                                ];

                                $icon = [];
                                $team = ['name', 'role', 'specialization'];

                                foreach ($entry as $row) {
                                    $key = $row['key'] ?? null;
                                    if (! in_array($key, $allowedKey)) {
                                        $fail("Key '{$key}' is not allowed. Allowed keys: ".implode(", ", $allowedKey));
                                    }
                                }
                            };
                        },
                    ]),
            ]);
    }
}
