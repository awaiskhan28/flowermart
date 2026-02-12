<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoMetaTag extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_url',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
}

