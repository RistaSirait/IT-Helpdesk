<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('unit_id')
    ->label('Bagian/Unit')
    ->relationship('unit', 'name') // Mengambil data dari tabel units
    ->searchable()
    ->preload()
    ->required(),

Select::make('topic_id')
    ->label('Topik Bantuan')
    ->relationship('topic', 'name') // Mengambil data dari tabel topics
    ->searchable()
    ->preload()
    ->required(),
            ]);
    }
}
