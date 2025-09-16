<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketResponse extends Model
{
    protected $table = 'ticket_response';

    protected $primaryKey = 'ticket_response_id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'ticket_id',
        'admin_id',
        'description'
    ];
    public function ticket()
{
    return $this->belongsTo(Ticket::class, 'ticket_id');
}

public function admin()
{
    return $this->belongsTo(Admin::class, 'admin_id');
}

}
