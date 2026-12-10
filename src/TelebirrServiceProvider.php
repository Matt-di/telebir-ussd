<?php

namespace Mattdi\Telebirr;

use Illuminate\Support\ServiceProvider;
use Mattdi\Telebirr\Client\TelebirrClient;
use Mattdi\Telebirr\Requests\BuyGoodsRequestBuilder;
use Mattdi\Telebirr\Responses\InitTransactionResponseParser;
use Mattdi\Telebirr\Security\ConfigSecurityCredentialProvider;
use Mattdi\Telebirr\Security\SecurityCredentialProvider;
use Mattdi\Telebirr\Webhooks\IdempotencyChecker;
use Mattdi\Telebirr\Webhooks\NullIdempotencyChecker;
use Mattdi\Telebirr\Webhooks\ResultHandler;

class TelebirrServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/telebirr_ussd.php', 'telebirr_ussd');

        $this->app->singleton(SecurityCredentialProvider::class, ConfigSecurityCredentialProvider::class);
        $this->app->singleton(IdempotencyChecker::class, NullIdempotencyChecker::class);

        $this->app->singleton(BuyGoodsRequestBuilder::class);
        $this->app->singleton(InitTransactionResponseParser::class);
        $this->app->singleton(TelebirrClient::class);
        $this->app->singleton(ResultHandler::class);

        $this->app->singleton(Telebirr::class, function ($app) {
            return new Telebirr(
                $app->make(TelebirrClient::class),
                $app->make(ResultHandler::class),
            );
        });

        $this->app->alias(Telebirr::class, 'telebirr');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/telebirr_ussd.php' => config_path('telebirr_ussd.php'),
        ], 'telebirr-ussd-config');

        if (config('telebirr_ussd.webhook.enabled', false)) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/telebirr.php');
        }
    }
}
