<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Frontend;
use App\Models\Property;
use App\Constants\Status;
use App\Models\SupportTicket;
use App\Models\FinanceRequest;
use App\Models\ServiceRequest;
use App\Models\PropertyRequest;
use App\Models\MarketingRequest;
use App\Models\AdminNotification;
use App\Models\PropertyRequestSend;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Config;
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





        $viewShare['general'] = gs();
        $viewShare['emptyMessage'] = 'Data not found';
        view()->share($viewShare);

        view()->composer('partials.seo', function ($view) {
            $seo = Frontend::where('data_keys', 'seo.data')->first();
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });


        view()->composer('admin.partials.sidenav', function ($view) {
            $view->with([
                'emailUnverifiedUsersCount' => User::emailUnverified()->count(),
                'mobileUnverifiedUsersCount' => User::mobileUnverified()->count(),
                'pendingSupportCount' => SupportTicket::whereIN('status', [Status::TICKET_OPEN, Status::TICKET_REPLY])->count(),

            ]);
        });

        view()->composer('admin.partials.topnav', function ($view) {
            $view->with([
                'adminNotifications' => AdminNotification::where('is_read', Status::NO)->with('user')->orderBy('id', 'desc')->take(10)->get(),
                'adminNotificationCount' => AdminNotification::where('is_read', Status::NO)->count(),
            ]);
        });


        $mailConfig = gs('email_config');
        if ($mailConfig == 1) {
            Config::set('mail.driver', 'smtp');
            Config::set('mail.host', $mailConfig->host);
            Config::set('mail.port', $mailConfig->port);
            Config::set('mail.username', $mailConfig->username);
            Config::set('mail.password', $mailConfig->password);
            Config::set('mail.encryption', $mailConfig->enc);
            Config::set('mail.from.address', gs('email_from'));
            Config::set('mail.from.name', gs('site_name'));
        } else {
            Config::set('mail.driver', 'log');
        }


        Paginator::useBootstrapFour();
    }
}
