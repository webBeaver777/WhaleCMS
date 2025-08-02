<?php

namespace App\Providers;

use App\Http\Integrations\AMLBot\ApiConnector as AMLBotApiConnector;
use App\Models\Contest;
use App\Models\FaqItem;
use App\Models\FaqSection;
use App\Models\Notification;
use App\Support\Api\MFApiManager;
use App\Support\MenuManager;
use App\Support\Websockets\WebsocketsManager;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('websockets.event', function () {
            return new WebsocketsManager;
        });

        $this->app->bind('metaforce.api', function () {
            return new MFApiManager;
        });

        $this->app->bind('sidebar.menu', function () {
            return new MenuManager;
        });

        $this->app->bind('aml.bot', function () {
            return new AMLBotApiConnector;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!defined('CURL_SSLVERSION_TLSv1_2')) {
            define('CURL_SSLVERSION_TLSv1_2', 6);
        }

        if ($this->app->environment('local') && request()->header('x-forwarded-proto') == 'https') {
            URL::forceScheme('https');
        }

        Relation::morphMap(['notification' => Notification::class]);
        Relation::morphMap(['contest' => Contest::class]);
        Relation::morphMap(['faq_section' => FaqSection::class]);
        Relation::morphMap(['faq_item' => FaqItem::class]);
    }
}
