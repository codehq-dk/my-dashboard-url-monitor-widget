# my-dashboard-url-monitor-widget
Url monitor widget to be used in the CodeHq-dk Mydashboard project

![Screenshot](screenshot.png)

# Purpose
Use this widget to get an overview of you web-sites status

# Installation
```bash
composer require-dev codehq-dk/my-dashboard-url-monitor-widget 
```

# Setup

```php
<?php

class WidgetsProvider implements Provider
{
    ...
    
    public function register(ContainerInterface $container): void
    {
        ...
        
        // Register types - external Widget types from composer packages
        $this->registerWidgetFromComposerPackage($container, new UrlMonitorWidgetProvider());    
    } 
    
}

```