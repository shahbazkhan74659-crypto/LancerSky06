<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One business a user is following up: a lead, or a client once its status is "won". `user_id`
 * and `number` (the LD-001 code) are not fillable on purpose: the app sets them, so a request
 * cannot.
 */
#[Fillable([
    'name',
    'category',
    'city',
    'address',
    'contact',
    'role',
    'phone',
    'whatsapp',
    'email',
    'website',
    'social',
    'needs',
    'description',
    'value',
    'assessment',
    'status',
    'priority',
    'follow_up_on',
    'follow_up_note',
])]
class Lead extends Model
{
    // The pipeline stages, in order. The Clients screens (`constants.js`) have the same list.
    public const STATUSES = ['new', 'contacted', 'replied', 'talks', 'won', 'lost', 'not-interested'];

    // The most each text may hold. The lead form (`LeadFormView.vue`) has the same limits.
    public const MAX_NAME = 80;

    public const MAX_ADDRESS = 120;

    public const MAX_CONTACT = 60;

    public const MAX_ROLE = 60;

    public const MAX_SOCIAL = 120;

    public const MAX_DESCRIPTION = 1000;

    public const MAX_FOLLOW_UP_NOTE = 200;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'needs' => 'array',
            'value' => 'integer',
            'assessment' => 'array',
            'priority' => 'boolean',
            'follow_up_on' => 'date',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The dated notes, newest first.
     *
     * @return HasMany<LeadNote, $this>
     */
    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest()->latest('id');
    }

    /**
     * The timeline, newest first.
     *
     * @return HasMany<LeadActivity, $this>
     */
    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class)->latest()->latest('id');
    }
}
