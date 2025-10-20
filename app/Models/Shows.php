<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class shows extends Model
{
    protected $table = 'shows';
    
    protected $fillable = [
        'nomeimg',
        'evento', 
        'local',
        'endereco',
        'data',
        'horario',
        'entrada',
    ];
}