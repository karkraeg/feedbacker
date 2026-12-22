<?php
$code = trim($_GET['code'] ?? '');
$survey = getSurveyByPublicCode($code);

if (!$survey) {
    echo showError('Ungültiger oder abgelaufener Code.');
    echo '<div class="btn-group"><a href="?" class="btn btn--primary">Zur Startseite</a></div>';
    return;
}

$questions = getQuestions($survey['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['responses'])) {
    try {
        $hasAtLeastOneResponse = false;
        foreach ($_POST['responses'] as $questionId => $response) {
            $matching = array_filter($questions, fn($q) => $q['id'] == $questionId);
            $question = reset($matching);

            if ($question) {
                if ($question['question_type'] === 'rating' && !empty($response)) {
                    $ratingVal = max(1, min(5, intval($response)));
                    saveResponse($survey['id'], $questionId, 'rating', $ratingVal);
                    $hasAtLeastOneResponse = true;
                } elseif ($question['question_type'] === 'text' && trim((string)$response) !== '') {
                    saveResponse($survey['id'], $questionId, 'text', trim((string)$response));
                    $hasAtLeastOneResponse = true;
                }
            }
        }

        if (!$hasAtLeastOneResponse) {
            $error = 'Bitte beantworte mindestens eine Frage, bevor du absendest.';
        } else {
            $submitted = true;
        }
    } catch (Exception $e) {
        $error = 'Fehler beim Speichern: ' . $e->getMessage();
    }
}
?>

<?php if (isset($submitted)): ?>
    <section class="thank-you" aria-labelledby="thank-you-heading">
        <span class="thank-you__icon" aria-hidden="true"><?= svgIcon('check', 22) ?></span>
        <h1 id="thank-you-heading" class="thank-you__title">Vielen Dank für dein Feedback</h1>
        <p class="thank-you__text">Deine Antworten wurden anonym gespeichert.</p>
        <div class="btn-group">
            <a href="?code=<?= escape($code) ?>" class="btn btn--secondary">Weiteres Feedback geben</a>
            <a href="?" class="btn btn--ghost">Zur Startseite</a>
        </div>
    </section>
<?php else: ?>
    <header class="page-header">
        <h1 class="page-title"><?= escape($survey['title']) ?></h1>
        <p class="survey-meta">
            <?= svgIcon('clock', 15) ?>
            <span>Noch <?= escape(getTimeRemaining($survey['expires_at'])) ?> gültig · Anonyme Abgabe</span>
        </p>
    </header>

    <?php if (isset($error)): ?>
        <?= showError($error) ?>
    <?php endif; ?>

    <form method="POST" class="feedback-form">
        <?php foreach ($questions as $index => $question): ?>
            <?php $qId = (int)$question['id']; ?>
            <div class="feedback-question">
                <span class="feedback-question__num">Frage <?= $index + 1 ?> von <?= count($questions) ?></span>

                <?php if ($question['question_type'] === 'rating'): ?>
                    <?php $selectedVal = isset($_POST['responses'][$qId]) ? intval($_POST['responses'][$qId]) : 0; ?>
                    <fieldset class="rating-fieldset" data-star-rating>
                        <legend class="feedback-question__label"><?= escape($question['question_text']) ?></legend>
                        <div class="rating-row">
                            <div class="star-group">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php $inputId = 'q-' . $qId . '-star-' . $i; ?>
                                    <input type="radio"
                                           id="<?= $inputId ?>"
                                           name="responses[<?= $qId ?>]"
                                           value="<?= $i ?>"
                                           <?= $selectedVal === $i ? 'checked' : '' ?>>
                                    <label for="<?= $inputId ?>" aria-label="<?= $i ?> von 5 Sternen">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                        </svg>
                                    </label>
                                <?php endfor; ?>
                            </div>
                            <span class="rating-status" data-rating-status aria-live="polite">
                                <?= $selectedVal > 0 ? $selectedVal . ' von 5 Sternen gewählt' : 'Tippe oder wähle 1 bis 5 Sterne' ?>
                            </span>
                        </div>
                    </fieldset>
                <?php else: ?>
                    <?php $textVal = $_POST['responses'][$qId] ?? ''; ?>
                    <div class="field">
                        <label class="feedback-question__label" for="q-text-<?= $qId ?>">
                            <?= escape($question['question_text']) ?>
                        </label>
                        <textarea id="q-text-<?= $qId ?>"
                                  class="textarea"
                                  name="responses[<?= $qId ?>]"
                                  rows="4"
                                  placeholder="Deine Antwort..."><?= escape($textVal) ?></textarea>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary btn--lg">
                <?= svgIcon('check', 18) ?>
                <span>Feedback absenden</span>
            </button>
            <a href="?" class="btn btn--ghost">Abbrechen</a>
        </div>
    </form>
<?php endif; ?>
