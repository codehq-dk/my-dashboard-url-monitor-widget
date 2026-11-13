<?php

use CodeHqDk\MyDashboard\UrlMonitorWidget\Form\UrlMonitorWidgetFormView;

/**
 * @var UrlMonitorWidgetFormView $view
 */

?>
<!DOCTYPE html>
<html lang="da" class="pico">
    <head>
        <?= $view->getHelper()->getSetupPageHead() ?>
        <style>
            .pico [type="button"].delete-website {
                background-color: #c62828;
                border-color: #c62828;
                color: #fff;
                padding: 0.4rem 0.7rem;
            }
        </style>
    </head>
    <body>
        <?= $view->getHelper()->getDesignHeader() ?>
        <main class="container">
            <h1>Indstilling af URL monitor widget</h1>
            <hr>
            <form action="/save-widget-settings" method="post">
                <?= $view->getHelper()->insertCommonHiddenFormElements() ?>
                <?= $view->getHelper()->insertPredefinedSettingsDropdown(); ?>
                <?php
                $websites = $view->getHelper()->getTypeSpecificSettings()?->getWebsites() ?? [];
                $nextWebsiteIndex = 0;
                foreach (array_keys($websites) as $index) {
                    if (is_int($index)) {
                        $nextWebsiteIndex = max($nextWebsiteIndex, $index + 1);
                    }
                }
                ?>
                <div id="websites-list">
                    <?php foreach ($websites as $index => $website) { ?>
                        <div class="website-row">
                            <span style="width:35%;display:inline-block">
                                <label for="website-<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>-name">Navn</label>
                                <input type="text" id="website-<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>-name" name="websites[<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>][name]" value="<?= htmlspecialchars($website['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            </span>
                            <span style="width:55%;display:inline-block">
                                <label for="website-<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>-url">URL</label>
                                <input type="url" id="website-<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>-url" name="websites[<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>][url]" value="<?= htmlspecialchars($website['url'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            </span>
                            <span style="display:inline-block">
                                <button type="button" class="delete-website" aria-label="Slet website">Slet</button>
                            </span>
                        </div>
                    <?php } ?>
                </div>
                <button type="button" id="add-website">Tilføj website</button>
                <?= $view->getHelper()->insertCommonSettingsFormElements() ?>
                <p>
                    <input type="submit" name="save_widget_settings" value="Gem widget indstillinger">
                </p>
            </form>
        </main>
        <script>
            const websitesList = document.getElementById('websites-list');
            const addWebsiteButton = document.getElementById('add-website');
            let nextWebsiteIndex = <?= $nextWebsiteIndex ?>;

            websitesList.addEventListener('click', (event) => {
                if (event.target.closest('.delete-website')) {
                    if (confirm('Er du sikker på, at du vil slette denne website?')) {
                        event.target.closest('.website-row').remove();
                    }
                }
            });

            addWebsiteButton.addEventListener('click', () => {
                const row = document.createElement('div');
                row.className = 'website-row';
                row.innerHTML = `
                    <span style="width:35%;display:inline-block">
                        <label for="website-${nextWebsiteIndex}-name">Navn</label>
                        <input type="text" id="website-${nextWebsiteIndex}-name" name="websites[${nextWebsiteIndex}][name]">
                    </span>
                    <span style="width:55%;display:inline-block">
                        <label for="website-${nextWebsiteIndex}-url">URL</label>
                        <input type="url" id="website-${nextWebsiteIndex}-url" name="websites[${nextWebsiteIndex}][url]">
                    </span>
                    <span style="display:inline-block">
                        <button type="button" class="delete-website" aria-label="Slet website">Slet</button>
                    </span>
                `;
                websitesList.appendChild(row);
                nextWebsiteIndex += 1;
            });
        </script>
    </body>
</html>

