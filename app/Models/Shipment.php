<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $table = 'shipment';

    protected $primaryKey = 'shipment_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'order_id',
        'delivery_address',
        'status'
    ];

    public function order()
{
    return $this->belongsTo(Order::class, 'order_id');
}

}
