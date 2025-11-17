<?php
$code = $_GET['code'] ?? '';
$survey = getSurveyByPublicCode($code);

if (!$survey) {
    echo showError('Ungültiger oder abgelaufener Code.');
    echo '<div class="has-text-centered mt-4"><a href="?" class="button is-primary">Zurück zur Startseite</a></div>';
    return;
}

$questions = getQuestions($survey['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['responses'])) {
    try {
        $hasAtLeastOneResponse = false;
        foreach ($_POST['responses'] as $questionId => $response) {
            $question = array_filter($questions, fn($q) => $q['id'] == $questionId);
            $question = reset($question);

            if ($question) {
                if ($question['question_type'] === 'rating' && !empty($response)) {
                    saveResponse($survey['id'], $questionId, 'rating', intval($response));
                    $hasAtLeastOneResponse = true;
                } elseif ($question['question_type'] === 'text' && !empty($response)) {
                    saveResponse($survey['id'], $questionId, 'text', $response);
                    $hasAtLeastOneResponse = true;
                }
            }
        }

        if (!$hasAtLeastOneResponse) {
            $error = "Bitte beantworte mindestens eine Frage, bevor du absendest.";
        } else {
            $submitted = true;
        }
    } catch (Exception $e) {
        $error = "Fehler beim Speichern: " . $e->getMessage();
    }
}
?>

<div class="columns is-centered">
    <div class="column is-8">
        <?php if (isset($submitted)): ?>
            <div class="box has-background-success-light">
                <h2 class="title is-4 has-text-success">
                    <span class="icon">
                        <i class="fas fa-check-circle"></i>
                    </span>
                    Vielen Dank für dein Feedback!
                </h2>
                <p class="mb-4">Deine Antworten wurden erfolgreich gespeichert.</p>
                <div class="buttons">
                    <a href="?code=<?= escape($code) ?>" class="button is-info">
                        <span class="icon">
                            <i class="fas fa-redo"></i>
                        </span>
                        <span>Weiteres Feedback geben</span>
                    </a>
                    <a href="?" class="button is-light">
                        <span class="icon">
                            <i class="fas fa-home"></i>
                        </span>
                        <span>Zur Startseite</span>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <?php if (isset($error)): ?>
                <?= showError($error) ?>
            <?php endif; ?>

            <div class="box">
                <h2 class="title is-4"><?= escape($survey['title']) ?></h2>
                <p class="subtitle is-6 has-text-grey">
                    <span class="icon">
                        <i class="fas fa-clock"></i>
                    </span>
                    Noch <?= getTimeRemaining($survey['expires_at']) ?> gültig
                </p>

                <form method="POST">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="box <?= $index % 2 === 0 ? 'has-background-light' : '' ?>">
                            <div class="field">
                                <label class="label">
                                    <?php if ($question['question_type'] === 'rating'): ?>
                                        <span class="icon has-text-warning">
                                            <i class="fas fa-star"></i>
                                        </span>
                                    <?php else: ?>
                                        <span class="icon has-text-info">
                                            <i class="fas fa-comment"></i>
                                        </span>
                                    <?php endif; ?>
                                    <?= escape($question['question_text']) ?>
                                </label>
                                <div class="control">
                                    <?php if ($question['question_type'] === 'rating'): ?>
                                        <div class="star-rating" data-question="<?= $question['id'] ?>">
                                            <input type="hidden" name="responses[<?= $question['id'] ?>]" value="" required>
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <span class="star" data-value="<?= $i ?>">★</span>
                                            <?php endfor; ?>
                                        </div>
                                        <p class="help">Klicke auf die Sterne zum Bewerten (1-5)</p>
                                    <?php else: ?>
                                        <textarea class="textarea"
                                                  name="responses[<?= $question['id'] ?>]"
                                                  rows="4"
                                                  placeholder="Deine Antwort..."></textarea>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="field is-grouped mt-5">
                        <div class="control">
                            <button type="submit" class="button is-primary is-medium">
                                <span class="icon">
                                    <i class="fas fa-paper-plane"></i>
                                </span>
                                <span>Feedback absenden</span>
                            </button>
                        </div>
                        <div class="control">
                            <a href="?" class="button is-light is-medium">Abbrechen</a>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.querySelectorAll('.star-rating').forEach(rating => {
    const stars = rating.querySelectorAll('.star');
    const input = rating.querySelector('input[type="hidden"]');

    stars.forEach(star => {
        star.addEventListener('click', function() {
            const value = this.dataset.value;
            input.value = value;

            // Update visual state
            stars.forEach(s => {
                if (parseInt(s.dataset.value) <= parseInt(value)) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });
        });

        star.addEventListener('mouseenter', function() {
            const value = this.dataset.value;
            stars.forEach(s => {
                if (parseInt(s.dataset.value) <= parseInt(value)) {
                    s.style.color = '#FFD700';
                }
            });
        });
    });

    rating.addEventListener('mouseleave', function() {
        const currentValue = input.value;
        stars.forEach(s => {
            if (!currentValue || parseInt(s.dataset.value) > parseInt(currentValue)) {
                s.style.color = '';
            }
        });
    });
});
</script>
