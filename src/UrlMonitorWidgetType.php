<?php

namespace CodeHqDk\MyDashboard\UrlMonitorWidget;

use CodeHqDk\MyDashboard\Interfaces\WidgetType;

class UrlMonitorWidgetType implements WidgetType
{
    public static function getTypeId(): string
    {
        return 'url-monitor';
    }

    public function getName(): string
    {
        return 'URL monitor';
    }

    public function getDescription(): string
    {
        return 'Hold styr på flere websites og deres status';
    }

    public function getIcon(): string
    {
        return 'url-monitor-widget.svg';
    }

    public function requireAuth(): bool
    {
        return false;
    }

    public function getPromotionHtml(): string
    {
        return 'Widget til at give et overblik over om dine web-sites er oppe at køre';
    }
}
