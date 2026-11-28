<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeComponent extends Model
{
    protected $fillable = ['code', 'name', 'department', 'entry_year', 'amount'];
}
