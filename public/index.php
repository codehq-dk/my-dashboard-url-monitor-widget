<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use CodeHqDk\MyDashboard\UrlMonitorWidget\UrlMonitorWidgetProvider;
use CodeHqDk\MyDashboard\WidgetTester\ProjectPaths;
use CodeHqDk\MyDashboard\WidgetTester\WidgetTester;

$project_path = new ProjectPaths(dirname(__DIR__));
$widget_tester = new WidgetTester(UrlMonitorWidgetProvider::class, $project_path);
$widget_tester->start();
