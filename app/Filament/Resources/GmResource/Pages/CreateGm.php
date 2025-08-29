<?php

namespace App\Filament\Resources\GmResource\Pages;

use App\Filament\Resources\GmResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateGm extends CreateRecord
{
  protected static string $resource = GmResource::class;

  protected function getRedirectUrl(): string
  {
    // Redirect ke halaman index (tabel)
    return $this->getResource()::getUrl('index');
  }
}
