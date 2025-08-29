<?php

namespace App\Filament\Resources\MbResource\Pages;

use App\Filament\Resources\MbResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMb extends CreateRecord
{
  protected static string $resource = MbResource::class;

  protected function getRedirectUrl(): string
  {
    // Redirect ke halaman index (tabel)
    return $this->getResource()::getUrl('index');
  }
}
