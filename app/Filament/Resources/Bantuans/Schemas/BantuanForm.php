<?php

namespace App\Filament\Resources\Bantuans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BantuanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ticket_number')
                    ->required(),
                Select::make('bagian_unit')
                    ->label('Bagian unit')
                    ->relationship('unit', 'name') // 'unit' adalah relasi di model, 'name' adalah kolom nama unit
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('nama')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('no_hp')
                    ->default(null),
                Select::make('topik_bantuan')
                    ->label('Topik bantuan')
                    ->relationship('topic', 'name') // 'topic' adalah relasi di model, 'name' adalah kolom nama topik
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('deskripsi')
                    ->required(),
                Textarea::make('penjelasan')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('Belum Selesai'),
            ]);
    }
}
