<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'skills',
        'demo_url',
        'github_url',
        'cover_image_path',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'skills' => 'array',
        'is_published' => 'boolean',
    ];

    protected function name(): Attribute
    {
        return Attribute::make(
            set: function (string $value): string {
                $this->attributes['slug'] ??= Str::slug($value);

                return $value;
            }
        );
    }
}
