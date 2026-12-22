<?php
$postedQuestions = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $title = trim($_POST['title']);
    $questions = [];

    if (isset($_POST['questions']) && is_array($_POST['questions'])) {
        foreach ($_POST['questions'] as $q) {
            $text = trim($q['text'] ?? '');
            $type = ($q['type'] ?? 'text') === 'rating' ? 'rating' : 'text';
            $postedQuestions[] = ['text' => $text, 'type' => $type];
            if ($text !== '') {
                $questions[] = [
                    'text' => $text,
                    'type' => $type
                ];
            }
        }
    }

    if (empty($title)) {
        $error = 'Bitte gib einen Titel ein.';
    } elseif (empty($questions)) {
        $error = 'Bitte füge mindestens eine Frage hinzu.';
    } else {
        try {
            $result = createSurvey($title, $questions);
            $success = true;
        } catch (Exception $e) {
            $error = 'Fehler beim Erstellen: ' . $e->getMessage();
        }
    }
}
?>

<?php if (isset($success)): ?>
    <?php
    $baseUrl = getBaseUrl();
    $publicUrl = $baseUrl . '?code=' . $result['public_code'];
    $privateUrl = $baseUrl . '?secret=' . $result['private_code'];
    ?>
    <div class="share-header">
        <span class="share-header__badge" aria-hidden="true"><?= svgIcon('check', 20) ?></span>
        <div>
            <h1 class="page-title">Formular bereit zum Teilen</h1>
            <p class="page-lead">
                „<?= escape($title) ?>“ ist aktiv und <?= CODE_VALIDITY_DAYS ?> Tage über den öffentlichen Code erreichbar.
            </p>
        </div>
    </div>

    <div class="share-grid">
        <section class="share-section" aria-labelledby="share-public-heading">
            <h2 id="share-public-heading" class="share-section__title">
                <?= svgIcon('users', 18) ?>
                <span>Öffentlich teilen</span>
            </h2>
            <p class="field-hint">Diesen Link, Code oder QR-Code an deine Teilnehmenden weitergeben:</p>

            <div class="field">
                <label for="publicUrl" class="field-label">Direktlink</label>
                <div class="input-row">
                    <input id="publicUrl" class="input input--url" type="text" value="<?= escape($publicUrl) ?>" readonly>
                    <button type="button" class="btn btn--secondary btn--copy-icon" data-copy-target="publicUrl" aria-label="Direktlink kopieren" title="Direktlink kopieren">
                        <span class="icon-copy"><?= svgIcon('copy', 17) ?></span>
                        <span class="icon-check"><?= svgIcon('check', 17) ?></span>
                    </button>
                </div>
            </div>

            <div class="field">
                <span class="field-label">Kurzcode</span>
                <div class="code-chip-row">
                    <span class="code-chip-value" id="publicCodeValue"><?= escape($result['public_code']) ?></span>
                    <button type="button" class="btn btn--ghost btn--copy-icon" data-copy-value="<?= escape($result['public_code']) ?>" aria-label="Kurzcode kopieren" title="Kurzcode kopieren">
                        <span class="icon-copy"><?= svgIcon('copy', 17) ?></span>
                        <span class="icon-check"><?= svgIcon('check', 17) ?></span>
                    </button>
                </div>
            </div>

            <div class="qr-block">
                <div class="qr-plate">
                    <img src="<?= escape(generateQRCode($publicUrl, 240)) ?>"
                         alt="QR-Code für öffentlichen Zugang"
                         width="148"
                         height="148">
                </div>
                <div class="qr-actions">
                    <span class="field-label">QR-Code</span>
                    <p class="field-hint">Direkt für Folien oder Ausdrucke speichern.</p>
                    <a href="?qr_download=1&code=<?= escape($result['public_code']) ?>" class="btn btn--secondary btn--sm">
                        <?= svgIcon('download', 15) ?>
                        <span>PNG laden</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="share-section share-section--private" aria-labelledby="share-private-heading">
            <h2 id="share-private-heading" class="share-section__title">
                <?= svgIcon('lock', 18) ?>
                <span>Privater Ergebnis-Code</span>
            </h2>
            <p class="field-hint">
                Bewahre diesen Code sicher auf. Nur damit lassen sich die Ergebnisse einsehen und exportieren.
            </p>

            <div class="field">
                <span class="field-label">Privater Code</span>
                <div class="code-chip-row">
                    <span class="code-chip-value" id="privateCodeValue"><?= escape($result['private_code']) ?></span>
                    <button type="button" class="btn btn--ghost btn--copy-icon" data-copy-value="<?= escape($result['private_code']) ?>" aria-label="Privaten Code kopieren" title="Privaten Code kopieren">
                        <span class="icon-copy"><?= svgIcon('copy', 17) ?></span>
                        <span class="icon-check"><?= svgIcon('check', 17) ?></span>
                    </button>
                </div>
            </div>

            <div class="field">
                <label for="privateUrl" class="field-label">Direktlink zu den Ergebnissen</label>
                <div class="input-row">
                    <input id="privateUrl" class="input input--url" type="text" value="<?= escape($privateUrl) ?>" readonly>
                    <button type="button" class="btn btn--secondary btn--copy-icon" data-copy-target="privateUrl" aria-label="Ergebnis-Link kopieren" title="Ergebnis-Link kopieren">
                        <span class="icon-copy"><?= svgIcon('copy', 17) ?></span>
                        <span class="icon-check"><?= svgIcon('check', 17) ?></span>
                    </button>
                </div>
            </div>

            <div class="btn-group" style="margin-top: auto; padding-top: var(--space-2);">
                <a href="?secret=<?= escape($result['private_code']) ?>" class="btn btn--primary" style="width: 100%;">
                    <?= svgIcon('chart', 16) ?>
                    <span>Zu den Ergebnissen</span>
                </a>
                <a href="?" class="btn btn--ghost" style="width: 100%;">Zur Startseite</a>
            </div>
        </section>
    </div>
