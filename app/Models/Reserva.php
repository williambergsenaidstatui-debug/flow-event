<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reserva';
    
    protected $fillable = [
        'nome',
        'evento', 
        'local',
        'valor',
        'horario'
    ];
}