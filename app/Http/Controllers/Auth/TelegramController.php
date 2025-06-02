<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TelegramController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // 1. Get initData from the request
        $initData = $request->input('initData');

        if (empty($initData)) {
            return response()->json(['error' => 'initData is required'], 400);
        }

        // 2. Verify the Telegram WebApp data
        $isValid = $this->validateTelegramData($initData);

        if (!$isValid) {
            return response()->json(['error' => 'Invalid Telegram data'], 401);
        }

        // 3. Extract user data from initData
        $userData = $this->parseInitData($initData);

        if (!$userData) {
            return response()->json(['error' => 'Failed to parse user data'], 400);
        }

        // 4. Authenticate or register the user
        $user = $this->findOrCreateUser($userData);

        // 5. Log the user in (if using Laravel's auth system)
        auth()->login($user);

        $request->session()->regenerate();

        // 6. Return success response
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Validate Telegram WebApp initData
     */
    private function validateTelegramData(string $initData): bool
    {
        try {
            $telegramBotToken = config('services.telegram.bot_token');

            // Parse the initData (query string format)
            parse_str($initData, $data);

            // Extract hash and check data integrity
            $hash = $data['hash'] ?? '';
            $checkString = collect($data)
                ->except('hash')
                ->map(fn ($val, $key) => "$key=$val")
                ->sort()
                ->implode("\n");

            $secretKey = hash_hmac('sha256', $telegramBotToken, 'WebAppData', true);
            $computedHash = bin2hex(hash_hmac('sha256', $checkString, $secretKey, true));

            return hash_equals($hash, $computedHash);
        } catch (\Exception $e) {
            Log::error('Telegram auth validation failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Parse user data from initData
     */
    private function parseInitData(string $initData): ?array
    {
        parse_str($initData, $parsed);

        if (empty($parsed['user'])) {
            return null;
        }

        return json_decode($parsed['user'], true);
    }

    /**
     * Find or create a user based on Telegram data
     */
    private function findOrCreateUser(array $userData)
    {
        // Ensure telegram_id exists in userData
        if (!isset($userData['id'])) {
            throw new \Exception('Telegram user ID missing');
        }

        return \App\Models\User::firstOrCreate(
            ['telegram_id' => $userData['id']], // Search condition
            [
                'name' => trim($userData['first_name'] . ' ' . ($userData['last_name'] ?? '')),
                'email' => $userData['email'] ?? $this->generateTelegramEmail($userData['id']),
                'password' => bcrypt(Str::random(32)),
                'avatar' => $userData['photo_url'] ?? null,
            ]
        );
    }

    private function generateTelegramEmail($telegramId): string
    {
        return "tg{$telegramId}_".Str::random(8)."@telegram.user";
    }
}