<?php else: ?>
    <header class="page-header">
        <h1 class="page-title">Neues Feedback-Formular</h1>
        <p class="page-lead">
            Lege Titel und Fragen fest. Reihenfolge lässt sich per Pfeiltasten-Buttons oder Ziehen anpassen.
        </p>
    </header>

    <?php if (isset($error)): ?>
        <?= showError($error) ?>
    <?php endif; ?>

    <form method="POST" id="createForm" class="create-form">
        <div class="field">
            <label for="survey-title" class="field-label">Wozu möchtest du Feedback?</label>
            <input id="survey-title"
                   class="input"
                   type="text"
                   name="title"
                   placeholder="z. B. Workshop Datenbank-Design"
                   required
                   value="<?= isset($_POST['title']) ? escape($_POST['title']) : '' ?>">
        </div>

        <div class="field"
             id="questions-builder"
             data-initial-questions="<?= escape(json_encode($postedQuestions, JSON_UNESCAPED_UNICODE)) ?>">
            <span class="field-label">Fragen</span>
            <div id="questions" class="questions-list"></div>

            <div class="add-question-bar">
                <button type="button" class="btn btn--secondary btn--sm" data-add-question="rating">
                    <?= svgIcon('star', 15) ?>
                    <span>Bewertungsfrage hinzufügen</span>
                </button>
                <button type="button" class="btn btn--secondary btn--sm" data-add-question="text">
                    <?= svgIcon('text', 15) ?>
                    <span>Textfrage hinzufügen</span>
                </button>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary btn--lg">
                <?= svgIcon('check', 18) ?>
                <span>Formular erstellen</span>
            </button>
            <a href="?" class="btn btn--ghost">Abbrechen</a>
        </div>
    </form>
<?php endif; ?>
