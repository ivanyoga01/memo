<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromFile;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class YourExportClass implements FromFile
{
  use Exportable;

  protected $filePath;

  public function __construct($filePath)
  {
    $this->filePath = $filePath;
  }

  public function getFilePath()
  {
    return $this->filePath;
  }
}
