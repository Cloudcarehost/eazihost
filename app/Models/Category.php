<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'icon',
        'sort_order',
        'is_featured',
        'slug',
        'parent_id',
        'type',
    ];

    protected $casts = ['is_featured' => 'boolean'];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });

        static::updating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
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
     * Get the blogs for the category.
     */
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * Attach the newest published posts for each top-level category, including posts in a subcategory.
     */
    public static function attachPreviewPosts($categories, string $type, int $limit = 3): void
    {
        $categories = collect($categories);
        if ($categories->isEmpty()) {
            return;
        }

        $rootFor = [];
        foreach ($categories as $category) {
            $rootFor[$category->id] = $category->id;
            foreach ($category->subcategories ?? [] as $child) {
                $rootFor[$child->id] = $category->id;
            }
        }

        $grouped = [];
        $posts = Blog::published()
            ->where('type', $type)
            ->whereIn('category_id', array_keys($rootFor))
            ->latest('published_at')
            ->get(['id', 'title', 'slug', 'type', 'category_id', 'published_at']);

        foreach ($posts as $post) {
            $rootId = $rootFor[$post->category_id] ?? null;
            if ($rootId === null || count($grouped[$rootId] ?? []) >= $limit) {
                continue;
            }
            $grouped[$rootId][] = $post;
        }

        foreach ($categories as $category) {
            $category->setRelation('previewPosts', collect($grouped[$category->id] ?? []));
        }
    }

    public function scopeBlog($query)
    {
        return $query->where('type', 'blog');
    }

    public function scopeKb($query)
    {
        return $query->where('type', 'kb');
    }
}
