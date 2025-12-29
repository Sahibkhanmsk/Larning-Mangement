<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Lesson extends Model implements HasMedia
{
    use Sluggable, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'module_id',
        'title',
        'slug',
        'description',
        'video_url',
        'sort_order',
        'is_preview',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('notes')
            ->acceptsMimeTypes(['application/pdf']);
        
        $this->addMediaCollection('videos')
            ->singleFile();
    }
}
