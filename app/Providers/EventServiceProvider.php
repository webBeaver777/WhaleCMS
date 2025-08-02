<?php

namespace App\Providers;

use App\Models\ChangeWallet;
use App\Models\ChangeWalletAppeal;
use App\Models\ChangeWalletStatus;
use App\Models\ContentFile;
use App\Models\Message;
use App\Models\Notification;
use App\Models\UserSetting;
use App\Observers\ChangeWalletAppealObserver;
use App\Observers\ChangeWalletObserver;
use App\Observers\ChangeWalletStatusObserver;
use App\Observers\ContentFileObserver;
use App\Observers\NotificationObserver;
use App\Observers\TicketMessageObserver;
use App\Observers\UserSettingObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        /*NotificationCreated::class => [
            ReceiveNotificationDataListener::class
        ]*/
    ];

    protected $observers = [
        Notification::class => [
            NotificationObserver::class,
        ],
        Message::class => [
            TicketMessageObserver::class,
        ],
        UserSetting::class => [
            UserSettingObserver::class,
        ],
        ChangeWalletStatus::class => [
            ChangeWalletStatusObserver::class,
        ],
        ChangeWalletAppeal::class => [
            ChangeWalletAppealObserver::class,
        ],
        ChangeWallet::class => [
            ChangeWalletObserver::class,
        ],
        ContentFile::class => [
            ContentFileObserver::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
