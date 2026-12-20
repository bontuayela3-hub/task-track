<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once ROOT_PATH . '/src/helpers/response.php';

$pageTitle = 'Home — ' . APP_NAME;

require ROOT_PATH . '/src/views/partials/header.php';
?>

<main class="container main-content">
    <section class="setup-card">
        <h1><?= e(APP_NAME) ?></h1>
        <p>Project environment is initialized and running.</p>
        <ul class="status-list">
            <li><strong>Environment:</strong> <?= e(APP_ENV) ?></li>
            <li><strong>PHP Version:</strong> <?= e(PHP_VERSION) ?></li>
            <li><strong>Timezone:</strong> <?= e(APP_TIMEZONE) ?></li>
            <li><strong>Frontend Script:</strong> <span id="js-status">Checking...</span></li>
        </ul>
    </section>
</main>

<?php
require ROOT_PATH . '/src/views/partials/footer.php';