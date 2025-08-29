<?php

namespace App\Filament\Resources\MoResource\Pages;

use Filament\Actions;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\MoResource;
use Filament\Resources\Pages\ListRecords;

class ListMos extends ListRecords
{
  protected static string $resource = MoResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Actions\CreateAction::make()
        ->visible(fn() => Auth::user()->hasRole('mo'))
        ->label('Tambah Data'),
    ];
  }

  protected function makeTable(): Table
  {
    return parent::makeTable()->recordUrl(null);
  }
}
