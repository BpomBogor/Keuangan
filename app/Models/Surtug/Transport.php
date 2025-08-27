<?php

namespace App\Models\Surtug;

use App\Models\Transaction\TransactionItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transport extends Model
{
    use HasFactory;

    protected $table = 'biaya_transport';

    public function biayaTransport(): BelongsTo
    {
        return $this->belongsTo(TransactionItem::class,'transaction_item_id');
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class,'transaction_id');
    }
}
