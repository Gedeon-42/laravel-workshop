<?php

namespace App\Models;

use App\Models\Item;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = ['number','user_id'];
    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_WAITING = 'waiting';

static $supportedStatuses = [
    self::STATUS_PENDING,
    self::STATUS_COMPLETED,
    self::STATUS_WAITING
];

    public function items(){
        return $this->hasMany(Item::class);
    }

      public function user()
    {
        return $this->belongsTo(User::class);
    }

    
}
