<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;

    protected $table = 'user_address';

 protected $fillable = [
  'full_name',
  'dial_code',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'is_default',
        'address_2',
        'country_id',
        'state_id',
        'city_id',
        'address_type',
        'location',
        'latitude',
        'longitude'
    ];

    public function country(){
        return $this->belongsTo(CountryModel::class,'country_id');
    }
      public function state(){
        return $this->belongsTo(Cities::class,'state_id');
    }

      public function city(){
        return $this->belongsTo(Area::class,'city_id');
    }

}
