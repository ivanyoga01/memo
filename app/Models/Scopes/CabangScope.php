<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class CabangScope implements Scope
{
  /**
   * Apply the scope to a given Eloquent query builder.
   */
  public function apply(Builder $builder, Model $model)
  {
    // Hanya ambil record dengan cabang yang sesuai dengan cabang pengguna yang sedang login
    $builder->where('cabang', Auth::user()->cabang);
  }
}
