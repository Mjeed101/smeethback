<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductInfo;
class Product extends Model
{
    protected $table = 'product';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [

    ];

     public function productInfo()
{
    return $this->hasOne(ProductInfo::class, 'product_id','id');
}


}
