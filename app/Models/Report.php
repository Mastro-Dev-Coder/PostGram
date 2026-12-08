<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'reported_user_id',
        'reason',
        'custom_message',
        'status',
        'admin_note',
        'admin_response',
        'resolved_at',
        'resolved_by',
        'notified_at',
        'user_notified_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'notified_at' => 'datetime',
        'user_notified_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_DISMISSED = 'dismissed';

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedUser()
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            self::STATUS_RESOLVED => '<span class="badge bg-green-100 text-green-800">Risolta</span>',
            self::STATUS_DISMISSED => '<span class="badge bg-gray-100 text-gray-800">Rifiutata</span>',
            default => '<span class="badge bg-yellow-100 text-yellow-800">In attesa</span>',
        };
    }

    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            self::STATUS_RESOLVED => 'Risolta',
            self::STATUS_DISMISSED => 'Rifiutata',
            default => 'In attesa',
        };
    }

    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isResolved()
    {
        return $this->status === self::STATUS_RESOLVED;
    }

    public function isDismissed()
    {
        return $this->status === self::STATUS_DISMISSED;
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            self::STATUS_RESOLVED => 'green',
            self::STATUS_DISMISSED => 'gray',
            default => 'yellow',
        };
    }
}
