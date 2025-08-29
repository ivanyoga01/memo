<?php

namespace App\Models;

use App\Models\Mo;
use App\Models\Scopes\CabangScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model
{
  use HasFactory;

  protected $fillable = [
    'mo_id',
    'file',
    'cabang',
  ];

  protected static function booted()
  {
    static::addGlobalScope(new CabangScope);
  }

  public function mo()
  {
    return $this->belongsTo(Mo::class, 'mo_id');
  }
}
