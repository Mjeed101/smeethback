<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payment';

    protected $primaryKey = 'payment_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'order_id',
        'amount',
        'method',
        'status',
        'paid_at'
    ];

    public function order()
{
    return $this->belongsTo(Order::class, 'order_id');
}

}
