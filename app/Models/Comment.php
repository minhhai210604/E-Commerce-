<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use Notifiable;
    protected $table='comment';
    public $timestamp=true;
    protected $fillable=['cmt','id_user','id_blog','avatar_user','name_user','level'];
}
