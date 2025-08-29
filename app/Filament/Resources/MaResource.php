<?php

namespace App\Filament\Resources;

use App\Models\Ao;
use App\Models\Ma;
use Filament\Forms;
use Filament\Tables;
use App\Models\Survey;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\MaResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\MaResource\RelationManagers;

class MaResource extends Resource
{
  protected static ?string $model = Ma::class;

  protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

  protected static ?string $navigationLabel = 'MA'; // Ubah label navigasi jika perlu
  protected static ?string $pluralModelLabel = 'MA'; // Jika ingin tetap menggunakan bentuk jamak di tampilan
  protected static ?string $modelLabel = 'MA'; // Label bentuk tunggal

  public static function canViewAny(): bool
  {
    // Hanya user dengan role 'ao' atau 'survey' yang bisa melihat menu ini
    return Auth::user()->hasAnyRole(['ma', 'mb', 'mo', 'gm', 'admin', 'superadmin']);
  }

  public static function form(Form $form): Form
  {
    return $form
      ->schema([
        Forms\Components\Select::make('survey_id')
          ->label('Pilih Survey')
          ->options(Survey::with('ao') // Eager load the Ao relationship
            ->orderBy('surveys.created_at', 'desc')
            ->get() // Get the results
            ->mapWithKeys(function ($survey) {
              return [$survey->id => $survey->ao->nama]; // Map Survey id to Ao's nama
            })
            ->toArray()) // Display 'nama' from Ao, but use 'surveys.id' as value
          ->required()
          ->reactive() // Agar bisa merespon perubahan
          ->afterStateUpdated(function ($state, callable $set) {
            $survey = Survey::with('ao')->find($state); // Fetch survey with associated Ao data
            if ($survey && $survey->ao) {
              $ao = $survey->ao; // Get Ao data from the relationship
              $set('nik', $ao->nik);
              $set('nama', $ao->nama);
              $set('pembiayaan', $ao->pembiayaan);
              $set('alamat', $ao->alamat);
              $set('survey_file', $survey->file);
              $set('survey_memo', $survey->memo); // Menyimpan file untuk ditampilkan
            } else {
              // Kosongkan data jika Survey atau Ao tidak ditemukan
              $set('nik', null);
              $set('nama', null);
              $set('pembiayaan', null);
              $set('alamat', null);
              $set('survey_file', null);
              $set('survey_memo', null);
            }
          })
          ->searchable(), // Membuat select bisa di-search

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
          Forms\Components\Grid::make()->columns(2)->schema([
            Forms\Components\Placeholder::make('File Survey')
              ->content(function (callable $get) {
                $filePath = storage_path('app/public/' . $get('survey_file'));

                // Create a sanitized filename for the PDF without illegal characters
                $sanitizedFilename = preg_replace('/[\/\\\\]/', '_', pathinfo($get('survey_file'), PATHINFO_FILENAME)); // Replace slashes with underscores
                $pdfFilename = $sanitizedFilename . '.pdf'; // Create PDF filename
                $pdfFilePath = storage_path('app/public/uploads/' . $pdfFilename); // Define where to save the PDF

                // Convert Excel to PDF using PhpSpreadsheet
                try {
                  $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath); // Load Excel file
                  $writer = new \PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf($spreadsheet); // Use Mpdf to write PDF
                  $writer->save($pdfFilePath); // Save the PDF file
                } catch (\Exception $e) {
                  return new HtmlString('<section>Error converting file to PDF: ' . $e->getMessage() . '</section>');
                }

                // Ensure the PDF file exists before trying to display it
                if (file_exists($pdfFilePath)) {
                  // Construct the URL for the PDF file
                  $url = asset('storage/uploads/' . $pdfFilename);
                  // Generate content for the iframe
                  return new HtmlString('<section><iframe src="' . $url . '" width="100%" height="600px" frameborder="0" allowfullscreen></iframe></section>');
                } else {
                  return new HtmlString('<section><a href="' . asset('storage/' . $get('survey_file')) . '" target="_blank">Download Original File</a></section>');
                }
              })
              ->reactive()
              ->live()
              ->visible(fn(callable $get) => $get('survey_file') !== null),

            Forms\Components\Placeholder::make('File Memo')
              ->content(function (callable $get) {
                $filePath = storage_path('app/public/' . $get('survey_memo'));

                // Create a sanitized filename for the PDF without illegal characters
                $sanitizedFilename = preg_replace('/[\/\\\\]/', '_', pathinfo($get('survey_memo'), PATHINFO_FILENAME)); // Replace slashes with underscores
                $pdfFilename = $sanitizedFilename . '.pdf'; // Create PDF filename
                $pdfFilePath = storage_path('app/public/uploads/' . $pdfFilename); // Define where to save the PDF

                // Convert Excel to PDF using PhpSpreadsheet
                try {
                  $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath); // Load Excel file
                  $writer = new \PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf($spreadsheet); // Use Mpdf to write PDF
                  $writer->save($pdfFilePath); // Save the PDF file
                } catch (\Exception $e) {
                  return new HtmlString('<section>Error converting file to PDF: ' . $e->getMessage() . '</section>');
                }

                // Ensure the PDF file exists before trying to display it
                if (file_exists($pdfFilePath)) {
                  // Construct the URL for the PDF file
                  $url = asset('storage/uploads/' . $pdfFilename);
                  // Generate content for the iframe
                  return new HtmlString('<section><iframe src="' . $url . '" width="100%" height="600px" frameborder="0" allowfullscreen></iframe></section>');
                } else {
                  return new HtmlString('<section><a href="' . asset('storage/' . $get('survey_memo')) . '" target="_blank">Download Original File</a></section>');
                }
              })
              ->reactive()
              ->live()
              ->visible(fn(callable $get) => $get('survey_memo') !== null),
          ]),
        ])
          ->visible(fn(callable $get) => $get('survey_file') !== null || $get('survey_memo') !== null),
      ]);
  }

  public static function table(Table $table): Table
  {
    return $table
      ->columns([
        Tables\Columns\TextColumn::make('survey.ao.nik')
          ->label('NIK AO')
          ->sortable()
          ->searchable(),
        Tables\Columns\TextColumn::make('survey.ao.nama')
          ->label('Nama AO')
          ->sortable()
          ->searchable(),
        Tables\Columns\TextColumn::make('survey.ao.pembiayaan')
          ->label('Pembiayaan')
          ->formatStateUsing(fn($state) => 'Rp. ' . number_format($state, 0, ',', '.'))
          ->sortable(),
        Tables\Columns\TextColumn::make('survey.ao.alamat')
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
            $filePath = storage_path('app/public/' . $record->survey->file);

            // Create a sanitized filename for the PDF without illegal characters
            $sanitizedFilename = preg_replace('/[\/\\\\]/', '_', pathinfo($record->survey->file, PATHINFO_FILENAME)); // Replace slashes with underscores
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
          ->visible(fn($record) => $record->survey && $record->survey->file !== null),

        Tables\Actions\Action::make('download_memo')
          ->label('Unduh Memo')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(function ($record) {
            // Get the original file path
            $filePath = storage_path('app/public/' . $record->survey->memo);

            // Create a sanitized filename for the PDF without illegal characters
            $sanitizedFilename = preg_replace('/[\/\\\\]/', '_', pathinfo($record->survey->memo, PATHINFO_FILENAME)); // Replace slashes with underscores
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
          ->visible(fn($record) => $record->survey && $record->survey->memo !== null),

        Tables\Actions\Action::make('download_ao')
          ->label('Unduh File AO')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->survey->ao->file))) // Mengunduh file dari tabel AO terkait
          ->color('primary')
          ->visible(fn($record) => $record->survey->ao && $record->survey->ao->file !== null), // Hanya tampilkan jika file AO ada

        Tables\Actions\Action::make('download_ma')
          ->label('Unduh File MA')
          ->icon('heroicon-o-arrow-down-tray')
          ->action(fn($record) => response()->download(storage_path('app/public/' . $record->file))) // Mengunduh file dari tabel AO terkait
          ->color('primary')
          ->visible(fn($record) => $record && $record->file !== null), // Hanya tampilkan jika file AO ada

        Tables\Actions\EditAction::make()
          ->visible(fn() => Auth::user()->hasRole('ma'))
          ->label('Ubah'),

        Tables\Actions\DeleteAction::make()
          ->visible(fn() => Auth::user()->hasRole('ma'))
          ->label('Hapus') // Teks yang ditampilkan untuk tombol Delete
          ->icon('heroicon-o-trash') // Ikon untuk Delete (trash)
          ->requiresConfirmation(), // Konfirmasi sebelum delete
      ])
      ->bulkActions([
        Tables\Actions\BulkActionGroup::make([
          Tables\Actions\DeleteBulkAction::make()
            ->visible(fn() => Auth::user()->hasRole('ma')),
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
      'index' => Pages\ListMas::route('/'),
      'create' => Pages\CreateMa::route('/create'),
      'edit' => Pages\EditMa::route('/{record}/edit'),
    ];
  }
}
