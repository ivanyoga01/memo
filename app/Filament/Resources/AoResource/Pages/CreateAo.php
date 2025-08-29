<?php

namespace App\Filament\Resources\AoResource\Pages;

use App\Filament\Resources\AoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAo extends CreateRecord
{
  protected static string $resource = AoResource::class;

  protected function getRedirectUrl(): string
  {
    // Redirect ke halaman index (tabel)
    return $this->getResource()::getUrl('index');
  }
}
