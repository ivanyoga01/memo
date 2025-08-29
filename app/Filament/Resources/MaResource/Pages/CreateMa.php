<?php

namespace App\Filament\Resources\MaResource\Pages;

use App\Filament\Resources\MaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMa extends CreateRecord
{
  protected static string $resource = MaResource::class;

  protected function getRedirectUrl(): string
  {
    // Redirect ke halaman index (tabel)
    return $this->getResource()::getUrl('index');
  }
}
