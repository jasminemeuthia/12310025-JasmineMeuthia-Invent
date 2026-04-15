<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    protected $fillable = ['item_id', 'quantity', 'borrower_name', 'note', 'lending_date', 'is_returned', 'edited_by'];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function item() {
        return $this->belongsTo(Item::class);
    }
}
