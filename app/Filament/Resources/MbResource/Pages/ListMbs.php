<?php

namespace App\Filament\Resources\MbResource\Pages;

use Filament\Actions;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\MbResource;
use Filament\Resources\Pages\ListRecords;

class ListMbs extends ListRecords
{
  protected static string $resource = MbResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Actions\CreateAction::make()
        ->visible(fn() => Auth::user()->hasRole('mb'))
        ->label('Tambah Data'),
    ];
  }

  protected function makeTable(): Table
  {
    return parent::makeTable()->recordUrl(null);
  }
}
