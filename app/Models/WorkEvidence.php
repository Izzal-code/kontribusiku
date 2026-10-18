<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkEvidence extends Model
{
    use HasFactory;

    protected $table = 'work_evidence';

    protected $fillable = [
        'task_id',
        'user_id',
        'title',
        'description',
        'evidence_type',
        'file_path',
        'external_url',
        'version',
        'status',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviews()
    {
        return $this->hasMany(EvidenceReview::class, 'evidence_id');
    }
}
