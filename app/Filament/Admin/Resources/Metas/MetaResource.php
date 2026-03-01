<?php

namespace App\Filament\Admin\Resources\Metas;

use App\Filament\Admin\Resources\Metas\Pages\CreateMeta;
use App\Filament\Admin\Resources\Metas\Pages\EditMeta;
use App\Filament\Admin\Resources\Metas\Pages\ListMetas;
use App\Filament\Admin\Resources\Metas\Pages\ViewMeta;
use App\Filament\Admin\Resources\Metas\Schemas\MetaForm;
use App\Filament\Admin\Resources\Metas\Schemas\MetaInfolist;
use App\Filament\Admin\Resources\Metas\Tables\MetasTable;
use App\Models\Meta;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MetaResource extends Resource
{
    protected static ?string $model = Meta::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cog;

    protected static ?int $navigationSort = 9;

    protected static ?string $recordTitleAttribute = 'Meta';

    public static function form(Schema $schema): Schema
    {
        return MetaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MetaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MetasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMetas::route('/'),
            'create' => CreateMeta::route('/create'),
            'view' => ViewMeta::route('/{record}'),
            'edit' => EditMeta::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
