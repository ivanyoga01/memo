<?php

namespace App\Filament\Resources\MoResource\Pages;

use App\Filament\Resources\MoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMo extends EditRecord
{
  protected static string $resource = MoResource::class;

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
