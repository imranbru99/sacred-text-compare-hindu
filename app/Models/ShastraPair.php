<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShastraPair extends Model
{
    protected $table = 'shastra_pairs';

    protected $fillable = ['shloka_ref', 'first_by', 'second_by', 'compared_on', 'difference', 'teach', 'note'];

    protected $casts = ['compared_on' => 'date', 'teach' => 'boolean'];
}
