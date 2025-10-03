<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateProfileView extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'recruiter_id',
    ];

    // Relationships
    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function recruiter()
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    /**
     * Check if recruiter has already viewed this candidate profile.
     * Optionally within a given time frame (default: today).
     */
    public static function hasViewed($candidateId, $recruiterId, $withinDays = 1)
    {
        $query = self::where('candidate_id', $candidateId)
            ->where('recruiter_id', $recruiterId);

        if ($withinDays) {
            $query->where('created_at', '>=', now()->subDays($withinDays));
        }

        return $query->exists();
    }
}