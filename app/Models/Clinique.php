<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clinique extends Model
{
    protected $fillable = ['nom', 'ville', 'adresse', 'telephone'];
}
