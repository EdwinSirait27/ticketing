<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use App\Models\Tickets;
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
        {
            View::composer('*', function ($view) {
                if (auth()->check()) {
                    $openTicketCount = Tickets::where('user_id', auth()->id())
                        ->where('status', 'Open')
                        ->count();

                    $view->with('openTicketCount', $openTicketCount);
                }
            });
        }
        // Fallback menjaga IP user tetap benar bila config lama masih ter-cache saat deploy
        TrustProxies::at(config('trustedproxy.proxies') ?: '127.0.0.1,::1');

        // Batas semua POST /login per IP. Longgar karena satu kantor bisa berbagi satu IP;
        // pembatasan per akun ada di LoginThrottle.
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(60)
            ->by('login-route-ip:' . $request->ip())
            ->response(fn (Request $request, array $headers) => back()
                ->with('error', 'Too many login attempts. Try again in ' . ($headers['Retry-After'] ?? 60) . ' seconds.')));

        RateLimiter::for('guest-pages', fn (Request $request) => Limit::perMinute(300)->by('guest-pages:' . $request->ip()));

        // Limiter upload attachment per user (cegah spam upload yang memenuhi disk/bucket)
        RateLimiter::for('uploads', function (Request $request) {
            return [
                Limit::perMinute(20)->by('upload-min:' . ($request->user()?->id ?: $request->ip())),
                Limit::perHour(100)->by('upload-hour:' . ($request->user()?->id ?: $request->ip())),
            ];
        });

        // Paksa semua URL yang di-generate memakai https bila APP_URL https
        if (str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
         // Token bot WA (Authorization: Bearer) otomatis untuk semua request ke
  // bot di 127.0.0.1:3000 — dibutuhkan requireToken() di /opt/bots/wa-bot.
  \Illuminate\Support\Facades\Http::globalRequestMiddleware(
      function (\Psr\Http\Message\RequestInterface $request) {
          $uri = $request->getUri();
          $token = config('services.whatsapp.token');

          if ($token && $uri->getPort() === 3000 && in_array($uri->getHost(), ['127.0.0.1', 'localhost'], true)) {
              return $request->withHeader('Authorization', 'Bearer ' . $token);
          }

          return $request;
      }
  );
    }
}
