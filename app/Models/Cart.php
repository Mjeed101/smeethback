<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'cart';

    protected $primaryKey = 'cart_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'user_id'
    ];

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function items()
{
    return $this->hasMany(CartItem::class, 'cart_id');
}

}
