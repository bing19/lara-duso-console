<?php

namespace App\Http\Middleware;

use App;
use App\User;
use App\Language;
use App\Notification;
use Closure;

class SettingsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (User::getUserDefinedLang() !== '' && User::getUserDefinedLang() !== NULL) {
            $lang = User::getUserDefinedLang();
        }else{
            $lang = Language::getMainLang();
        }
        App::setLocale($lang);
        date_default_timezone_set("Europe/Kiev");
        
        $notifications = Notification::getAllNotifications();
        view()->share(['notifications' => $notifications]);

        return $next($request);
    }
}
