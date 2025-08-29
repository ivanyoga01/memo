<?php

namespace App\Filament\Resources\MoResource\Pages;

use App\Filament\Resources\MoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMo extends CreateRecord
{
  protected static string $resource = MoResource::class;

  protected function getRedirectUrl(): string
  {
    // Redirect ke halaman index (tabel)
    return $this->getResource()::getUrl('index');
  }
}
