<?php

namespace App\Providers;

use App\Contracts\ExplainsAlerts;
use App\Services\Ai\ClaudeAlertExplainer;
use App\Services\LocalizedPages;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ExplainsAlerts::class, ClaudeAlertExplainer::class);
        $this->app->bind(HttpClientInterface::class, fn () => HttpClient::create());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        URL::forceHttps($this->app->isProduction());

        View::share('localizedPages', $this->app->make(LocalizedPages::class));

        /*
         * Brevo's HTTPS API: shared hosting often blocks outgoing SMTP ports, but not port 443.
         */
        Mail::extend('brevo', fn (array $config) => (new BrevoTransportFactory(client: $this->app->make(HttpClientInterface::class)))
            ->create(new Dsn('brevo+api', 'default', $config['key'] ?? null)));

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(120)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by(
            Str::transliterate(Str::lower($request->string('email')).'|'.$request->ip())
        ));

        RateLimiter::for('imports', fn (Request $request) => Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('password-reset', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));
    }
}
