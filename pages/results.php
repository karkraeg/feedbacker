<?php
$code = trim($_GET['secret'] ?? '');
$survey = getSurveyByPrivateCode($code);

if (!$survey) {
    echo showError('Ungültiger oder abgelaufener Code.');
    echo '<div class="btn-group"><a href="?" class="btn btn--primary">Zur Startseite</a></div>';
    return;
}

$questions = getQuestions($survey['id']);
$responses = getResponses($survey['id']);
$groupedResponses = groupResponsesBySubmission($responses);
$responseCount = count($groupedResponses);

$publicUrl = getBaseUrl() . '?code=' . $survey['public_code'];
$remaining = getTimeRemaining($survey['expires_at']);
$isExpired = $remaining === 'Abgelaufen';
?>

<header class="results-header">
    <div class="results-header__top">
        <div>
            <p class="eyebrow">Auswertung</p>
            <h1 class="page-title"><?= escape($survey['title']) ?></h1>
        </div>
        <span class="badge<?= $isExpired ? '' : ' badge--active' ?>">
            <?= svgIcon('clock', 13) ?>
            <span><?= $isExpired ? 'Abgelaufen' : 'Noch ' . escape($remaining) ?></span>
        </span>
    </div>

    <div class="results-meta tabular">
        <span class="results-meta__item">
            <span class="results-meta__label">Antworten</span>
            <span class="results-meta__value"><?= $responseCount ?></span>
        </span>
        <span class="results-meta__item">
            <span class="results-meta__label">Erstellt</span>
            <span class="results-meta__value"><?= escape(formatDate($survey['created_at'])) ?></span>
        </span>
        <span class="results-meta__item">
            <span class="results-meta__label">Gültig bis</span>
            <span class="results-meta__value"><?= escape(formatDate($survey['expires_at'])) ?></span>
        </span>
    </div>

    <div class="results-toolbar">
        <div class="results-toolbar__code">
            <span class="results-meta__label">Öffentlicher Code:</span>
            <strong class="mono"><?= escape($survey['public_code']) ?></strong>
            <button type="button" class="btn btn--ghost btn--sm" data-copy-value="<?= escape($publicUrl) ?>">
                <?= svgIcon('copy', 14) ?>
                <span data-copy-label>Link kopieren</span>
            </button>
        </div>
        <div class="results-toolbar__actions">
            <button type="button" class="btn btn--secondary btn--sm" data-qr-open>
                <?= svgIcon('qr', 15) ?>
                <span>QR-Code</span>
            </button>
            <a href="?code=<?= escape($survey['public_code']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--secondary btn--sm">
                <?= svgIcon('external', 15) ?>
                <span>Formular</span>
            </a>
            <a href="?export=csv&secret=<?= escape($code) ?>" class="btn btn--primary btn--sm">
                <?= svgIcon('download', 15) ?>
                <span>CSV Export</span>
            </a>
        </div>
    </div>
</header>

<?php if (empty($responses)): ?>
    <section class="empty-state">
        <h2 class="empty-state__title">Noch keine Antworten eingegangen</h2>
        <p class="empty-state__text">
            Teile den öffentlichen Link oder zeige den QR-Code, damit Teilnehmende Feedback abgeben können.
        </p>
        <div class="btn-group" style="justify-content: center;">
            <button type="button" class="btn btn--primary" data-qr-open>
                <?= svgIcon('qr', 16) ?>
                <span>QR-Code präsentieren</span>
            </button>
            <button type="button" class="btn btn--secondary" data-copy-value="<?= escape($publicUrl) ?>">
                <?= svgIcon('copy', 16) ?>
                <span data-copy-label>Öffentlichen Link kopieren</span>
            </button>
            <a href="?secret=<?= escape($code) ?>" class="btn btn--ghost">
                <?= svgIcon('refresh', 16) ?>
                <span>Aktualisieren</span>
            </a>
        </div>
    </section>
