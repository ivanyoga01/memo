<?php

namespace App\Filament\Resources\MbResource\Pages;

use App\Filament\Resources\MbResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMb extends EditRecord
{
  protected static string $resource = MbResource::class;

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
