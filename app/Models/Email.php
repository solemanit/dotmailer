<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Email extends Model
{
    use HasFactory;

    protected $fillable = [
        'recipient_email',
        'recipient_name',
        'subject',
        'body',
        'attachments',
        'status',
        'error_message',
        'sent_at',
        'ip_address',
        'user_agent',
        'resent_count',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'attachments' => 'array', // Cast JSON to array
        'resent_count' => 'integer',
    ];

    public function scopeSuccessful($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Helper method to get attachment count
    public function getAttachmentCountAttribute()
    {
        return $this->attachments ? count($this->attachments) : 0;
    }

    // Check if email can be resent
    public function canResend()
    {
        return in_array($this->status, ['failed', 'sent']);
    }

    // Get total attachment size
    public function getTotalAttachmentSizeAttribute()
    {
        if (!$this->attachments) {
            return 0;
        }

        return array_sum(array_column($this->attachments, 'size'));
    }

    // Format attachment size
    public function getFormattedAttachmentSizeAttribute()
    {
        $bytes = $this->total_attachment_size;

        if ($bytes === 0) return '0 Bytes';

        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));

        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }
}
