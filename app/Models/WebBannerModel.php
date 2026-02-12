<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebBannerModel extends Model
{
   
    use HasFactory;

    protected $table = 'web_banners'; // Table name

    protected $fillable = ['name', 'description', 'banner_image', 'active','button_link', 'deleted', 'short_description',
                'place',
                'youtube_link',
                'button_text']; // Mass-assignable attributes

    /**
     * Accessor to get the full URL for the blog image.
     *
     * @param string $value
     * @return string
     */
    public function getBannerImageAttribute($value)
    {
        if ($value) {
            return get_uploaded_image_url($value,'user_image_upload_dir');
        }
        return '';
    }

      public function getYoutubeLinkAttribute($value)
    {
        if ($value) {
            return get_uploaded_image_url($value,'user_image_upload_dir');
        }
        return '';
    }


    public static function getBannerPlaces(){
        return [
            'home_place_one'=>'Home page Banner 1',
            'home_place_two'=>'Home page Banner 2',
            'home_place_three'=>'Home page Banner 3',
            'home_place_four'=>'Home page Banner 4',
            'home_place_five'=>'Home page Banner 5',
            'home_place_six'=>'Home page Banner 6',
            'home_place_seven'=>'Home page Banner 7',
            'home_place_eight'=>'Home page Banner 8',
            'home_place_nine'=>'Home page Banner 9',
            'home_place_ten'=>'Home page Banner 10',
            'about_us_top_section'=>'About us Top section',


        ];
    }
   
}
