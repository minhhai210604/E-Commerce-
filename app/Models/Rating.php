<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use Notifiable;
    protected $table='rate';
    public $timestamp=true;
    protected $fillable=['rate','id_blog','id_user'];
}
