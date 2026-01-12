<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Unit')
                    ->required(),
                
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Kantor Direksi' => 'Kantor Direksi',
                        'Unit Usaha' => 'Unit Usaha',
                    ])
                    ->required(),
            ]);
    }
}