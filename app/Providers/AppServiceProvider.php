<?php

namespace App\Providers;

use App\Observers\ChatMessageObserver;
use Illuminate\Support\ServiceProvider;
use UnseenCodes\Chat\Models\Message as ChatMessage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $messageModel = config('chat.models.message', ChatMessage::class);

        $messageModel::observe(ChatMessageObserver::class);
    }
}
