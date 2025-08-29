<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AoResource\Pages;
use App\Filament\Resources\AoResource\RelationManagers;
use App\Models\Ao;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class AoResource extends Resource
{
  protected static ?string $model = Ao::class;

  protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

  protected static ?string $navigationLabel = 'AO'; // Ubah label navigasi jika perlu
  protected static ?string $pluralModelLabel = 'AO'; // Jika ingin tetap menggunakan bentuk jamak di tampilan
  protected static ?string $modelLabel = 'AO'; // Label bentuk tunggal

  public static function canViewAny(): bool
  {
    // Hanya user dengan role 'ao' atau 'survey' yang bisa melihat menu ini
    return Auth::user()->hasAnyRole(['ao', 'survey', 'ma', 'mb', 'mo', 'gm', 'admin', 'superadmin']);
  }

  public static function form(Form $form): Form
  {
    return $form
      ->schema([
        //card
        Forms\Components\Card::make()
          ->schema([

            Forms\Components\TextInput::make('nik')
              ->label('NIK')
              ->placeholder('NIK')
              ->required(),

            //name
            Forms\Components\TextInput::make('nama')
              ->label('Nama')
              ->placeholder('Nama')
              ->required(),

            Forms\Components\TextInput::make('pembiayaan')
              ->label('Pembiayaan')
              ->placeholder('Pembiayaan')
              ->required(),

            //description
            Forms\Components\Textarea::make('alamat')
              ->label('Alamat')
              ->placeholder('Alamat')
              ->rows(5)
              ->required(),

            Forms\Components\FileUpload::make('file')
              ->label('Upload File')
              ->directory('uploads') // Folder di mana file akan disimpan
              ->nullable(),

            Forms\Components\Hidden::make('cabang')
              ->default(auth()->user()->cabang),
          ])
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\TextColumn::make('nama')
          ->label('Nama')
          ->searchable()
          ->sortable(),
        Tables\Columns\TextColumn::make('nik')
          ->label('NIK'),
        Tables\Columns\TextColumn::make('pembiayaan')
          ->label('Pembiayaan')
          ->formatStateUsing(fn($state) => 'Rp. ' . number_format($state, 0, ',', '.'))
          ->sortable(),
        Tables\Columns\TextColumn::make('alamat'),
        Tables\Columns\TextColumn::make('cabang'),
      ])
      ->filters([])
      ->actions([
        Tables\Actions\Action::make('download')
          ->label('Unduh')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->file)))
          ->color('success')
          ->visible(fn($record) => $record && $record->file !== null),
        Tables\Actions\EditAction::make()
          ->visible(fn() => Auth::user()->hasRole('ao'))
          ->label('Ubah'),
        // Delete Action
        Tables\Actions\DeleteAction::make()
          ->visible(fn() => Auth::user()->hasRole('ao'))
          ->label('Hapus') // Teks yang ditampilkan untuk tombol Delete
          ->icon('heroicon-o-trash') // Ikon untuk Delete (trash)
          ->requiresConfirmation(), // Konfirmasi sebelum delete
      ])
      ->bulkActions([
        Tables\Actions\BulkActionGroup::make([
          Tables\Actions\DeleteBulkAction::make()
            ->visible(fn() => Auth::user()->hasRole('ao')),
        ]),
      ]);
  }

  public static function getRelations(): array
  {
    return [
      //
    ];
  }

  public static function getPages(): array
  {
    return [
      'index' => Pages\ListAos::route('/'),
      'create' => Pages\CreateAo::route('/create'),
      'edit' => Pages\EditAo::route('/{record}/edit'),
    ];
  }
}
