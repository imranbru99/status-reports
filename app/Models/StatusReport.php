<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusReport extends Model
{
    protected $table = 'status_reports';

    protected $fillable = ['project', 'week_of', 'done', 'next', 'blocked'];

    protected $casts = ['week_of' => 'date'];
}
