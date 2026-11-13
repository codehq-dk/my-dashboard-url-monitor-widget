<?php

namespace CodeHqDk\MyDashboard\UrlMonitorWidget;

use CodeHqDk\MyDashboard\Interfaces\WidgetProvider;
use CodeHqDk\MyDashboard\UrlMonitorWidget\Form\UrlMonitorWidgetFormView;
use CodeHqDk\MyDashboard\UrlMonitorWidget\View\UrlMonitorWidgetView;

class UrlMonitorWidgetProvider implements WidgetProvider
{
    public function returnWidgetType(): string
    {
        return UrlMonitorWidgetType::class;
    }

    public function returnWidgetView(): string
    {
        return UrlMonitorWidgetView::class;
    }

    public function returnWidgetSettings(): string
    {
        return UrlMonitorSettings::class;
    }

    public function returnWidgetFormView(): string
    {
        return UrlMonitorWidgetFormView::class;
    }

    public function returnComposerPackageVendorName(): string
    {
        return 'codehq-dk';
    }

    public function returnComposerPackageName(): string
    {
        return 'my-dashboard-url-monitor-widget';
    }
}