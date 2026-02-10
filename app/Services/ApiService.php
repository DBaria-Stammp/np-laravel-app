<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ApiService
{
    private static function getBaseUrl(): string
    {
        // Check if we're using ngrok (set this in .env or config)
        $ngrokUrl = config('app.ngrok_url') ?: env('NGROK_URL');
        
        if ($ngrokUrl) {
            // Ensure ngrok URL ends with exactly one slash
            return rtrim($ngrokUrl, '/') . '/';
        }
        
        // Auto-detect if we're accessing via ngrok or other external URL
        if (isset($_SERVER['HTTP_HOST'])) {
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'];
            return "{$protocol}://{$host}/";
        }
        
        return url('/');
    }

    private static function getHeaders(): array
    {
        $token = Session::get('api_token');
        
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => $token ? "Bearer {$token}" : null,
        ];
    }

    public static function post(string $url, array $data = []): array
    {
        $fullUrl = str_starts_with($url, 'http') ? $url : self::getBaseUrl() . ltrim($url, '/');
        $response = Http::withHeaders(self::getHeaders())->post($fullUrl, $data);
        
        return [
            'success' => $response->successful(),
            'data' => $response->json(),
            'status' => $response->status(),
        ];
    }

    public static function get(string $url): array
    {
        $fullUrl = str_starts_with($url, 'http') ? $url : self::getBaseUrl() . ltrim($url, '/');
        $response = Http::withHeaders(self::getHeaders())->get($fullUrl);
        
        return [
            'success' => $response->successful(),
            'data' => $response->json(),
            'status' => $response->status(),
        ];
    }

    public static function put(string $url, array $data = []): array
    {
        $fullUrl = str_starts_with($url, 'http') ? $url : self::getBaseUrl() . ltrim($url, '/');
        $response = Http::withHeaders(self::getHeaders())->put($fullUrl, $data);
        
        return [
            'success' => $response->successful(),
            'data' => $response->json(),
            'status' => $response->status(),
        ];
    }

    public static function delete(string $url): array
    {
        $fullUrl = str_starts_with($url, 'http') ? $url : self::getBaseUrl() . ltrim($url, '/');
        $response = Http::withHeaders(self::getHeaders())->delete($fullUrl);
        
        return [
            'success' => $response->successful(),
            'data' => $response->json(),
            'status' => $response->status(),
        ];
    }

    public static function storeToken(string $token): void
    {
        Session::put('api_token', $token);
    }

    public static function clearToken(): void
    {
        Session::forget('api_token');
    }

    public static function hasToken(): bool
    {
        return Session::has('api_token');
    }
}
