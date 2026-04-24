<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\OauthClient;

class OAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Get consumer_key from query param or Authorization header
        $consumerKey = $this->extractConsumerKey($request);

        if (!$consumerKey) {
            return response()->json([
                'error' => 'Missing OAuth credentials',
                'hint' => 'Pass consumer_key as query parameter or use OAuth 1.0 Authorization header'
            ], 401);
        }

        // Find client by consumer key
        $client = OauthClient::where('consumer_key', $consumerKey)->first();

        if (!$client) {
            return response()->json([
                'error' => 'Invalid consumer key',
                'hint' => 'Register first at POST /api/oauth/register'
            ], 401);
        }

        // Verify OAuth 1.0 signature if Authorization header is present
        $authHeader = $request->header('Authorization');
        if ($authHeader && str_starts_with($authHeader, 'OAuth ')) {
            $oauthParams = $this->parseOAuthHeader($authHeader);

            // Check all required OAuth 1.0 parameters are present
            $required = [
                'oauth_consumer_key',
                'oauth_signature',
                'oauth_timestamp',
                'oauth_nonce',
                'oauth_signature_method'
            ];

            foreach ($required as $param) {
                if (empty($oauthParams[$param])) {
                    return response()->json([
                        'error' => "Missing OAuth 1.0 parameter: $param",
                        'oauth_version' => '1.0',
                        'signature_method' => 'HMAC-SHA1'
                    ], 401);
                }
            }

            // Verify timestamp is within 10 minutes to prevent replay attacks
            $timestamp = (int) $oauthParams['oauth_timestamp'];
            if (abs(time() - $timestamp) > 600) {
                return response()->json([
                    'error' => 'OAuth timestamp expired',
                    'hint' => 'Timestamp must be within 10 minutes of server time'
                ], 401);
            }

            // Verify HMAC-SHA1 signature
            $isValid = $this->verifySignature(
                $request->method(),
                $request->url(),
                $oauthParams,
                $client->consumer_secret
            );

            if (!$isValid) {
                return response()->json([
                    'error' => 'Invalid OAuth 1.0 signature',
                    'hint' => 'Signature verification failed. Make sure you are using HMAC-SHA1'
                ], 401);
            }
        }

        // Attach verified client to request
        $request->attributes->set('oauth_client', $client);
        $request->attributes->set('oauth_verified', true);

        return $next($request);
    }

    private function extractConsumerKey(Request $request): ?string
    {
        // First check query parameter
        $consumerKey = $request->query('consumer_key');
        if ($consumerKey) {
            return $consumerKey;
        }

        // Then check Authorization header
        $authHeader = $request->header('Authorization');
        if ($authHeader && str_starts_with($authHeader, 'OAuth ')) {
            preg_match('/oauth_consumer_key="([^"]+)"/', $authHeader, $matches);
            if (!empty($matches[1])) {
                return $matches[1];
            }
        }

        return null;
    }

    private function parseOAuthHeader(string $header): array
    {
        $params = [];
        $header = substr($header, 6); // Remove "OAuth "
        foreach (explode(', ', $header) as $part) {
            if (str_contains($part, '="')) {
                [$key, $value] = explode('="', $part, 2);
                $params[trim($key)] = urldecode(rtrim($value, '"'));
            }
        }
        return $params;
    }

    private function verifySignature(
        string $method,
        string $url,
        array $oauthParams,
        string $consumerSecret
    ): bool {
        // Remove signature from params before building base string
        $params = $oauthParams;
        unset($params['oauth_signature']);

        // Sort parameters alphabetically
        ksort($params);

        // Build parameter string
        $paramParts = [];
        foreach ($params as $key => $value) {
            $paramParts[] = rawurlencode($key) . '=' . rawurlencode($value);
        }
        $paramString = implode('&', $paramParts);

        // Build signature base string
        $baseString = strtoupper($method)
            . '&' . rawurlencode($url)
            . '&' . rawurlencode($paramString);

        // Build signing key
        $signingKey = rawurlencode($consumerSecret) . '&';

        // Generate expected HMAC-SHA1 signature
        $expectedSignature = base64_encode(
            hash_hmac('sha1', $baseString, $signingKey, true)
        );

        return hash_equals($expectedSignature, $oauthParams['oauth_signature']);
    }
}