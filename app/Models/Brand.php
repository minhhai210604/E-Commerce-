<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use Notifiable;
    protected $table='brand';
    public $timestamp=true;
    protected $fillable=['name'];
}
