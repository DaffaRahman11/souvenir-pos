<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Detail_Transaction extends BaseModel
{
    /** @use HasFactory<\Database\Factories\DetailTransactionFactory> */
    use HasFactory;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
