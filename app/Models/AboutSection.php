<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    // protected $table = 'home_sections';

    protected $fillable = [
        'about_title',
        'about_highlight',
        'about_description',
        'about_img1',
        'about_img2',
        'about_img3',
        'button_text',
        'button_link',
        'experience_years',
        'counter_1',
        'counter_2',
        'counter_3',
        'counter_4',
    ];

}
