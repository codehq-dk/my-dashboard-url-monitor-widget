<?php

namespace CodeHqDk\MyDashboard\UrlMonitorWidget\Form;

use CodeHqDk\MyDashboard\Interfaces\WidgetTypeFormHelperInterface;
use CodeHqDk\MyDashboard\Interfaces\WidgetTypeFormView;
use CodeHqDk\MyDashboard\Interfaces\WidgetTypeSettings;
use CodeHqDk\MyDashboard\UrlMonitorWidget\UrlMonitorSettings;

class UrlMonitorWidgetFormView implements WidgetTypeFormView
{
    public function __construct(private WidgetTypeFormHelperInterface $helper)
    {
    }

    public function getHelper(): WidgetTypeFormHelperInterface
    {
       return $this->helper;
    }

    public function getUrlMonitorSettings(): UrlMonitorSettings|WidgetTypeSettings|null
    {
        return $this->helper->getTypeSpecificSettings();
    }
}

