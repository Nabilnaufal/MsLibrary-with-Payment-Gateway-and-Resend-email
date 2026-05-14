<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnItem extends Model
{
    protected $fillable = [
        'return_transaction_id',
        'book_id',
        'qty',
        'condition',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function returnTransaction()
    {
        return $this->belongsTo(ReturnTransaction::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
