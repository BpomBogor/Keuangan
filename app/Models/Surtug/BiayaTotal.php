<?php

namespace App\Models\Surtug;

use App\Models\Transaction\TransactionItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiayaTotal extends Model
{
    use HasFactory;

    protected $table = 'biaya_total';

    public function biayaTotal(): BelongsTo
    {
        return $this->belongsTo(TransactionItem::class,'transaction_item_id');
    }
}
