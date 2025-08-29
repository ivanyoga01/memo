<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class EditPassword extends Page
{
  protected static string $view = 'filament.pages.edit-password';

  protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

  protected static ?string $navigationLabel = 'Ganti Email & Password'; // Navigation label
  protected static ?string $pluralModelLabel = 'Ganti Email & Password'; // Plural form for navigation
  protected static ?string $modelLabel = 'Ganti Email & Password'; // Singular form for navigation

  protected static ?int $navigationSort = 100; // Place at the bottom of the navigation

  public $email;
  public $current_password;
  public $new_password;
  public $confirm_new_password;

  public function mount(): void
  {
    // Set default email for the input field
    $this->email = Auth::user()->email; // Directly assign the email
  }

  protected function getFormSchema(): array
  {
    return [
      Forms\Components\TextInput::make('email')
        ->label('Email')
        ->email()
        ->required()
        ->maxLength(255)
        ->unique('users', 'email', ignoreRecord: true)
        ->default(Auth::user()->email),

      Forms\Components\Section::make('Ubah Password')->schema([
        // Field for current password
        Forms\Components\TextInput::make('current_password')
          ->password()
          ->label('Password Saat Ini')
          ->nullable(), // Make it nullable to allow email updates without password

        // Field for new password
        Forms\Components\TextInput::make('new_password')
          ->password()
          ->label('Password Baru')
          ->nullable() // Make it nullable
          ->minLength(8), // You can also add more validation rules if needed

        // Field for confirming new password
        Forms\Components\TextInput::make('confirm_new_password')
          ->password()
          ->label('Ulangi Password Baru')
          ->nullable() // Make it nullable
          ->same('new_password'),
      ]),
    ];
  }

  public function submit(): void
  {
    // Check if the new password fields are filled
    if ($this->new_password || $this->confirm_new_password) {
      // Validate the current password if password fields are provided
      if (empty($this->current_password) || !Hash::check($this->current_password, Auth::user()->password)) {
        throw ValidationException::withMessages([
          'current_password' => 'Password yang dimasukkan tidak cocok dengan password saat ini.',
        ]);
      }

      // Update the user's password
      Auth::user()->update(['password' => Hash::make($this->new_password)]);

      // Check if the session has 'password_hash_web'
      if (session()->has('password_hash_web')) {
        $user = auth('web')->getUser();
        session()->forget('password_hash_web');
        Auth::guard('web')->login($user); // Log the user back in
      }
    }

    // Update email if it has changed
    if ($this->email !== Auth::user()->email) {
      Auth::user()->update(['email' => $this->email]);

      // Update the session to reflect the new email
      Auth::setUser(Auth::user()); // Refresh the user instance
    }

    // Flash a success message using Notification
    Notification::make()
      ->title('Berhasil')
      ->body('Email dan password berhasil diperbarui!')
      ->success()
      ->send();

    // Optionally, you can redirect after a successful update
    // return redirect()->route('your.route.name');
  }
}
