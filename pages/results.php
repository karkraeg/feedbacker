<?php
$code = $_GET['secret'] ?? '';
$survey = getSurveyByPrivateCode($code);

if (!$survey) {
    echo showError('Ungültiger oder abgelaufener Code.');
    echo '<div class="has-text-centered mt-4"><a href="?" class="button is-primary">Zurück zur Startseite</a></div>';
    return;
}

$questions = getQuestions($survey['id']);
$responses = getResponses($survey['id']);
$groupedResponses = groupResponsesBySubmission($responses);
$responseCount = count($groupedResponses);
?>

<div class="columns is-centered">
    <div class="column is-10">
        <div class="box">
            <h2 class="title is-4"><?= escape($survey['title']) ?></h2>
            <div class="level">
                <div class="level-left">
                    <div class="level-item">
                        <div>
                            <p class="heading">Antworten</p>
                            <p class="title is-5"><?= $responseCount ?></p>
                        </div>
                    </div>
                    <div class="level-item">
                        <div>
                            <p class="heading">Erstellt am</p>
                            <p class="subtitle is-6"><?= formatDate($survey['created_at']) ?></p>
                        </div>
                    </div>
                    <div class="level-item">
                        <div>
                            <p class="heading">Gültig bis</p>
                            <p class="subtitle is-6"><?= formatDate($survey['expires_at']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="level-right">
                    <div class="level-item">
                        <span class="tag is-info is-medium">
                            Noch <?= getTimeRemaining($survey['expires_at']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="notification is-info is-light">
                <strong>Öffentlicher Code:</strong> <?= escape($survey['public_code']) ?>
                <span class="is-pulled-right">
                    <a href="?code=<?= escape($survey['public_code']) ?>" target="_blank" class="mr-3">
                        <span class="icon">
                            <i class="fas fa-external-link-alt"></i>
                        </span>
                        Zum Formular
                    </a>
                    <a href="?export=csv&secret=<?= escape($code) ?>" class="button is-small is-success">
                        <span class="icon">
                            <i class="fas fa-download"></i>
                        </span>
                        <span>CSV Export</span>
                    </a>
                </span>
            </div>
        </div>

        <?php if (empty($responses)): ?>
            <div class="notification is-warning">
                <span class="icon">
                    <i class="fas fa-info-circle"></i>
                </span>
                Es wurden noch keine Antworten abgegeben.
            </div>
        <?php else: ?>
            <!-- Summary -->
            <div class="box">
                <h3 class="title is-5">
                    <span class="icon has-text-info">
                        <i class="fas fa-chart-bar"></i>
                    </span>
                    Zusammenfassung
                </h3>

                <?php foreach ($questions as $question): ?>
                    <div class="mb-5">
                        <h4 class="subtitle is-6 mb-2">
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
                        </h4>

                        <?php if ($question['question_type'] === 'rating'): ?>
                            <?php
                            $avg = getAverageRating($survey['id'], $question['id']);
                            $questionResponses = array_filter($responses, fn($r) => $r['question_id'] == $question['id'] && $r['response_rating'] !== null);
                            ?>
                            <div class="level">
                                <div class="level-left">
                                    <div class="level-item">
                                        <div class="star-display">
                                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                                <span class="star <?= $i <= round($avg) ? 'active' : '' ?>">★</span>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <div class="level-item">
                                        <span class="tag is-warning is-medium">
                                            <strong><?= number_format($avg, 2, ',', '.') ?></strong> / 5
                                        </span>
                                    </div>
                                    <div class="level-item">
                                        <span class="has-text-grey">
                                            (<?= count($questionResponses) ?> Bewertungen)
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Rating distribution -->
                            <div class="mt-3">
                                <?php
                                $distribution = array_fill(1, 5, 0);
                                foreach ($questionResponses as $r) {
                                    $distribution[$r['response_rating']]++;
                                }
                                $maxCount = max($distribution);
                                ?>
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <div class="level is-mobile mb-2">
                                        <div class="level-left" style="width: 100%;">
                                            <div class="level-item" style="width: 50px;">
                                                <span><?= $i ?> ★</span>
                                            </div>
                                            <div class="level-item is-flex-grow-1">
                                                <progress class="progress is-warning"
                                                          value="<?= $distribution[$i] ?>"
                                                          max="<?= $maxCount > 0 ? $maxCount : 1 ?>">
                                                    <?= $distribution[$i] ?>
                                                </progress>
                                            </div>
                                            <div class="level-item" style="width: 50px;">
                                                <span class="tag"><?= $distribution[$i] ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        <?php else: ?>
                            <?php
                            $questionResponses = array_filter($responses, fn($r) => $r['question_id'] == $question['id'] && $r['response_text'] !== null);
                            ?>
                            <p class="has-text-grey mb-3"><?= count($questionResponses) ?> Antworten</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Individual responses -->
            <div class="box">
                <h3 class="title is-5">
                    <span class="icon has-text-success">
                        <i class="fas fa-comments"></i>
                    </span>
                    Einzelne Antworten
                </h3>

                <?php
                $displayIndex = 0;
                foreach ($groupedResponses as $index => $group):
                    // Filter out only text responses with content
                    $textResponses = array_filter($group, fn($r) => $r['question_type'] === 'text' && !empty(trim($r['response_text'])));

                    if (!empty($textResponses)):
                        $displayIndex++;
                ?>
                        <div class="box <?= $displayIndex % 2 === 0 ? '' : 'has-background-light' ?>">
                            <h4 class="subtitle is-6 has-text-grey mb-3">
                                <span class="icon">
                                    <i class="fas fa-user"></i>
                                </span>
                                Antwort #<?= $index + 1 ?>
                                <span class="is-pulled-right is-size-7">
                                    <?= formatDate($group[0]['submitted_at']) ?>
                                </span>
                            </h4>

                            <?php foreach ($textResponses as $response): ?>
                                <div class="mb-3">
                                    <p class="has-text-weight-bold mb-2">
                                        <span class="icon has-text-info">
                                            <i class="fas fa-comment"></i>
                                        </span>
                                        <?= escape($response['question_text']) ?>
                                    </p>
                                    <div class="content">
                                        <p><?= nl2br(escape($response['response_text'])) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="buttons is-centered">
            <a href="?" class="button is-light is-medium">
                <span class="icon">
                    <i class="fas fa-home"></i>
                </span>
                <span>Zur Startseite</span>
            </a>
            <button class="button is-info is-medium" onclick="window.location.reload()">
                <span class="icon">
                    <i class="fas fa-sync"></i>
                </span>
                <span>Aktualisieren</span>
            </button>
        </div>
    </div>
</div>
