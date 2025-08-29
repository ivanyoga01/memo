<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Resources\Pages\Page;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\UserResource\RelationManagers;

class UserResource extends Resource
{
  protected static ?string $model = User::class;

  protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

  protected static ?string $navigationLabel = 'Manajemen User'; // Ubah label navigasi jika perlu
  protected static ?string $pluralModelLabel = 'Manajemen User'; // Jika ingin tetap menggunakan bentuk jamak di tampilan
  protected static ?string $modelLabel = 'Manajemen User'; // Label bentuk tunggal

  public static function canViewAny(): bool
  {
    // Hanya user dengan role 'ao' atau 'survey' yang bisa melihat menu ini
    return Auth::user()->hasAnyRole(['superadmin']);
  }

  public static function form(Form $form): Form
  {
    $roles = Role::where('name', '!=', 'superadmin')->pluck('name', 'name');

    return $form
      ->schema([
        Forms\Components\TextInput::make('name')
          ->label('Nama')
          ->placeholder('Nama')
          ->required(),

        Forms\Components\TextInput::make('email')
          ->label('Email')
          ->placeholder('Email')
          ->required()
          ->unique(User::class, 'email', ignoreRecord: true),

        // Password field: required when creating, optional when editing
        Forms\Components\TextInput::make('password')
          ->label('Password')
          ->placeholder('Password')
          ->required(fn(?Model $record) => $record === null)
          ->dehydrateStateUsing(fn($state) => !empty($state) ? Hash::make($state) : null) // Hash password if set
          ->dehydrated(fn($state) => filled($state)) // Only update password if it was filled
          ->password(),

        Forms\Components\Select::make('cabang')
          ->label('Cabang')
          ->placeholder('Pilih Cabang')
          ->options([
            'Andong' => 'Andong',
            'Ampel' => 'Ampel',
            'Boyolali' => 'Boyolali',
            'Cepogo' => 'Cepogo',
            'Karanggede' => 'Karanggede',
            'Klego' => 'Klego',
            'Salatiga' => 'Salatiga',
            'Selo' => 'Selo',
          ])
          ->required(),

        Forms\Components\Select::make('roles') // 'roles' will be used for assigning multiple roles
          ->label('Roles')
          ->placeholder('Pilih Roles')
          ->options($roles)
          ->required(fn(?Model $record) => $record === null),
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\TextColumn::make('name')
          ->label('Nama')
          ->searchable()
          ->sortable(),
        Tables\Columns\TextColumn::make('email')
          ->label('NIK'),
        Tables\Columns\TextColumn::make('cabang'),
      ])
      ->filters([
        //
      ])
      ->actions([
        Tables\Actions\EditAction::make()
          ->visible(fn() => Auth::user()->hasRole('superadmin'))
          ->label('Ubah'),
      ])
      ->bulkActions([
        // Tables\Actions\BulkActionGroup::make([
        //   Tables\Actions\DeleteBulkAction::make()
        //     ->visible(fn() => Auth::user()->hasRole('superadmin')),
        // ]),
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
      'index' => Pages\ListUsers::route('/'),
      'create' => Pages\CreateUser::route('/create'),
      'edit' => Pages\EditUser::route('/{record}/edit'),
    ];
  }
}
