<?php

namespace App\Providers;

use App\Auth\Adapter\EloquentUserRepository;
use App\Auth\Port\UserRepositoryInterface;
use App\Conversation\Adapter\EloquentConversationRepository;
use App\Conversation\Port\ConversationRepositoryInterface;
use App\Message\Adapter\EloquentMessageRepository;
use App\Message\Port\MessageRepositoryInterface;
use App\Shared\Events\EventBusInterface;
use App\Shared\Events\InProcessBus;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(ConversationRepositoryInterface::class, EloquentConversationRepository::class);
        $this->app->bind(MessageRepositoryInterface::class, EloquentMessageRepository::class);
        $this->app->singleton(EventBusInterface::class, InProcessBus::class);
    }

    public function boot(): void
    {
    }
}