<?php else: ?>
    <section class="results-section" aria-labelledby="summary-heading">
        <h2 id="summary-heading" class="section-title">Zusammenfassung</h2>

        <?php foreach ($questions as $question): ?>
            <div class="summary-question">
                <h3 class="summary-question__title"><?= escape($question['question_text']) ?></h3>

                <?php if ($question['question_type'] === 'rating'): ?>
                    <?php
                    $avg = getAverageRating($survey['id'], $question['id']);
                    $questionResponses = array_filter(
                        $responses,
                        fn($r) => $r['question_id'] == $question['id'] && $r['response_rating'] !== null
                    );
                    $ratingTotal = count($questionResponses);
                    $distribution = array_fill(1, 5, 0);
                    foreach ($questionResponses as $r) {
                        $val = (int)$r['response_rating'];
                        if ($val >= 1 && $val <= 5) {
                            $distribution[$val]++;
                        }
                    }
                    $maxCount = max($distribution);
                    ?>
                    <?php if ($ratingTotal === 0): ?>
                        <p class="field-hint">Noch keine Bewertungen für diese Frage.</p>
                    <?php else: ?>
                        <div class="rating-summary-grid">
                            <div class="rating-score">
                                <div class="rating-score__value">
                                    <?= number_format($avg, 2, ',', '.') ?>
                                    <span class="rating-score__max">/ 5</span>
                                </div>
                                <?= renderStarDisplay($avg) ?>
                                <span class="rating-score__count tabular">
                                    <?= $ratingTotal ?> <?= $ratingTotal === 1 ? 'Bewertung' : 'Bewertungen' ?>
                                </span>
                            </div>

                            <div class="dist-list" aria-label="Verteilung der Sterne-Bewertungen">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <?php $pct = $maxCount > 0 ? round(($distribution[$i] / $maxCount) * 100, 1) : 0; ?>
                                    <div class="dist-row">
                                        <span class="dist-row__label"><?= $i ?> ★</span>
                                        <div class="dist-row__track" aria-hidden="true">
                                            <div class="dist-row__fill" style="width: <?= $pct ?>%;"></div>
                                        </div>
                                        <span class="dist-row__count"><?= $distribution[$i] ?></span>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <?php
                    $textCount = count(array_filter(
                        $responses,
                        fn($r) => $r['question_id'] == $question['id'] && trim((string)$r['response_text']) !== ''
                    ));
                    ?>
                    <p class="field-hint tabular">
                        <?= $textCount ?> <?= $textCount === 1 ? 'Textantwort' : 'Textantworten' ?>
                    </p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>

    <?php
    $submissionsWithText = [];
    foreach ($groupedResponses as $index => $group) {
        $textResponses = array_filter(
            $group,
            fn($r) => $r['question_type'] === 'text' && trim((string)$r['response_text']) !== ''
        );
        if (!empty($textResponses)) {
            $submissionsWithText[] = [
                'number' => $index + 1,
                'submitted_at' => $group[0]['submitted_at'],
                'items' => $textResponses
            ];
        }
    }
    ?>

    <?php if (!empty($submissionsWithText)): ?>
        <section class="results-section" aria-labelledby="responses-heading">
            <h2 id="responses-heading" class="section-title">Textantworten</h2>
            <div class="responses-feed">
                <?php foreach ($submissionsWithText as $entry): ?>
                    <article class="response-entry">
                        <div class="response-entry__meta tabular">
                            <span>Antwort #<?= $entry['number'] ?></span>
                            <time><?= escape(formatDate($entry['submitted_at'])) ?></time>
                        </div>
                        <div class="response-entry__items">
                            <?php foreach ($entry['items'] as $response): ?>
                                <div>
                                    <p class="response-entry__question"><?= escape($response['question_text']) ?></p>
                                    <p class="response-entry__answer"><?= escape($response['response_text']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <div class="form-actions">
        <a href="?secret=<?= escape($code) ?>" class="btn btn--secondary">
            <?= svgIcon('refresh', 16) ?>
            <span>Aktualisieren</span>
        </a>
        <a href="?" class="btn btn--ghost">Zur Startseite</a>
    </div>
<?php endif; ?>

<dialog id="qr-dialog" class="qr-dialog" aria-labelledby="qr-dialog-title">
    <div class="qr-dialog__inner">
        <div class="qr-dialog__header">
            <h2 id="qr-dialog-title" class="section-title" style="margin: 0;"><?= escape($survey['title']) ?></h2>
            <button type="button" class="btn btn--ghost btn--icon" data-qr-close aria-label="Ansicht schließen">
                <?= svgIcon('close', 18) ?>
            </button>
        </div>
        <div class="qr-dialog__plate">
            <img src="<?= escape(generateQRCode($publicUrl, 400)) ?>"
                 alt="QR-Code für <?= escape($survey['title']) ?>"
                 width="320"
                 height="320">
        </div>
        <div class="qr-dialog__code"><?= escape($survey['public_code']) ?></div>
        <p class="qr-dialog__url mono"><?= escape($publicUrl) ?></p>
        <div class="btn-group">
            <a href="?qr_download=1&code=<?= escape($survey['public_code']) ?>" class="btn btn--secondary btn--sm">
                <?= svgIcon('download', 15) ?>
                <span>PNG laden</span>
            </a>
            <button type="button" class="btn btn--ghost btn--sm" data-qr-close>Schließen</button>
        </div>
    </div>
</dialog>
