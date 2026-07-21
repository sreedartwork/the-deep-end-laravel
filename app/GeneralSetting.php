<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    protected $fillable = [
        'site_title',
        'logo_image_url',
        'address_1',
        'address_2',
        'city',
        'state',
        'zipcode',
        'phone_number',
    ];
}