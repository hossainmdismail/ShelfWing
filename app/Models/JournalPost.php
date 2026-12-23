<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class JournalPost extends Content
{
    protected function casts(): array
    {
        return [...parent::casts(), 'published_at' => 'datetime', 'featured' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return parent::scopePublished($query)->where('published_at', '<=', now());
    }

    public function summary(): string
    {
        return $this->excerpt ?: Str::limit(Str::squish(html_entity_decode(strip_tags($this->body))), 180);
    }

    public function readingTime(): int
    {
        return $this->minutes ?: max(1, (int) ceil(str_word_count(strip_tags($this->body)) / 200));
    }
}
