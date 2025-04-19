<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;

    protected static $unguarded = true;

    public function employer(): belongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function tag(string $name): void
    {
        $tag = Tag::query()->firstOrCreate(['name' => $name]);
        $this->tags()->attach($tag);
    }

    public function deleteTags(): void
    {
        $this->tags()->detach();
    }

    public function addTags(string $tags): void
    {
        foreach (explode(',', $tags) as $tag) {
            $tag = trim($tag);

            if ($tag === strtoupper($tag)) {
                $this->tag($tag);
            }

            if ($tag !== strtoupper($tag)) {
                $this->tag(strtolower($tag));
            }
        }
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function getTagsAsString(): string
    {
        $arrTags = [];
        foreach ($this->tags as $tag){
            $arrTags[] = $tag->name;
        }

        return implode(', ', $arrTags);
    }
}

