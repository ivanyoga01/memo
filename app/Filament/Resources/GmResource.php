<?php

namespace App\Filament\Resources;

use App\Models\Gm;
use App\Models\Mb;
use App\Models\Mo;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\GmResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\GmResource\RelationManagers;

class GmResource extends Resource
{
  protected static ?string $model = Gm::class;

  protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

  protected static ?string $navigationLabel = 'GM'; // Ubah label navigasi jika perlu
  protected static ?string $pluralModelLabel = 'GM'; // Jika ingin tetap menggunakan bentuk jamak di tampilan
  protected static ?string $modelLabel = 'GM'; // Label bentuk tunggal

  public static function canViewAny(): bool
  {
    // Hanya user dengan role 'ao' atau 'survey' yang bisa melihat menu ini
    return Auth::user()->hasAnyRole(['gm', 'admin', 'superadmin']);
  }

  public static function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Select::make('mo_id') // Change to 'ma_id' for the Ma model's ID
          ->label('Pilih Mo')
          ->options(
            Mo::with('mb.ma.survey.ao') // Eager load survey and ao relationships
              ->whereHas('mb.ma.survey.ao', function ($query) {
                // Add condition for pembiayaan greater than 50 million
                $query->where('pembiayaan', '>', 50000000);
              })
              ->orderBy('created_at', 'desc') // Ensure you're ordering by the correct column
              ->get()
              ->mapWithKeys(function ($mo) {
                // Ensure the survey and ao exist to avoid null errors
                return $mo->mb->ma->survey && $mo->mb->ma->survey->ao
                  ? [$mo->id => $mo->mb->ma->survey->ao->nama] // Use Ma's id as the key
                  : [];
              })
              ->toArray()
          )
          ->required()
          ->reactive() // Make it reactive to changes
          ->afterStateUpdated(function ($state, callable $set) {
            // Fetch the Ma model based on the selected Ma ID
            $mo = Mo::with('mb.ma.survey.ao')->find($state); // Find Ma by its ID

            if ($mo && $mo->mb->ma->survey && $mo->mb->ma->survey->ao) {
              $ao = $mo->mb->ma->survey->ao; // Get Ao data from the relationship
              $set('nik', $ao->nik);
              $set('nama', $ao->nama);
              $set('pembiayaan', $ao->pembiayaan);
              $set('alamat', $ao->alamat);
              $set('mo_file', $mo->file); // Set the file if present
            } else {
              // Clear fields if no Ao or Survey is found
              $set('nik', null);
              $set('nama', null);
              $set('pembiayaan', null);
              $set('alamat', null);
              $set('mo_file', null);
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

        Forms\Components\FileUpload::make('file')
          ->label('Upload File')
          ->directory('uploads') // Folder di mana file akan disimpan
          ->nullable(),

        Forms\Components\Hidden::make('cabang')
          ->default(auth()->user()->cabang),

        Forms\Components\Section::make()->schema([
          Forms\Components\Placeholder::make('File Mb')
            ->content(function (callable $get) {
              // Retrieve the file from the form data
              $file = $get('mo_file') ?? '';

              // If the file exists, construct the full path
              $url = asset('storage/' . $file);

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
            ->visible(fn(callable $get) => $get('mo_file') !== null)
        ])
          ->visible(fn(callable $get) => $get('mo_file') !== null),
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\TextColumn::make('mo.mb.ma.survey.ao.nik')
          ->label('NIK AO')
          ->sortable()
          ->searchable(),
        Tables\Columns\TextColumn::make('mo.mb.ma.survey.ao.nama')
          ->label('Nama AO')
          ->sortable()
          ->searchable(),
        Tables\Columns\TextColumn::make('mo.mb.ma.survey.ao.pembiayaan')
          ->label('Pembiayaan')
          ->formatStateUsing(fn($state) => 'Rp. ' . number_format($state, 0, ',', '.'))
          ->sortable(),
        Tables\Columns\TextColumn::make('mo.mb.ma.survey.ao.alamat')
          ->label('Alamat'),
        Tables\Columns\TextColumn::make('cabang')
          ->label('Cabang'),
      ])
      ->filters([
        //
      ])
      ->actions([
        Tables\Actions\Action::make('download_survey')
          ->label('Unduh Survey')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(function ($record) {
            // Get the original file path
            $filePath = storage_path('app/public/' . $record->mo->mb->ma->survey->file);

            // Create a sanitized filename for the PDF without illegal characters
            $sanitizedFilename = preg_replace('/[\/\\\\]/', '_', pathinfo($record->mo->mb->ma->survey->file, PATHINFO_FILENAME)); // Replace slashes with underscores
            $pdfFilename = $sanitizedFilename . '.pdf'; // Create PDF filename
            $pdfFilePath = storage_path('app/public/uploads/' . $pdfFilename); // Define where to save the PDF

            // Convert Excel to PDF using a suitable library (e.g., MPDF)
            // Note: You may need to adjust how you implement this part depending on your specific requirements and packages
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath); // Load Excel file
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf($spreadsheet); // Use Mpdf to write PDF
            $writer->save($pdfFilePath); // Save the PDF file

            // Ensure the PDF file exists before trying to download
            if (file_exists($pdfFilePath)) {
              return response()->download($pdfFilePath)->deleteFileAfterSend(true);
            }

            return response()->json(['message' => 'File not found.'], 404);
          })
          ->color('success')
          ->visible(fn($record) => $record->mo->mb->ma->survey && $record->mo->mb->ma->survey->file !== null),

        Tables\Actions\Action::make('download_memo')
          ->label('Unduh Memo')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(function ($record) {
            // Get the original file path
            $filePath = storage_path('app/public/' . $record->mo->mb->ma->survey->memo);

            // Create a sanitized filename for the PDF without illegal characters
            $sanitizedFilename = preg_replace('/[\/\\\\]/', '_', pathinfo($record->mo->mb->ma->survey->memo, PATHINFO_FILENAME)); // Replace slashes with underscores
            $pdfFilename = $sanitizedFilename . '.pdf'; // Create PDF filename
            $pdfFilePath = storage_path('app/public/uploads/' . $pdfFilename); // Define where to save the PDF

            // Convert Excel to PDF using a suitable library (e.g., MPDF)
            // Note: You may need to adjust how you implement this part depending on your specific requirements and packages
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath); // Load Excel file
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf($spreadsheet); // Use Mpdf to write PDF
            $writer->save($pdfFilePath); // Save the PDF file

            // Ensure the PDF file exists before trying to download
            if (file_exists($pdfFilePath)) {
              return response()->download($pdfFilePath)->deleteFileAfterSend(true);
            }

            return response()->json(['message' => 'File not found.'], 404);
          })
          ->color('success')
          ->visible(fn($record) => $record->mo->mb->ma->survey && $record->mo->mb->ma->survey->memo !== null),

        Tables\Actions\Action::make('download_ao')
          ->label('Unduh File AO')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->mo->mb->ma->survey->ao->file))) // Mengunduh file dari tabel AO terkait
          ->color('primary')
          ->visible(fn($record) => $record->mo->mb->ma->survey->ao && $record->mo->mb->ma->survey->ao->file !== null), // Hanya tampilkan jika file AO ada

