<?php

namespace App\Models;

use App\Models\Scopes\CabangScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ao extends Model
{
  use HasFactory;

  // Tentukan kolom yang bisa diisi (fillable)
  protected $fillable = [
    'nik',
    'nama',
    'pembiayaan',
    'alamat',
    'file',
    'cabang',
  ];

  protected static function booted()
  {
    static::addGlobalScope(new CabangScope);
  }
}
