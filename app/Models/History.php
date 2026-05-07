<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use Notifiable;
    protected $table='history';
    public $timestamp=true;
    protected $fillable=['email','phone','name','id_user','price'];
}
