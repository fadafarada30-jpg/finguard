<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeletionRequest extends Model
{
    protected $table = 'deletion_requests';
    protected $primaryKey = 'request_id';
    public $timestamps = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return ['created_at' => 'datetime', 'decided_at' => 'datetime'];
    }
}
