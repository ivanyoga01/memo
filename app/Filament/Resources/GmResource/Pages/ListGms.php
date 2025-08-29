<?php

namespace App\Filament\Resources\GmResource\Pages;

use Filament\Actions;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\GmResource;
use Filament\Resources\Pages\ListRecords;

class ListGms extends ListRecords
{
  protected static string $resource = GmResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Actions\CreateAction::make()
        ->visible(fn() => Auth::user()->hasRole('gm'))
        ->label('Tambah Data'),
    ];
  }

  protected function makeTable(): Table
  {
    return parent::makeTable()->recordUrl(null);
  }
}
