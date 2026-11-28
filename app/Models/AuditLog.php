<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $guarded = [];

    public const UPDATED_AT = null;
}
