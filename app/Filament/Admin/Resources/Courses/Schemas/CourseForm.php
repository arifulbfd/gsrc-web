<?php

namespace App\Filament\Admin\Resources\Courses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($set, $state) => $set('slug', Str::slug($state)))
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                RichEditor::make('description')
                    ->fileAttachmentsAcceptedFileTypes(['image/png', 'image/jpeg'])
                    ->fileAttachmentsMaxSize(5120)
                    ->columnSpanFull(),
                FileUpload::make('thumbnail')
                    ->image()
                    ->imageEditor()
                    ->automaticallyCropImagesToAspectRatio('16:9')
                    ->imageEditorMode(2)
                    ->directory('course')
                    ->disk('public')
                    ->visibility('public'),
                TextInput::make('fees')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                DatePicker::make('enrolment_start'),
                DatePicker::make('enrolment_end'),
                TextInput::make('duration'),
                TextInput::make('level'),
                TagsInput::make('tags'),
                TextInput::make('categories'),
                TextInput::make('seats_limit')
                    ->numeric(),
                TextInput::make('seats_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])
                    ->default('draft')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
                KeyValue::make('meta'),
            ]);
    }
}
