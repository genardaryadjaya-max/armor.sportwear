<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkOrderImport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'filename',
        'total_rows',
        'valid_rows',
        'invalid_rows',
        'status',
    ];

    protected $casts = [
        'total_rows'   => 'integer',
        'valid_rows'   => 'integer',
        'invalid_rows' => 'integer',
    ];

    // ===== Relationships =====

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
