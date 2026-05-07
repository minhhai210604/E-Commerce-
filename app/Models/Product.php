<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Brand;

class Product extends Model
{
    use Notifiable;
    protected $table='product';
    public $timestamp=true;
    protected $fillable=['name','price','category_id','brand_id','is_sale','sale_price','company_profile','images','detail'];

    public function brand(){
        return $this->belongsTo(Brand::class);
    }
}
