<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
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
        // Limiter untuk POST /login (semua request, berhasil maupun gagal).
        // Lapis tambahan di atas limiter percobaan gagal di AuthController.
        RateLimiter::for('login', function (Request $request) {
            $username = strtolower(trim((string) $request->input('username')));
            $tooMany  = fn (Request $request, array $headers) => back()
                ->with('error', 'Too many login attempts. Try again in ' . ($headers['Retry-After'] ?? 60) . ' seconds.');

            return [
                Limit::perMinute(10)->by('login-route-ip:' . $request->ip())->response($tooMany),
                Limit::perMinute(5)->by('login-route-user:' . $username . '|' . $request->ip())->response($tooMany),
            ];
        });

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
    }
}
