<?php

namespace CodeHqDk\MyDashboard\UrlMonitorWidget;

use CodeHqDk\MyDashboard\Interfaces\WidgetTypeSettings;

class UrlMonitorSettings implements WidgetTypeSettings
{
    /**
     * @var array<int, array{name?: string, url?: string}>
     */
    private array $websites = [];

    public function jsonSerialize(): array
    {
        return [
            'websites' => $this->websites,
        ];
    }

    public static function fromArray(array $data): self
    {
        $widgetSettings = new self();
        $widgetSettings->websites = is_array($data['websites'] ?? null) ? $data['websites'] : [];

        return $widgetSettings;
    }

    /**
     * @return array<int, array{name?: string, url?: string}>
     */
    public function getWebsites(): array
    {
        return $this->websites;
    }

    public function getSetupHelperText(): string
    {
        return 'URL monitor';
    }
}
