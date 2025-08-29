<?php

namespace App\Filament\Resources\AoResource\Pages;

use Closure;
use Filament\Actions;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\AoResource;
use Filament\Resources\Pages\ListRecords;

class ListAos extends ListRecords
{
  protected static string $resource = AoResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Actions\CreateAction::make()
        ->visible(fn() => Auth::user()->hasRole('ao'))
        ->label('Tambah Data'),
    ];
  }

  protected function makeTable(): Table
  {
    return parent::makeTable()->recordUrl(null);
  }
}
