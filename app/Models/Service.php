<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'title_en',
        'description',
        'description_en',
        'icon',
    ];

    public function getLocalizedTitleAttribute(): string
    {
        return app()->getLocale() === 'en' && $this->title_en ? $this->title_en : $this->title;
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        return app()->getLocale() === 'en' && $this->description_en ? $this->description_en : $this->description;
    }
}
