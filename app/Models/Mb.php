<?php

namespace App\Models;

use App\Models\Ma;
use App\Models\Scopes\CabangScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mb extends Model
{
  use HasFactory;

  protected $fillable = [
    'ma_id',
    'file',
    'cabang',
  ];

  protected static function booted()
  {
    static::addGlobalScope(new CabangScope);
  }

  public function ma()
  {
    return $this->belongsTo(Ma::class, 'ma_id');
  }
}
