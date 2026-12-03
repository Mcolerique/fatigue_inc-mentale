<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invention extends Model
{
    protected $primaryKey = 'invention_id';

    public $timestamps = false;

    protected $fillable = ['nom', 'annee', 'image_ref', 'description', 'creator', 'valider'];

    protected function casts(): array
    {
        return ['valider' => 'boolean'];
    }
}