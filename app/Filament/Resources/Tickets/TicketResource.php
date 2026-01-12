<?php

namespace App\Filament\Resources\Tickets;

use App\Filament\Resources\Tickets\Pages\CreateTicket;
use App\Filament\Resources\Tickets\Pages\EditTicket;
use App\Filament\Resources\Tickets\Pages\ListTickets;
use App\Filament\Resources\Tickets\Pages\ViewTicket;
use App\Filament\Resources\Tickets\Schemas\TicketForm;
use App\Filament\Resources\Tickets\Schemas\TicketInfolist;
use App\Filament\Resources\Tickets\Tables\TicketsTable;
use App\Models\Ticket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables; // Ini penting untuk Tables\Columns...
use Filament\Tables\Columns\TextColumn; // Tambahkan ini
use Filament\Tables\Columns\SelectColumn;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'ticket_number';

    public static function form(Schema $schema): Schema
    {
        return TicketForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TicketInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')
                    ->label('No Tiket')
                    ->searchable(),
                Tables\Columns\TextColumn::make('unit.name') // Mengambil nama dari relasi unit
                    ->label('Bagian/Unit'),
                Tables\Columns\TextColumn::make('user_name')
                    ->label('Nama'),
                Tables\Columns\TextColumn::make('topic.name') // Mengambil nama dari relasi topic
                    ->label('Topik'),
                Tables\Columns\TextColumn::make('status') // Gunakan TextColumn biasa dulu jika BadgeColumn bermasalah
                    ->badge() // Di Filament v3, gunakan ->badge() pada TextColumn
                    ->colors([
                        'danger' => 'Belum Selesai',
                        'success' => 'Selesai',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i'),
            ]);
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
            'index' => ListTickets::route('/'),
            'create' => CreateTicket::route('/create'),
            'view' => ViewTicket::route('/{record}'),
            'edit' => EditTicket::route('/{record}/edit'),
        ];
    }
}
