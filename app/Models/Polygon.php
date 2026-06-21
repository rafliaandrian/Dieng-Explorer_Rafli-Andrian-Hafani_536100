<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Polygon extends Model
{
    protected $table = 'polygons';
    protected $fillable = ['nama', 'deskripsi', 'foto', 'geometry'];
}
