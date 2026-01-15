<?php

namespace App\Filament\Resources\Bantuans\Pages;

use App\Filament\Resources\Bantuans\BantuanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBantuan extends ViewRecord
{
    protected static string $resource = BantuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
