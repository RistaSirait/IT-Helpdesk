<?php

namespace App\Filament\Resources\Bantuans;

use App\Filament\Resources\Bantuans\Pages\CreateBantuan;
use App\Filament\Resources\Bantuans\Pages\EditBantuan;
use App\Filament\Resources\Bantuans\Pages\ListBantuans;
use App\Filament\Resources\Bantuans\Pages\ViewBantuan;
use App\Filament\Resources\Bantuans\Schemas\BantuanForm;
use App\Filament\Resources\Bantuans\Schemas\BantuanInfolist;
use App\Filament\Resources\Bantuans\Tables\BantuansTable;
use App\Models\Bantuan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BantuanResource extends Resource
{
    protected static ?string $model = Bantuan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'ticket_number';

    public static function form(Schema $schema): Schema
    {
        return BantuanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BantuanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BantuansTable::configure($table);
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
            'index' => ListBantuans::route('/'),
            'view' => ViewBantuan::route('/{record}'),
            'edit' => EditBantuan::route('/{record}/edit'),
        ];
    }
}
