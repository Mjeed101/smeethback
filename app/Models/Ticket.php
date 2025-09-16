<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'ticket';

    protected $primaryKey = 'ticket_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status'
    ];

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function responses()
{
    return $this->hasMany(TicketResponse::class, 'ticket_id');
}

}