        Tables\Actions\Action::make('download_ma')
          ->label('Unduh File MA')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->mo->mb->ma->file))) // Mengunduh file dari tabel AO terkait
          ->color('primary')
          ->visible(fn($record) => $record->mo->mb->ma && $record->mo->mb->ma->file !== null), // Hanya tampilkan jika file AO ada

        Tables\Actions\Action::make('download_mb')
          ->label('Unduh File MB')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->mo->mb->file))) // Mengunduh file dari tabel AO terkait
          ->color('primary')
          ->visible(fn($record) => $record->mo->mb && $record->mo->mb->file !== null), // Hanya tampilkan jika file AO ada

        Tables\Actions\Action::make('download_mo')
          ->label('Unduh File MO')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->mo->file))) // Mengunduh file dari tabel AO terkait
          ->color('primary')
          ->visible(fn($record) => $record->mo && $record->mo->file !== null), // Hanya tampilkan jika file AO ada

        Tables\Actions\Action::make('download_gm')
          ->label('Unduh File GM')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->file))) // Mengunduh file dari tabel AO terkait
          ->color('primary')
          ->visible(fn($record) => $record && $record->file !== null), // Hanya tampilkan jika file AO ada

        Tables\Actions\EditAction::make()
          ->visible(fn() => Auth::user()->hasRole('gm'))
          ->label('Ubah'),

        Tables\Actions\DeleteAction::make()
          ->visible(fn() => Auth::user()->hasRole('gm'))
          ->label('Hapus') // Teks yang ditampilkan untuk tombol Delete
          ->icon('heroicon-o-trash') // Ikon untuk Delete (trash)
          ->requiresConfirmation(), // Konfirmasi sebelum delete
      ])
      ->bulkActions([
        Tables\Actions\BulkActionGroup::make([
          Tables\Actions\DeleteBulkAction::make()
            ->visible(fn() => Auth::user()->hasRole('gm')),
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
      'index' => Pages\ListGms::route('/'),
      'create' => Pages\CreateGm::route('/create'),
      'edit' => Pages\EditGm::route('/{record}/edit'),
    ];
  }
}
