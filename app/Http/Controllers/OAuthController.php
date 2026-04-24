<?php

namespace App\Http\Controllers;

use App\Models\OauthClient;
use Illuminate\Support\Str;

class OAuthController extends Controller
{
    public function register()
    {
        $client = OauthClient::create([
            'name' => 'Task Management Client',
            'consumer_key' => Str::random(32),
            'consumer_secret' => Str::random(64),
        ]);

        return response()->json([
            'message' => 'OAuth client registered successfully',
            'consumer_key' => $client->consumer_key,
            'consumer_secret' => $client->consumer_secret,
            'instructions' => 'Use these credentials in Postman under Authorization - OAuth 1.0 with HMAC-SHA1'
        ], 201);
    }
}