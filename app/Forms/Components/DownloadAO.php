<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Component;

class DownloadAO extends Component
{
  protected string $view = 'forms.components.download-ao';

  public static function make(): static
  {
    return app(static::class);
  }
}
