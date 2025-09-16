<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductInfo extends Model
{
    protected $table = 'product_info';

    protected $primaryKey = 'product_info_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'product_id',
        'name',
        'price',
        'description',
        'image'
    ];

    public function product()
{
    return $this->belongsTo(Product::class, 'product_id','id');
}

}
