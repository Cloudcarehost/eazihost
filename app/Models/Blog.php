<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'quick_answer',
        'content',
        'thumbnail',
        'category_id',
        'user_id',
        'published_at',
        'meta_title',
        'meta_description',
        'type',
        'content_type',
        'difficulty',
        'estimated_minutes',
        'prerequisites',
        'reading_time',
        'content_updated_at',
        'reviewed_at',
        'reviewed_by',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'view_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'published_at' => 'datetime',
        'content_updated_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $blog->slug = static::uniqueSlug($blog->slug ?: $blog->title, $blog->type ?: 'blog');
            $blog->user_id ??= auth()->id();
        });

        // A published URL must remain stable. Slug changes are handled explicitly
        // by the controller so an old URL can be recorded as a redirect.
    }

    public static function uniqueSlug(string $value, string $type, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: Str::random(8);
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('type', $type)->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'id';
    }

    /**
     * Get the user that owns the blog post.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category that the blog post belongs to.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope a query to only include published posts.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Get the tags that belong to the blog.
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function media()
    {
        return $this->hasMany(ContentMedia::class, 'content_id');
    }

    public function audiences()
    {
        return $this->belongsToMany(ContentAudience::class, 'blog_content_audience');
    }

    public function placements()
    {
        return $this->hasMany(ContentPlacement::class, 'blog_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function slugRedirects()
    {
        return $this->hasMany(ContentSlugRedirect::class, 'blog_id');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
        $booleanTerms = collect(preg_split('/\s+/', $term, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn (string $word) => preg_replace('/[^\pL\pN]/u', '', $word))
            // MySQL's default full-text parser ignores words shorter than three
            // characters. Falling back to LIKE for a query such as "AI" keeps
            // short, useful searches working.
            ->filter(fn (?string $word) => $word !== null && mb_strlen($word) >= 3)
            ->map(fn (string $word) => '+'.$word.'*')
            ->implode(' ');

        return $query->where(function (Builder $search) use ($like, $booleanTerms) {
            if (DB::getDriverName() === 'mysql' && $booleanTerms !== '') {
                $search->whereRaw(
                    'MATCH(title, excerpt, quick_answer, content) AGAINST (? IN BOOLEAN MODE)',
                    [$booleanTerms]
                );
            } else {
                $search->where('title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhere('quick_answer', 'like', $like)
                    ->orWhere('content', 'like', $like);
            }

            $search
                ->orWhereHas('category', fn (Builder $category) => $category
                    ->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like))
                ->orWhereHas('tags', fn (Builder $tag) => $tag->where('name', 'like', $like));
        });
    }

    /**
     * Scope a query to only include draft posts.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDraft($query)
    {
        return $query->whereNull('published_at');
    }

    /**
     * Scope a query to only include scheduled posts.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeScheduled($query)
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '>', now());
    }

    /**
     * Get the thumbnail URL.
     *
     * @return string|null
     */
    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail ? asset($this->thumbnail) : null;
    }

    /**
     * Determine if the blog post is published.
     *
     * @return bool
     */
    public function isPublished()
    {
        return $this->published_at && $this->published_at <= now();
    }

    /**
     * Determine if the blog post is scheduled.
     *
     * @return bool
     */
    public function isScheduled()
    {
        return $this->published_at && $this->published_at > now();
    }

    /**
     * Determine if the blog post is a draft.
     *
     * @return bool
     */
    public function isDraft()
    {
        return !$this->published_at;
    }

    /**
     * Get the status of the blog post.
     *
     * @return string
     */
    public function getStatusAttribute()
    {
        if ($this->isPublished()) {
            return 'Published';
        }

        if ($this->isScheduled()) {
            return 'Scheduled';
        }

        return 'Draft';
    }

    /**
     * Normalize legacy CloudCareHost brand text to EaziHost on public display.
     */
    private function normalizePublicBrand(?string $value): ?string
    {
        if ($value === null || $value === '' || request()->is('admin*', 'blogs*', 'dashboard*')) {
            return $value;
        }

        $stashed = [];
        $protected = preg_replace_callback(
            '~https?://(?:clients\.cloudcarehost\.com|(?:www\.)?(?:instagram|facebook|linkedin)\.com)[^\s"\'<>]*|(?:images/|/images/)[A-Za-z0-9_./-]*~i',
            function (array $m) use (&$stashed): string {
                $stashed[] = $m[0];

                return '__EH_HOLD_'.(count($stashed) - 1).'__';
            },
            $value
        );

        $normalized = preg_replace(
            ['~\bCLOUD\s*CARE\s*HOST\b~', '~\bcloud\s*care\s*host\b~i', '~\bcloudcarehost\.com\b~i'],
            ['EAZIHOST', 'EaziHost', 'eazihost.com'],
            $protected ?? $value
        );

        foreach ($stashed as $index => $original) {
            $normalized = str_replace('__EH_HOLD_'.$index.'__', $original, (string) $normalized);
        }

        return $normalized;
    }

    public function getTitleAttribute(?string $value): ?string
    {
        return $this->normalizePublicBrand($value);
    }

    public function getExcerptAttribute(?string $value): ?string
    {
        return $this->normalizePublicBrand($value);
    }

    public function getContentAttribute(?string $value): ?string
    {
        return $this->normalizePublicBrand($value);
    }

    public function getQuickAnswerAttribute(?string $value): ?string
    {
        return $this->normalizePublicBrand($value);
    }

    public function getMetaTitleAttribute(?string $value): ?string
    {
        return $this->normalizePublicBrand($value);
    }

    public function getMetaDescriptionAttribute(?string $value): ?string
    {
        return $this->normalizePublicBrand($value);
    }
}
