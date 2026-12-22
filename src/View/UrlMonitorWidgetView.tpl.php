<?php

declare(strict_types=1);

use CodeHqDk\MyDashboard\UrlMonitorWidget\UrlMonitorWidgetType;
use CodeHqDk\MyDashboard\UrlMonitorWidget\View\UrlMonitorWidgetView;

/** @var UrlMonitorWidgetView $view */
?>
<div class="widget-type-url-monitor fade-container">
    <div class="widget-header">
        <img class="widget-header__logo" src="/assets/widgets/<?= UrlMonitorWidgetType::getTypeId() ?>/icon/url-monitor-widget.svg" alt="logo">
        <span class="widget-header__title">Status kl. <?= date('H:i:s');?></span>
        <div class="widget-header__description"></div>
    </div>
    <div class="widget-body">
        <?php foreach ($view->listWebsitesStatus() as $website) { ?>
            <?php
            $isOnline = $website['is_online'];
            $state = $isOnline === true ? 'online' : ($isOnline === false ? 'offline' : 'unknown');
            ?>
            <div class="widget-body__url-monitor-entry" data-url="<?= htmlspecialchars($website['url'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                <div class="widget-body__url-monitor-entry__title">
                    <a href="<?= htmlspecialchars($website['url'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" target="_blank" rel="noreferrer">
                        <?= htmlspecialchars($website['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </a>
                </div>
                <div class="widget-body__url-monitor-entry__status" data-state="<?= $state ?>">
                    <span class="status-indicator <?= $state ?>" aria-hidden="true"></span>
                    <span class="status-text"><?= htmlspecialchars((string) $website['status'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
