<?php

use CodeHqDk\MyDashboard\UrlMonitorWidget\Form\UrlMonitorWidgetFormView;
use CodeHqDk\MyDashboard\UrlMonitorWidget\UrlMonitorWidgetType;

/**
 * @var UrlMonitorWidgetFormView $view
 */

?>
<!DOCTYPE html>
<html lang="da">
<head>
    <?= $view->getHelper()->getSetupPageHead() ?>
</head>
<body>
<?= $view->getHelper()->getDesignHeader() ?>
<main class="container p-2">
    <div class="is-flex is-align-items-center my-3">
        <img class="image is-64x64 mr-2" src="<?= $view->getHelper()->getWidgetTypeIconUrl(new UrlMonitorWidgetType()) ?>" alt="">
        <h4 class="title is-4">Indstilling af URL monitor widget</h4>
    </div>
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
                <div class="website-row columns mb-2">
                    <div class="column is-two-fifth">
                        <div class="field">
                            <label class="label" for="website-<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>-name">Navn</label>
                            <div class="control">
                                <input class="input" type="text" id="website-<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>-name" name="websites[<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>][name]" value="<?= htmlspecialchars($website['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <div class="field">
                            <label class="label" for="website-<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>-url">URL</label>
                            <div class="control">
                                <input class="input" type="url" id="website-<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>-url" name="websites[<?= htmlspecialchars((string)$index, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>][url]" value="<?= htmlspecialchars($website['url'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="column is-narrow">
                        <div class="field">
                            <label class="label">Slet</label>
                            <div class="control">
                                <button type="button" class="button is-danger delete-website" aria-label="Slet website">Slet</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="block">
            <button type="button" id="add-website" class="button is-primary">Tilføj website</button>
        </div>
        <?= $view->getHelper()->insertCommonSettingsFormElements() ?>
        <button type="submit" class="button is-primary is-fullwidth mt-2" name="save_widget_settings">Gem widget indstillinger</button>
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
        row.className = 'website-row columns mb-2';
        row.innerHTML = `
                    <div class="column is-two-fifth">
                        <div class="field">
                            <label class="label" for="website-${nextWebsiteIndex}-name">Navn</label>
                            <div class="control">
                                <input class="input" type="text" id="website-${nextWebsiteIndex}-name" name="websites[${nextWebsiteIndex}][name]">
                            </div>
                        </div>
                    </div>
                    <div class="column is-half">
                        <div class="field">
                            <label class="label" for="website-${nextWebsiteIndex}-url">URL</label>
                            <div class="control">
                                <input class="input" type="url" id="website-${nextWebsiteIndex}-url" name="websites[${nextWebsiteIndex}][url]">
                            </div>
                        </div>
                    </div>
                    <div class="column is-narrow">
                        <div class="field">
                            <label class="label">Slet</label>
                            <div class="control">
                                <button type="button" class="button is-danger delete-website" aria-label="Slet website">Slet</button>
                            </div>
                        </div>
                    </div>
                `;
        websitesList.appendChild(row);
        nextWebsiteIndex += 1;
    });
</script>
</body>
</html>

