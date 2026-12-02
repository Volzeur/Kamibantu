<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'reporter_id', 'reported_user_id', 'conversation_id', 'loan_post_id',
        'reason', 'description', 'evidence', 'status', 'admin_notes',
        'handled_by', 'resolved_at',
    ];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function loanPost(): BelongsTo
    {
        return $this->belongsTo(LoanPost::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function getReasonLabelAttribute(): string
    {
        return match($this->reason) {
            'scam' => 'Scam / Fraud',
            'harassment' => 'Harassment',
            'fake_identity' => 'Fake Identity',
            'non_payment' => 'Non-Payment',
            'other' => 'Other',
            default => $this->reason,
        };
    }
}