<?php

namespace App\View\Composers;

use App\Models\Alert;
use App\Services\WeatherService;
use Illuminate\View\View;

class NotificationComposer
{
    public function __construct(private WeatherService $weatherService) {}

    public function compose(View $view): void
    {
        $notifications = collect();

        foreach ($this->weatherService->getIrrigationSuggestions() as $message) {
            $notifications->push([
                'type' => 'weather',
                'message' => $message,
                'icon' => 'fa-cloud-rain',
                'tone' => 'info',
            ]);
        }

        foreach (Alert::latest('id')->take(5)->get() as $alert) {
            $notifications->push([
                'type' => 'alert',
                'message' => $alert->message,
                'icon' => 'fa-triangle-exclamation',
                'tone' => 'warning',
            ]);
        }

        if ($notifications->isEmpty()) {
            $notifications->push([
                'type' => 'system',
                'message' => 'All systems normal. No active alerts right now.',
                'icon' => 'fa-circle-check',
                'tone' => 'success',
            ]);
        }

        $view->with([
            'navbarNotifications' => $notifications,
            'navbarNotificationCount' => $notifications->count(),
        ]);
    }
}
