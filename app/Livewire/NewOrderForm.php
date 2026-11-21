<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewOrderForm extends Component
{
    public $userName;
    public $phone;
    public $size;
    public $date;
    public $isUrgently = false; // <-- Важно: дефолтное значение false, а не null
    public $description;
    public $files = [];
    
    public function saveOrder()
{
    $this->validate([
        'userName' => 'required|min:2',
        'phone' => 'required|digits:11',
        'description' => 'required',
        'files.*' => 'nullable|max:10240',
    ], [
        // Кастомные сообщения на русском
        'userName.required' => 'Пожалуйста, укажите ваше имя.',
        'userName.min' => 'Имя должно содержать хотя бы 2 буквы.',
        'phone.required' => 'Укажите номер телефона.',
        'phone.digits' => 'Телефон должен состоять из 11 цифр (например, 79171234567).',
        'description.required' => 'Пожалуйста, опишите, что вы хотите заказать.',
        'files.*.max' => 'Файл слишком большой. Максимальный размер — 10 МБ.',
    ]);

        // 1. Ищем/создаем пользователя
        $user = User::firstOrCreate(
            ['phone' => $this->phone],
            [
                'name' => $this->userName,
                'phone' => $this->phone,
                'email' => 'guest_' . Str::random(8) . '@example.com',
                'password' => Hash::make(Str::random(16)),
                'status' => 'client',
            ]
        );

        // 2. Логиним
        Auth::login($user);

        // 3. Сохраняем файлы
        $savedPaths = [];
        if (!empty($this->files)) {
            foreach ($this->files as $file) {
                if (is_array($file) && isset($file['path'])) {
                    $fileName = time() . '_' . uniqid() . '.' . $file['extension'];
                    
                    File::copy(
                        $file['path'], 
                        storage_path('app/public/orders/' . $fileName)
                    );
                    
                    $savedPaths[] = 'orders/' . $fileName;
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
            'is_urgently' => $this->isUrgently ?? false, // Страховка на случай null
            'description' => $this->description,
            'files' => $savedPaths,
            'status_id' => 1,
        ]);

        // 5.1. Создаем чат заказа (клиент ↔ первый админ)
        $order->ensureChatConversation();

        // 6. Редирект на страницу заказа
        return $this->redirect(route('order.show', ['token' => $order->token, 'welcome' => 1]), navigate: true);
    }
    
    public function render()
    {
        return view('livewire.new-order-form');
    }
}