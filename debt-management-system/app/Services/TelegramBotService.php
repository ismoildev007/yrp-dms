<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Customer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TelegramBotService
{
    private string $token;
    private string $apiUrl;

    public function __construct()
    {
        $this->token = config('services.telegram.bot_token');
        $this->apiUrl = "https://api.telegram.org/bot{$this->token}";
    }

    /**
     * Send message to user
     */
    public function sendMessage(int $chatId, string $text, ?array $keyboard = null): array
    {
        $params = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ];

        if ($keyboard) {
            $params['reply_markup'] = json_encode($keyboard);
        }

        return $this->makeRequest('sendMessage', $params);
    }

    /**
     * Edit message
     */
    public function editMessage(int $chatId, int $messageId, string $text, ?array $keyboard = null): array
    {
        $params = [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ];

        if ($keyboard) {
            $params['reply_markup'] = json_encode($keyboard);
        }

        return $this->makeRequest('editMessageText', $params);
    }

    /**
     * Get main menu keyboard
     */
    public function getMainMenuKeyboard(): array
    {
        return [
            'inline_keyboard' => [
                [
                    ['text' => '➕ Mijoz qo\'shish', 'callback_data' => 'add_customer'],
                    ['text' => '🔍 Qidirish', 'callback_data' => 'find_customer'],
                ],
                [
                    ['text' => '📋 Qarzorlar ro\'yxati', 'callback_data' => 'list_debtors'],
                    ['text' => '❓ Yordam', 'callback_data' => 'help'],
                ],
            ],
        ];
    }

    /**
     * Get customer actions keyboard
     */
    public function getCustomerActionsKeyboard(int $customerId): array
    {
        return [
            'inline_keyboard' => [
                [
                    ['text' => '➕ Qarz qo\'shish', 'callback_data' => "add_debt_{$customerId}"],
                    ['text' => '💰 To\'lov', 'callback_data' => "payment_{$customerId}"],
                ],
                [
                    ['text' => '🧮 Qarzni o\'zgartirish', 'callback_data' => "update_debt_{$customerId}"],
                    ['text' => '📊 Tarix', 'callback_data' => "history_{$customerId}"],
                ],
                [
                    ['text' => '🏠 Bosh menyu', 'callback_data' => 'main_menu'],
                ],
            ],
        ];
    }

    /**
     * Store user state for conversation flow
     */
    public function setState(int $chatId, string $state, ?array $data = null): void
    {
        Cache::put("bot_state_{$chatId}", [
            'state' => $state,
            'data' => $data,
        ], now()->addHours(24));
    }

    /**
     * Get user state
     */
    public function getState(int $chatId): ?array
    {
        return Cache::get("bot_state_{$chatId}");
    }

    /**
     * Clear user state
     */
    public function clearState(int $chatId): void
    {
        Cache::forget("bot_state_{$chatId}");
    }

    /**
     * Format customer info message
     */
    public function formatCustomerInfo(Customer $customer): string
    {
        return sprintf(
            "👤 <b>%s</b>\n📱 %s\n\n💰 Qarz: <b>%s</b>",
            $customer->name,
            $customer->phone,
            $customer->formatted_debt
        );
    }

    /**
     * Format customer list message
     */
    public function formatCustomerList(array $customers): string
    {
        if (empty($customers)) {
            return "❌ Mijozlar topilmadi";
        }

        $message = "📋 <b>Qarzorlar ro'yxati:</b>\n\n";

        foreach ($customers as $index => $customer) {
            $message .= sprintf(
                "%d. %s\n   📱 %s\n   💰 %s\n\n",
                $index + 1,
                $customer->name,
                $customer->phone,
                $customer->formatted_debt
            );
        }

        return $message;
    }

    /**
     * Verify admin by telegram ID
     */
    public function verifyAdmin(string $telegramId): ?Admin
    {
        return Admin::where('telegram_id', $telegramId)->first();
    }

    /**
     * Make API request
     */
    private function makeRequest(string $method, array $params): array
    {
        $response = Http::post("{$this->apiUrl}/{$method}", $params);
        return $response->json();
    }

    /**
     * Set webhook
     */
    public function setWebhook(string $url): array
    {
        return $this->makeRequest('setWebhook', ['url' => $url]);
    }

    /**
     * Delete webhook
     */
    public function deleteWebhook(): array
    {
        return $this->makeRequest('deleteWebhook', []);
    }
}
