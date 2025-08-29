<?php

namespace App\Filament\Resources\MaResource\Pages;

use App\Filament\Resources\MaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMa extends EditRecord
{
  protected static string $resource = MaResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Actions\DeleteAction::make(),
    ];
  }

  protected function getRedirectUrl(): string
  {
    // Redirect ke halaman index (tabel)
    return $this->getResource()::getUrl('index');
  }
}
