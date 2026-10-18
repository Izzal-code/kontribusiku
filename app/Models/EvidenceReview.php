<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvidenceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'evidence_id',
        'reviewer_id',
        'decision',
        'comment',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function evidence()
    {
        return $this->belongsTo(WorkEvidence::class, 'evidence_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
