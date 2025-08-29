<?php

namespace App\Filament\Resources;

use App\Models\Ao;
use Filament\Forms;
use Filament\Tables;
use App\Models\Survey;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use App\Filament\Resources\SurveyResource\Pages;
use App\Exports\YourExportClass; // Ensure this line is included at the top of your file

class SurveyResource extends Resource
{
  protected static ?string $model = Survey::class;

  protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

  protected static ?string $navigationLabel = 'Survey'; // Ubah label navigasi jika perlu
  protected static ?string $pluralModelLabel = 'Survey'; // Jika ingin tetap menggunakan bentuk jamak di tampilan
  protected static ?string $modelLabel = 'Survey'; // Label bentuk tunggal

  public static function canViewAny(): bool
  {
    // Hanya user dengan role 'ao' atau 'survey' yang bisa melihat menu ini
    return Auth::user()->hasAnyRole(['survey', 'ma', 'mb', 'mo', 'gm', 'admin', 'superadmin']);
  }

  public static function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Select::make('ao_id')
          ->label('Pilih AO')
          ->options(Ao::orderBy('created_at', 'desc')->pluck('nama', 'id'))
          ->required()
          ->reactive()
          ->afterStateUpdated(function ($state, callable $set) {
            $ao = Ao::find($state);
            if ($ao) {
              $set('nik', $ao->nik);
              $set('nama', $ao->nama);
              $set('pembiayaan', $ao->pembiayaan);
              $set('alamat', $ao->alamat);
              $set('ao_file', $ao->file);
            } else {
              $set('nik', null);
              $set('nama', null);
              $set('pembiayaan', null);
              $set('alamat', null);
              $set('ao_file', null);
            }
          })
          ->searchable(),

        Forms\Components\TextInput::make('nik')
          ->label('NIK')
          ->placeholder('NIK')
          ->readOnly(), // Read-only input

        Forms\Components\TextInput::make('nama')
          ->label('Nama')
          ->placeholder('Nama')
          ->readOnly(), // Read-only input

        Forms\Components\TextInput::make('pembiayaan')
          ->label('Pembiayaan')
          ->placeholder('Pembiayaan')
          ->readOnly(), // Read-only input

        Forms\Components\Textarea::make('alamat')
          ->label('Alamat')
          ->placeholder('Alamat')
          ->rows(5)
          ->readOnly(), // Read-only input

        Forms\Components\Section::make()->schema([
          Forms\Components\Grid::make()->columns(2)->schema([
            Forms\Components\FileUpload::make('file')
              ->label('Upload File Survey (Hanya File Excel)')
              ->acceptedFileTypes(['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
              ->directory('uploads') // Folder di mana file akan disimpan
              ->nullable(),

            Forms\Components\FileUpload::make('memo')
              ->label('Upload File Memo (Hanya File Excel)')
              ->acceptedFileTypes(['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
              ->directory('uploads') // Folder di mana file akan disimpan
              ->nullable(),
          ]),
        ]),

        Forms\Components\Hidden::make('cabang')
          ->default(auth()->user()->cabang),

        Forms\Components\Section::make()->schema([
          Forms\Components\Placeholder::make('File ao')
            ->content(function (callable $get) {
              // Retrieve the file from the form data
              $file = $get('ao_file') ?? '';

              // If the file exists, construct the full path
              $url = Storage::url($file);

              $iframeableTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'svg'];
              $fileExtension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

              // Generate content based on the file type
              if (in_array($fileExtension, $iframeableTypes)) {
                // Return the HTML string with the generated iframe for PDF
                return new HtmlString('<section><iframe src="' . $url . '" width="100%" height="600px" frameborder="0" allowfullscreen></iframe></section>');
              } else {
                // Return the HTML string with the generated link for other file types
                return new HtmlString('<section><a href="' . $url . '" target="_blank">Download File</a></section>');
              }
            })
            ->reactive()
            ->live()
            ->visible(fn(callable $get) => $get('ao_file') !== null)
        ])
          ->visible(fn(callable $get) => $get('ao_file') !== null),
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\TextColumn::make('ao.nik')
          ->label('NIK AO')
          ->sortable()
          ->searchable(),
        Tables\Columns\TextColumn::make('ao.nama')
          ->label('Nama AO')
          ->sortable()
          ->searchable(),
        Tables\Columns\TextColumn::make('ao.pembiayaan')
          ->label('Pembiayaan')
          ->formatStateUsing(fn($state) => 'Rp. ' . number_format($state, 0, ',', '.'))
          ->sortable(),
        Tables\Columns\TextColumn::make('ao.alamat')
          ->label('Alamat'),
        Tables\Columns\TextColumn::make('cabang')
          ->label('Cabang'),
      ])
      ->filters([
        // Filter dapat ditambahkan di sini jika diperlukan
      ])
      ->actions([
        Tables\Actions\Action::make('download_survey')
          ->label('Unduh Survey')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->file)))
          ->color('success')
          ->visible(fn($record) => $record->file !== null),

        Tables\Actions\Action::make('download_memo')
          ->label('Unduh Memo')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->memo)))
          ->color('success')
          ->visible(fn($record) => $record->memo !== null),

        Tables\Actions\Action::make('download_ao')
          ->label('Unduh File AO')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->ao->file))) // Mengunduh file dari tabel AO terkait
          ->color('primary')
          ->visible(fn($record) => $record->ao && $record->ao->file !== null), // Hanya tampilkan jika file AO ada

        Tables\Actions\EditAction::make()
          ->visible(fn() => Auth::user()->hasRole('survey'))
          ->label('Ubah'),

        Tables\Actions\DeleteAction::make()
          ->visible(fn() => Auth::user()->hasRole('survey'))
          ->label('Hapus') // Teks yang ditampilkan untuk tombol Delete
          ->icon('heroicon-o-trash') // Ikon untuk Delete (trash)
          ->requiresConfirmation(), // Konfirmasi sebelum delete
      ])
      ->bulkActions([
        Tables\Actions\BulkActionGroup::make([
          Tables\Actions\DeleteBulkAction::make()
            ->visible(fn() => Auth::user()->hasRole('survey')),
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
      'index' => Pages\ListSurveys::route('/'),
      'create' => Pages\CreateSurvey::route('/create'),
      'edit' => Pages\EditSurvey::route('/{record}/edit'),
    ];
  }
}
