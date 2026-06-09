<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExcludedSubdomain extends Model
{
    protected $fillable = ['subdomain', 'reason'];
}
