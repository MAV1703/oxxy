<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Livewire\Component;

class NewOrderForm extends Component
{
    public $userName;

    public $phone;

    public $size;

    public $date;

    public $isUrgently = false;

    public $description;

    public $files = [];

    public $agreePrivacy = false;

    public $agreeOffer = false;

    public function saveOrder()
    {
        $this->validate([
            'userName' => 'required|min:2',
            'phone' => 'required|digits:11',
            'description' => 'required',
            'files.*' => 'nullable|max:10240',
            'agreePrivacy' => 'accepted',
            'agreeOffer' => 'accepted',
        ], [
            'userName.required' => 'Пожалуйста, укажите ваше имя.',
            'userName.min' => 'Имя должно содержать хотя бы 2 буквы.',
            'phone.required' => 'Укажите номер телефона.',
            'phone.digits' => 'Телефон должен состоять из 11 цифр (например, 79171234567).',
            'description.required' => 'Пожалуйста, опишите, что вы хотите заказать.',
            'files.*.max' => 'Файл слишком большой. Максимальный размер — 10 МБ.',
            'agreePrivacy.accepted' => 'Необходимо согласие с политикой конфиденциальности.',
            'agreeOffer.accepted' => 'Необходимо согласие с публичной офертой.',
        ]);

        // 1. Ищем/создаем пользователя
        $user = User::firstOrCreate(
            ['phone' => $this->phone],
            [
                'name' => $this->userName,
                'phone' => $this->phone,
                'email' => 'guest_'.Str::random(8).'@example.com',
                'password' => Hash::make(Str::random(16)),
                'status' => 'client',
            ]
        );

        // 2. Логиним
        Auth::login($user);

        // 3. Сохраняем файлы
        $savedPaths = [];
        if (! empty($this->files)) {
            foreach ($this->files as $file) {
                if (is_array($file) && isset($file['path'])) {
                    $fileName = time().'_'.uniqid().'.'.$file['extension'];

                    File::copy(
                        $file['path'],
                        storage_path('app/public/orders/'.$fileName)
                    );

                    $savedPaths[] = 'orders/'.$fileName;
                }
            }
        }

        // 4. Форматируем дату
        $formattedDate = null;
        if ($this->date) {
            try {
                $formattedDate = Carbon::createFromFormat('d.m.Y', $this->date)->format('Y-m-d');
            } catch (\Exception $e) {
                // Если формат неверный, оставляем null
            }
        }

        // 5. Создаем заказ
        $order = Order::create([
            'user_id' => $user->id,
            'user_name' => $this->userName,
            'user_phone' => $this->phone,
            'size' => $this->size,
            'date' => $formattedDate,
            'is_urgently' => $this->isUrgently ?? false,
            'description' => $this->description,
            'files' => $savedPaths,
            'status_id' => 1,
        ]);

        // 5.1. Создаем чат заказа (клиент ↔ первый админ)
        $order->ensureChatConversation();

        // 5.2. Отправляем уведомление админу в MAX
        $this->sendMaxNotification($order);

        // 6. Редирект на страницу заказа
        $this->dispatch('order-created');

        return $this->redirect(route('order.show', ['token' => $order->token, 'welcome' => 1]), navigate: true);
    }

    /**
     * Отправка уведомления админу в мессенджер MAX
     */
    private function sendMaxNotification(Order $order)
    {
        // Ищем всех админов, у которых заполнен max_id
        $admins = User::where('status', 'admin')->whereNotNull('max_id')->get();

        // Формируем ссылку на заказ
        $orderLink = route('order.show', ['token' => $order->token]);

        // Формируем текст сообщения со смайликами
        $messageText = "🔔 Новый заказ на сайте!\n\n"
                     ."👤 Имя: {$order->user_name}\n"
                     ."📞 Телефон: {$order->user_phone}\n\n"
                     ."🔗 Ссылка на заказ: {$orderLink}";

        foreach ($admins as $admin) {
            // Отправляем POST-запрос в MAX API
            Http::withOptions([
                'verify' => config('services.max.cert_path'), // Используем наш сертификат
            ])->withHeaders([
                'Authorization' => config('services.max.token'),
            ])->post('https://platform-api2.max.ru/messages?user_id='.$admin->max_id, [
                'text' => $messageText,
            ]);
        }
    }

    public function render()
    {
        return view('livewire.new-order-form');
    }
}
