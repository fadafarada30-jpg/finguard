<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRule extends Model
{
    protected $table = 'approval_rules';
    protected $primaryKey = 'rule_id';
    public $timestamps = false;
}
