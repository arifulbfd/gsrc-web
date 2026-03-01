<?php

namespace App\Filament\Admin\Resources\Blogs\Schemas;

use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('author')
                    ->relationship('user', 'id')
                    ->searchable(['name', 'phone', 'email'])
                    ->getOptionLabelFromRecordUsing(fn (User $record) => "{$record->name} ({$record->email})")
                    ->preload()
                    ->default(fn () => Filament::auth()->id())
                    ->required(),
                TextInput::make('title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($set, $state) => $set('slug', Str::slug($state)))
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                FileUpload::make('thumbnail')
                    ->image()
                    ->imageEditor()
                    ->automaticallyCropImagesToAspectRatio('16:9')
                    ->preserveFilenames()
                    ->directory('blog')
                    ->disk('public')
                    ->visibility('public')
                    ->maxSize(1000),
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull(),
                TagsInput::make('tags')
                    ->suggestions(['Course', 'GIS']),
                // KeyValue::make('meta')
                //     ->hint('Allowed keys: title, subtitle, email, phone')
                //     ->rules([
                //         function () {
                //             return function (string $attribute, $entry, $fail) {
                //                 $allowedKey = ['title', 'subtitle', 'email', 'phone'];
                //                 foreach ($entry as $row) {
                //                     $key = $row['key'] ?? null;
                //                     if (! in_array($key, $allowedKey)) {
                //                         $fail("Key '{$key}' is not allowed. Allowed keys: ".implode(', ', $allowedKey));
                //                     }
                //                 }
                //             };
                //         },
                //     ]),
                Repeater::make('meta')
                    ->schema([
                        Select::make('key')
                            ->options([
                                'title' => 'title',
                                'subtitle' => 'subtitle',
                                'email' => 'email',
                                'phone' => 'phone',
                            ])
                            ->searchable()
                            ->required(),

                        TextInput::make('value')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
