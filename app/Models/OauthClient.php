<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OauthClient extends Model
{
    protected $fillable = ['name', 'consumer_key', 'consumer_secret'];
}