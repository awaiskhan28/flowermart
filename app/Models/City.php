<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $table = 'cities_data'; // Ensure the model uses the correct table name
    protected $fillable = ['name'];

    public function cityPages()
    {
        return $this->belongsToMany(CityPages::class, 'city_page_city', 'city_id', 'city_page_id');
    }
}
