<?php

namespace App\Models;

use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'transaction_id';
    public $timestamps = false; // created_at diisi default database

    protected $fillable = [
        'branch_id', 'created_by', 'category_id', 'type', 'amount',
        'description', 'transaction_date', 'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
            'created_at' => 'datetime',
            'approved_at' => 'datetime',
            'voided_at' => 'datetime',
        ];
    }

    /**
     * Setiap query Transaction otomatis dibatasi sesuai role & cabang user yang login.
     * Ini lapisan pembatas utama di aplikasi (MySQL tidak punya Row-Level Security).
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new BranchScope());
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }
}
