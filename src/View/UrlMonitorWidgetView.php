<?php

namespace CodeHqDk\MyDashboard\UrlMonitorWidget\View;

use CodeHqDk\MyDashboard\Interfaces\WidgetTypeBaseView;
use CodeHqDk\MyDashboard\Interfaces\WidgetTypeView;
use CodeHqDk\MyDashboard\UrlMonitorWidget\UrlMonitorService;
use CodeHqDk\MyDashboard\UrlMonitorWidget\UrlMonitorSettings;

class UrlMonitorWidgetView extends WidgetTypeBaseView implements WidgetTypeView
{
    public function __construct(
        private readonly UrlMonitorService $url_monitor_service
    ) {
    }


    public function getSettings(): ?UrlMonitorSettings
    {
        return $this->getHelper()->getSettings(UrlMonitorSettings::class);
    }

    /**
     * @return array<int, array{name: string, url: string, is_online: bool|null, status: string, status_code: int|null, latency_ms: int|null}>
     */
    public function listWebsitesStatus(): array
    {
        $settings = $this->getSettings();

        if ($settings === null) {
            return [];
        }

        return $this->url_monitor_service->listWebsitesStatus($settings->getWebsites());
    }
}

