<?php

namespace App\Filament\Resources\SurveyResource\Pages;

use Filament\Actions;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\SurveyResource;

class ListSurveys extends ListRecords
{
  protected static string $resource = SurveyResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Actions\CreateAction::make()
        ->visible(fn() => Auth::user()->hasRole('survey'))
        ->label('Tambah Data'),
    ];
  }

  protected function makeTable(): Table
  {
    return parent::makeTable()->recordUrl(null);
  }
}
