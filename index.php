<?php
require_once __DIR__ . '/config/app.php';

$databaseConfigMissing = !is_file(__DIR__ . '/config/db.php');

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <h1><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Welcome to the project starter.</p>

    <?php if ($databaseConfigMissing): ?>
        <section class="setup-notice" aria-labelledby="setup-notice-title">
            <h2 id="setup-notice-title">Local setup needed</h2>
            <p>
                Create <code>config/db.php</code> by copying
                <code>config/db.example.php</code>, then add your local MySQL credentials.
            </p>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
