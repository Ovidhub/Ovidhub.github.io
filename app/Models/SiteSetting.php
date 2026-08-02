<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'socials' => 'array',
    ];

    /**
     * Return the single settings row, creating defaults if none exists.
     */
    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }

    /**
     * Where the primary call-to-action points. Falls back to a prefilled mailto
     * until a booking link is set, so the button is never dead.
     */
    public function getCtaHrefAttribute(): string
    {
        if (filled($this->cta_url)) {
            return $this->cta_url;
        }

        return 'mailto:' . ($this->email ?: 'hello@example.com')
            . '?subject=' . rawurlencode('Project scoping call')
            . '&body=' . rawurlencode(
                "Hi Daniel,\n\nI'd like to book a scoping call about:\n\n"
                . "What we're building:\n\nTimeline:\n\nBudget range:\n\n"
            );
    }

    public function getCtaTextAttribute(): string
    {
        return $this->cta_label ?: 'Book a project scoping call';
    }
}
