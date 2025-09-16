<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $table = 'approval';

    protected $primaryKey = 'approve_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'order_id',
        'admin_id',
        'title',
        'message'
    ];

    public function order()
{
    return $this->belongsTo(Order::class, 'order_id');
}

public function admin()
{
    return $this->belongsTo(Admin::class, 'admin_id');
}

}
