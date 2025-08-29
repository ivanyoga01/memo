<?php

namespace App\Filament\Resources\GmResource\Pages;

use App\Filament\Resources\GmResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGm extends EditRecord
{
  protected static string $resource = GmResource::class;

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
