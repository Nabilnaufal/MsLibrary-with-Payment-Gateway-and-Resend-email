<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnTransaction extends Model
{
    protected $guarded = [];

    protected $casts = [
        'return_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function items()
    {
        return $this->hasMany(ReturnItem::class);
    }
}
