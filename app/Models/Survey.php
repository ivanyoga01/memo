<?php

namespace App\Models;

use App\Models\Ao;
use App\Models\Scopes\CabangScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Survey extends Model
{
  use HasFactory;

  protected $fillable = [
    'ao_id',
    'file',
    'cabang',
    'memo',
  ];

  protected static function booted()
  {
    static::addGlobalScope(new CabangScope);
  }

  public function ao()
  {
    return $this->belongsTo(Ao::class, 'ao_id');
  }
}
