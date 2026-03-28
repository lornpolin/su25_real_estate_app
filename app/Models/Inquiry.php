<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'property_id',
        'agent_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'message',
        'agent_reply',
        'type',
        'desired_viewing_at',
        'status',
        'notified_at',
        'replied_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'desired_viewing_at' => 'datetime',
            'notified_at' => 'datetime',
            'replied_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function viewings()
    {
        return $this->hasMany(Viewing::class);
    }
}
