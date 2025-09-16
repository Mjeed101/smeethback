<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{

    protected $table = 'admin';

    protected $primaryKey = 'admin_id';

    public $incrementing = true;

    public $timestamps = true;

    public $keyType = 'int' ;

    protected $fillable = [
        'user_name',
        'password',
        'email',
        'phone',
        'full_name',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function approvals()
{
    return $this->hasMany(Approval::class, 'admin_id');
}

public function ticketResponses()
{
    return $this->hasMany(TicketResponse::class, 'admin_id');
}


}
