<?php

namespace App\Models\Surtug;

use App\Models\Transaction\TransactionItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penginapan extends Model
{
    use HasFactory;

    protected $table = 'biaya_penginapan';

    public function biayaPenginapan(): BelongsTo
    {
        return $this->belongsTo(TransactionItem::class,'transaction_item_id');
    }
}
