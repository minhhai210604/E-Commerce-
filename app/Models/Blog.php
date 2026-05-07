<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use Notifiable;
    protected $table="blog";
    public $timestamp=true;
    protected $fillable=['title','image','description','content'];
}
