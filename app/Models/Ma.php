<?php

namespace App\Models;

use App\Models\Ao;
use App\Models\Survey;
use App\Models\Scopes\CabangScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ma extends Model
{
  use HasFactory;

  protected $fillable = [
    'survey_id',
    'file',
    'cabang',
  ];

  protected static function booted()
  {
    static::addGlobalScope(new CabangScope);
  }

  public function survey()
  {
    return $this->belongsTo(Survey::class, 'survey_id');
  }
}
