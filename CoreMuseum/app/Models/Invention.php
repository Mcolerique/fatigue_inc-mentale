<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invention extends Model
{
    public $timestamps = false;

    protected $fillable = ['nom_invention', 'date_invention', 'ref_image', 'description', 'createur', 'validee'];

    protected function casts(): array
    {
        return ['validee' => 'boolean'];
    }
}