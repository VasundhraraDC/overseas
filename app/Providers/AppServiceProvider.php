<?php


namespace App\Providers;


use Illuminate\Support\Facades\URL;

use Illuminate\Support\ServiceProvider;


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

        // Respect the APP_URL you set in .env (with your subdirectory)

        $url = config('app.url');


        if ($url) {

            URL::forceRootUrl($url);


            // If your APP_URL is https://..., also force HTTPS links

            if (parse_url($url, PHP_URL_SCHEME) === 'https') {

                URL::forceScheme('https');

            }

        }

    }

}

