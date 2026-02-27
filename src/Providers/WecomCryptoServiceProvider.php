<?php

namespace YooloMine\WecomCrypto\Providers;

use Illuminate\Support\ServiceProvider;
use YooloMine\WecomCrypto\WXBizMsgCrypt;

class WecomCryptoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/wecom_crypto.php',
            'wecom_crypto'
        );

        $this->app->singleton('wxcrypt', function () {
            return new WXBizMsgCrypt(
                config('wecom_crypto.token', ''),
                config('wecom_crypto.encodingAesKey', ''),
                config('wecom_crypto.corpId', '')
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/wecom_crypto.php' => config_path('wecom_crypto.php'),
            ], 'wecom-crypto-config');
        }
    }
}
