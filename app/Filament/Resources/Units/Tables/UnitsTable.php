<?php

namespace App\Filament\Resources\Units\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UnitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Unit')
                    ->searchable(),
                
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge() // Membuat tampilan seperti label/chip
                    ->color(fn (string $state): string => match ($state) {
                        'Kantor Direksi' => 'info',
                        'Unit Usaha' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // Menambahkan tombol Delete dan Edit di setiap baris (Modal)
                DeleteAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                // Menambahkan fitur hapus massal pada toolbar
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}