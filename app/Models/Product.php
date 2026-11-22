<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'name_en',
        'slug',
        'description',
        'description_en',
        'dosage_form',
        'dosage_form_en',
        'image',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getLocalizedNameAttribute(): string
    {
        return app()->getLocale() === 'en' && $this->name_en ? $this->name_en : $this->name;
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        return app()->getLocale() === 'en' && $this->description_en ? $this->description_en : $this->description;
    }

    public function getLocalizedDosageFormAttribute(): string
    {
        return app()->getLocale() === 'en' && $this->dosage_form_en ? $this->dosage_form_en : $this->dosage_form;
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->image === '' || str_starts_with((string) $this->image, 'images/')) {
                return asset($this->image !== '' ? $this->image : 'images/product-placeholder.svg');
            }

            return Storage::disk('public')->url($this->image);
        });
    }

    public function deleteStoredImage(): void
    {
        if ($this->image && ! str_starts_with($this->image, 'images/')) {
            Storage::disk('public')->delete($this->image);
        }
    }
}
