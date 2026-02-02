<?php

namespace App\Http\Controllers\Bot;

use App\Http\Controllers\Controller;
use App\Services\TelegramBotService;
use App\Services\CustomerService;
use App\Services\DebtService;
use App\Services\CalculatorService;
use App\Models\Customer;
use Illuminate\Http\Request;

class TelegramBotController extends Controller
{
    public function __construct(
        private TelegramBotService $botService,
        private CustomerService $customerService,
        private DebtService $debtService,
        private CalculatorService $calculatorService
    ) {
    }

    /**
     * Handle webhook from Telegram
     */
    public function webhook(Request $request)
    {
        $update = $request->all();

        // Handle callback query (inline keyboard buttons)
        if (isset($update['callback_query'])) {
            $this->handleCallbackQuery($update['callback_query']);
            return response()->json(['ok' => true]);
        }

        // Handle regular message
        if (isset($update['message'])) {
            $this->handleMessage($update['message']);
            return response()->json(['ok' => true]);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Handle callback query from inline keyboards
     */
    private function handleCallbackQuery(array $callbackQuery)
    {
        $chatId = $callbackQuery['message']['chat']['id'];
        $messageId = $callbackQuery['message']['message_id'];
        $data = $callbackQuery['data'];
        $telegramId = (string) $callbackQuery['from']['id'];

        // Verify admin
        $admin = $this->botService->verifyAdmin($telegramId);
        if (!$admin) {
            $this->botService->sendMessage($chatId, "❌ Sizda ruxsat yo'q");
            return;
        }

        // Main menu
        if ($data === 'main_menu') {
            $this->showMainMenu($chatId, $messageId);
            return;
        }

        // Add customer flow
        if ($data === 'add_customer') {
            $this->botService->setState($chatId, 'awaiting_customer_name');
            $this->botService->editMessage($chatId, $messageId, "👤 Mijoz ismini kiriting:");
            return;
        }

        // Find customer
        if ($data === 'find_customer') {
            $this->botService->setState($chatId, 'awaiting_search_query');
            $this->botService->editMessage($chatId, $messageId, "🔍 Mijoz ismi yoki telefon raqamini kiriting:");
            return;
        }

        // List debtors
        if ($data === 'list_debtors') {
            $this->showDebtorsList($chatId, $messageId);
            return;
        }

        // Help
        if ($data === 'help') {
            $this->showHelp($chatId, $messageId);
            return;
        }

        // Customer actions (add_debt_123, payment_123, etc.)
        if (str_starts_with($data, 'add_debt_')) {
            $customerId = (int) str_replace('add_debt_', '', $data);
            $this->botService->setState($chatId, 'awaiting_debt_amount', ['customer_id' => $customerId]);
            $this->botService->editMessage($chatId, $messageId, "💰 Qarz summasini kiriting:");
            return;
        }

        if (str_starts_with($data, 'payment_')) {
            $customerId = (int) str_replace('payment_', '', $data);
            $this->botService->setState($chatId, 'awaiting_payment_amount', ['customer_id' => $customerId]);
            $this->botService->editMessage($chatId, $messageId, "💵 To'lov summasini kiriting:");
            return;
        }

        if (str_starts_with($data, 'update_debt_')) {
            $customerId = (int) str_replace('update_debt_', '', $data);
            $customer = Customer::find($customerId);
            $this->botService->setState($chatId, 'awaiting_calculator_expression', ['customer_id' => $customerId]);
            $this->botService->editMessage(
                $chatId,
                $messageId,
                "🧮 <b>Kalkulyator</b>\n\nJoriy qarz: <b>{$customer->formatted_debt}</b>\n\nIfoda kiriting:\n+500 - qo'shish\n-200 - to'lov\n=1000 - o'zgartirish"
            );
            return;
        }

        if (str_starts_with($data, 'history_')) {
            $customerId = (int) str_replace('history_', '', $data);
            $this->showCustomerHistory($chatId, $messageId, $customerId);
            return;
        }

        if (str_starts_with($data, 'customer_')) {
            $customerId = (int) str_replace('customer_', '', $data);
            $this->showCustomerDetail($chatId, $messageId, $customerId);
            return;
        }
    }

    /**
     * Handle regular text messages
     */
    private function handleMessage(array $message)
    {
        $chatId = $message['chat']['id'];
        $text = $message['text'] ?? '';
        $telegramId = (string) $message['from']['id'];

        // Verify admin
        $admin = $this->botService->verifyAdmin($telegramId);
        if (!$admin) {
            $this->botService->sendMessage($chatId, "❌ Sizda ruxsat yo'q");
            return;
        }

        // Handle commands
        if (str_starts_with($text, '/')) {
            $this->handleCommand($chatId, $text);
            return;
        }

        // Handle conversation flow based on state
        $state = $this->botService->getState($chatId);
        if (!$state) {
            $this->showMainMenu($chatId);
            return;
        }

        $this->handleConversationState($chatId, $text, $state, $admin->id);
    }

    /**
     * Handle bot commands
     */
    private function handleCommand(int $chatId, string $command)
    {
        if ($command === '/start') {
            $this->showMainMenu($chatId);
            return;
        }

        $this->botService->sendMessage($chatId, "❓ Noma'lum buyruq. /start bosing");
    }

    /**
     * Handle conversation state
     */
    private function handleConversationState(int $chatId, string $text, array $state, int $adminId)
    {
        $currentState = $state['state'];
        $data = $state['data'] ?? [];

        switch ($currentState) {
            case 'awaiting_customer_name':
                $this->botService->setState($chatId, 'awaiting_customer_phone', ['name' => $text]);
                $this->botService->sendMessage($chatId, "📱 Telefon raqamini kiriting:");
                break;

            case 'awaiting_customer_phone':
                $customer = $this->customerService->create([
                    'name' => $data['name'],
                    'phone' => $text,
                    'initial_debt' => 0,
                ], $adminId);

                $this->botService->clearState($chatId);
                $this->botService->sendMessage(
                    $chatId,
                    "✅ Mijoz qo'shildi!\n\n" . $this->botService->formatCustomerInfo($customer),
                    $this->botService->getCustomerActionsKeyboard($customer->id)
                );
                break;

            case 'awaiting_search_query':
                $customers = $this->customerService->search($text);
                $this->botService->clearState($chatId);

                if ($customers->isEmpty()) {
                    $this->botService->sendMessage($chatId, "❌ Mijoz topilmadi", $this->botService->getMainMenuKeyboard());
                } else {
                    $keyboard = [
                        'inline_keyboard' => $customers->take(10)->map(fn($c) => [
                            ['text' => "{$c->name} - {$c->formatted_debt}", 'callback_data' => "customer_{$c->id}"]
                        ])->toArray()
                    ];
                    $keyboard['inline_keyboard'][] = [['text' => '🏠 Bosh menyu', 'callback_data' => 'main_menu']];

                    $this->botService->sendMessage($chatId, "🔍 Topilgan mijozlar:", $keyboard);
                }
                break;

            case 'awaiting_debt_amount':
                $amount = (float) $text;
                $customer = Customer::find($data['customer_id']);

                $this->debtService->addDebt($customer, $amount, $adminId);
                $this->botService->clearState($chatId);

                $customer->refresh();
                $this->botService->sendMessage(
                    $chatId,
                    "✅ Qarz qo'shildi!\n\n" . $this->botService->formatCustomerInfo($customer),
                    $this->botService->getCustomerActionsKeyboard($customer->id)
                );
                break;

            case 'awaiting_payment_amount':
                $amount = (float) $text;
                $customer = Customer::find($data['customer_id']);

                $this->debtService->recordPayment($customer, $amount, $adminId);
                $this->botService->clearState($chatId);

                $customer->refresh();
                $this->botService->sendMessage(
                    $chatId,
                    "✅ To'lov qabul qilindi!\n\n" . $this->botService->formatCustomerInfo($customer),
                    $this->botService->getCustomerActionsKeyboard($customer->id)
                );
                break;

            case 'awaiting_calculator_expression':
                $customer = Customer::find($data['customer_id']);
                $calculation = $this->calculatorService->parseExpression($customer->current_debt, $text);

                $this->debtService->setDebt($customer, $calculation['result'], $adminId, $calculation['description']);
                $this->botService->clearState($chatId);

                $customer->refresh();
                $this->botService->sendMessage(
                    $chatId,
                    "✅ Qarz yangilandi!\n\n" . $this->botService->formatCustomerInfo($customer),
                    $this->botService->getCustomerActionsKeyboard($customer->id)
                );
                break;
        }
    }

    /**
     * Show main menu
     */
    private function showMainMenu(int $chatId, ?int $messageId = null)
    {
        $text = "🏠 <b>Bosh menyu</b>\n\nKerakli amalini tanlang:";
        $keyboard = $this->botService->getMainMenuKeyboard();

        if ($messageId) {
            $this->botService->editMessage($chatId, $messageId, $text, $keyboard);
        } else {
            $this->botService->sendMessage($chatId, $text, $keyboard);
        }
    }

    /**
     * Show debtors list
     */
    private function showDebtorsList(int $chatId, int $messageId)
    {
        $debtors = $this->customerService->getWithDebt(10);

        if ($debtors->isEmpty()) {
            $this->botService->editMessage($chatId, $messageId, "✅ Qarzorlar yo'q!", $this->botService->getMainMenuKeyboard());
            return;
        }

        $keyboard = [
            'inline_keyboard' => $debtors->map(fn($c) => [
                ['text' => "{$c->name} - {$c->formatted_debt}", 'callback_data' => "customer_{$c->id}"]
            ])->toArray()
        ];
        $keyboard['inline_keyboard'][] = [['text' => '🏠 Bosh menyu', 'callback_data' => 'main_menu']];

        $this->botService->editMessage($chatId, $messageId, "📋 <b>Qarzorlar ro'yxati:</b>", $keyboard);
    }

    /**
     * Show customer detail
     */
    private function showCustomerDetail(int $chatId, int $messageId, int $customerId)
    {
        $customer = Customer::find($customerId);

        if (!$customer) {
            $this->botService->editMessage($chatId, $messageId, "❌ Mijoz topilmadi", $this->botService->getMainMenuKeyboard());
            return;
        }

        $text = $this->botService->formatCustomerInfo($customer);
        $keyboard = $this->botService->getCustomerActionsKeyboard($customer->id);

        $this->botService->editMessage($chatId, $messageId, $text, $keyboard);
    }

    /**
     * Show customer history
     */
    private function showCustomerHistory(int $chatId, int $messageId, int $customerId)
    {
        $customer = Customer::find($customerId);
        $history = $this->debtService->getHistory($customer, 5);

        $text = "📊 <b>{$customer->name} - Tarix</b>\n\n";

        if ($history->isEmpty()) {
            $text .= "❌ Tarix bo'sh";
        } else {
            foreach ($history as $item) {
                $text .= sprintf(
                    "📅 %s\n%s: %s → %s\n%s\n\n",
                    $item->created_at->format('d.m.Y H:i'),
                    $item->action_type->label(),
                    number_format($item->previous_amount, 0, '.', ' '),
                    number_format($item->new_amount, 0, '.', ' '),
                    $item->description ?? ''
                );
            }
        }

        $keyboard = [
            'inline_keyboard' => [
                [['text' => '◀️ Orqaga', 'callback_data' => "customer_{$customerId}"]],
                [['text' => '🏠 Bosh menyu', 'callback_data' => 'main_menu']],
            ]
        ];

        $this->botService->editMessage($chatId, $messageId, $text, $keyboard);
    }

    /**
     * Show help
     */
    private function showHelp(int $chatId, int $messageId)
    {
        $text = "❓ <b>Yordam</b>\n\n";
        $text .= "Bot orqali quyidagilarni amalga oshirishingiz mumkin:\n\n";
        $text .= "➕ Yangi mijoz qo'shish\n";
        $text .= "🔍 Mijoz qidirish\n";
        $text .= "📋 Qarzorlar ro'yxatini ko'rish\n";
        $text .= "💰 Qarz qo'shish\n";
        $text .= "💵 To'lov qabul qilish\n";
        $text .= "🧮 Qarzni o'zgartirish (kalkulyator)\n";
        $text .= "📊 Tarixni ko'rish\n\n";
        $text .= "Kalkulyator:\n";
        $text .= "+500 - qarz qo'shish\n";
        $text .= "-200 - to'lov qilish\n";
        $text .= "=1000 - qarzni o'zgartirish";

        $this->botService->editMessage($chatId, $messageId, $text, $this->botService->getMainMenuKeyboard());
    }
}
