<?php

namespace App\Filament\Resources\Topics\Schemas;

use Filament\Schemas\Schema;

class TopicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        ->components([
            \Filament\Forms\Components\TextInput::make('name')
                ->label('Nama Topik')
                ->required()
                ->placeholder('Contoh: Masalah Jaringan'),
        ]);
    }
}
