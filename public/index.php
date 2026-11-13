<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use CodeHqDk\MyDashboard\UrlMonitorWidget\UrlMonitorWidgetProvider;
use CodeHqDk\MyDashboard\WidgetTester\WidgetTester;

$widget_tester = new WidgetTester(UrlMonitorWidgetProvider::class);
$widget_tester->start();
