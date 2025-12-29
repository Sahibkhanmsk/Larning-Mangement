<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Module extends Model implements HasMedia
{
    use InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'heading',
        'description',
        'content',
        'sort_order',
        'price',
        'study_hours',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('module_pdfs')
             ->acceptsMimeTypes(['application/pdf']);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }
}
