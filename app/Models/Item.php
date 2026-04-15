<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'category', 'total', 'repair', 'lending'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category', 'name');
    }

    public function lendings()
    {
        return $this->hasMany(Lending::class);
    }

    // Accessor: Untuk menghitung jumlah item yang sedang dipinjam (tidak dikembalikan)
    public function getTotalLendingAttribute()
    {
        // Menghitung jumlah 'quantity' dari semua peminjaman yang is_returned = false
        return $this->lendings()->where('is_returned', false)->sum('quantity');
    }
}
