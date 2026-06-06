<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'buyer_id',
        'seller_id',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'property_id', 'property_id')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('sender_id', $this->buyer_id)
                      ->where('receiver_id', $this->seller_id);
                })->orWhere(function ($q) {
                    $q->where('sender_id', $this->seller_id)
                      ->where('receiver_id', $this->buyer_id);
                });
            });
    }

    public function lastMessage()
    {
        return $this->hasOne(Message::class, 'property_id', 'property_id')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('sender_id', $this->buyer_id)
                      ->where('receiver_id', $this->seller_id);
                })->orWhere(function ($q) {
                    $q->where('sender_id', $this->seller_id)
                      ->where('receiver_id', $this->buyer_id);
                });
            })->latest();
    }

    public function unreadCountFor(User $user)
    {
        return $this->messages()
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->count();
    }
}