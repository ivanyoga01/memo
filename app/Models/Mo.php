<?php

namespace App\Models;

use App\Models\Mb;
use App\Models\Scopes\CabangScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mo extends Model
{
  use HasFactory;

  protected $fillable = [
    'mb_id',
    'file',
    'cabang',
  ];

  protected static function booted()
  {
    static::addGlobalScope(new CabangScope);
  }

  public function mb()
  {
    return $this->belongsTo(Mb::class, 'mb_id');
  }
}
