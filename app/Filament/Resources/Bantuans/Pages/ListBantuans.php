<?php

namespace App\Filament\Resources\Bantuans\Pages;

use App\Filament\Resources\Bantuans\BantuanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBantuans extends ListRecords
{
    protected static string $resource = BantuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            
        ];
    }
}
