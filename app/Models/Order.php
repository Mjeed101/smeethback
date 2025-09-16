<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'order';

    protected $primaryKey = 'order_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'order_id',
        'product_id',
        'quantity',
        'price',
        'total_price'
    ];

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function product()
{
    return $this->belongsTo(Product::class, 'product_id','product_id');
}


public function shipment()
{
    return $this->hasOne(Shipment::class, 'order_id');
}

public function payment()
{
    return $this->hasOne(Payment::class, 'order_id');
}

public function approval()
{
    return $this->hasOne(Approval::class, 'order_id');
}

}
