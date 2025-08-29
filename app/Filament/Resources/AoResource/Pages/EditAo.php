<?php

namespace App\Filament\Resources\AoResource\Pages;

use App\Filament\Resources\AoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAo extends EditRecord
{
  protected static string $resource = AoResource::class;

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
