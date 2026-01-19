<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;

class FirebaseService
{
    protected string $accessToken;

    public function __construct()
    {
        $this->accessToken = $this->getAccessToken();
    }

    protected function getAccessToken(): string
    {
        $credentials = new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/firebase.messaging',
            json_decode(
                file_get_contents(config('firebase.credentials')),
                true
            )
        );

        $credentials->fetchAuthToken();

        return $credentials->getLastReceivedToken()['access_token'];
    }

    public function sendNotification(string $token, string $title, string $body, array $extraData = []): array
    {
        $url = 'https://fcm.googleapis.com/v1/projects/' .
            config('firebase.project_id') .
            '/messages:send';

        return Http::withToken($this->accessToken)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($url, [
                'message' => [
                    'token' => $token,

                    // ANDROID priority (reduces delay)
                    'android' => [
                        'priority' => 'HIGH',
                    ],

                    // WEB priority
                    'webpush' => [
                        'headers' => [
                            'Urgency' => 'high',
                        ],
                    ],

                    // ✅ DATA ONLY (SOURCE OF TRUTH)
                    'data' => array_merge([
                        'title' => $title,
                        'body'  => $body,
                        'icon'  => 'https://yaillow.com/logo.png',
                        'url'   => 'https://yaillow.com/testing',
                    ], $extraData),
                ],
            ])->json();
    }
}
