<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $title = trim($_POST['title']);
    $questions = [];

    if (isset($_POST['questions']) && is_array($_POST['questions'])) {
        foreach ($_POST['questions'] as $q) {
            if (!empty($q['text'])) {
                $questions[] = [
                    'text' => trim($q['text']),
                    'type' => $q['type']
                ];
            }
        }
    }

    if (empty($title)) {
        $error = "Bitte gib einen Titel ein.";
    } elseif (empty($questions)) {
        $error = "Bitte füge mindestens eine Frage hinzu.";
    } else {
        try {
            $result = createSurvey($title, $questions);
            $success = true;
        } catch (Exception $e) {
            $error = "Fehler beim Erstellen: " . $e->getMessage();
        }
    }
}
?>

<div class="columns is-centered">
    <div class="column is-10">
        <?php if (isset($success)): ?>
            <div class="box has-background-success-light">
                <h2 class="title is-4 has-text-success">
                    <span class="icon">
                        <i class="fas fa-check-circle"></i>
                    </span>
                    Umfrage erfolgreich erstellt!
                </h2>

                <div class="columns">
                    <div class="column">
                        <div class="box">
                            <h3 class="subtitle is-5">
                                <span class="icon has-text-info">
                                    <i class="fas fa-users"></i>
                                </span>
                                Öffentlicher Code
                            </h3>
                            <p class="mb-2">Teile diesen Link mit deinen Teilnehmer*innen:</p>
                            <div class="field has-addons">
                                <div class="control is-expanded">
                                    <input class="input is-medium has-text-weight-bold has-text-centered"
                                           type="text"
                                           value="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'] . '?code=' . $result['public_code'] ?>"
                                           readonly
                                           id="publicUrl">
                                </div>
                                <div class="control">
                                    <button class="button is-info is-medium" onclick="copyCode('publicUrl', this)">
                                        <span class="icon">
                                            <i class="fas fa-copy"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                            <p class="has-text-grey is-size-7 mt-2">
                                Oder nur den Code: <strong><?= escape($result['public_code']) ?></strong>
                            </p>
                            <?php
                            $publicUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'] . "?code=" . $result['public_code'];
                            ?>
                            <div class="has-text-centered mt-4">
                                <p class="has-text-weight-semibold mb-2">QR-Code zum weitergeben oder scannen:</p>
                                <img src="<?= generateQRCode($publicUrl, 200) ?>" alt="QR Code für öffentlichen Zugang" class="qr-code">
                            </div>
                        </div>
                    </div>

                    <div class="column">
                        <div class="box">
                            <h3 class="subtitle is-5">
                                <span class="icon has-text-danger">
                                    <i class="fas fa-lock"></i>
                                </span>
                                Privater Code
                            </h3>
                            <p class="mb-2">Nur für dich - zum Ansehen der Ergebnisse:</p>
                            <div class="field has-addons">
                                <div class="control is-expanded">
                                    <input class="input is-medium has-text-weight-bold has-text-centered"
                                           type="text"
                                           value="<?= escape($result['private_code']) ?>"
                                           readonly
                                           id="privateCode">
                                </div>
                                <div class="control">
                                    <button class="button is-danger is-medium" onclick="copyCode('privateCode', this)">
                                        <span class="icon">
                                            <i class="fas fa-copy"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                            <p class="has-text-grey is-size-7 mt-2">
                                <strong>Wichtig:</strong> Bewahre diesen Code sicher auf!
                            </p>
                            <p class="has-text-grey is-size-7 mt-2">
                                Oder nutze diesen Link:
                                <a href="?secret=<?= escape($result['private_code']) ?>" target="_blank">
                                    <?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . escape($_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME']) ?>?secret=<?= escape($result['private_code']) ?>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="buttons is-centered mt-4">
                    <a href="?secret=<?= escape($result['private_code']) ?>" class="button is-success is-medium">
                        <span class="icon">
                            <i class="fas fa-chart-bar"></i>
                        </span>
                        <span>Zu den Ergebnissen</span>
                    </a>
                    <a href="?" class="button is-light is-medium">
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
                <h2 class="title is-4">Neues Feedback-Formular erstellen</h2>

                <form method="POST" id="createForm">
                    <div class="field">
                        <label class="label">Wozu möchtes du Feedback?</label>
                        <div class="control">
                            <input class="input" type="text" name="title" placeholder="z.B. Meine tolle Präsentation" required value="<?= isset($_POST['title']) ? escape($_POST['title']) : '' ?>">

                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Fragen</label>
                        <div id="questions">
                            <!-- Questions will be added here dynamically -->
                        </div>
                        <div class="buttons">
                            <button type="button" class="button is-info is-light" onclick="addQuestion('rating')">
                                <span class="icon">
                                    <i class="fas fa-star"></i>
                                </span>
                                <span>Bewertungsfrage hinzufügen</span>
                            </button>
                            <button type="button" class="button is-info is-light" onclick="addQuestion('text')">
                                <span class="icon">
                                    <i class="fas fa-align-left"></i>
                                </span>
                                <span>Textfrage hinzufügen</span>
                            </button>
                        </div>
                    </div>

                    <div class="field is-grouped">
                        <div class="control">
                            <button type="submit" class="button is-primary is-medium">
                                <span class="icon">
                                    <i class="fas fa-check"></i>
                                </span>
                                <span>Formular erstellen</span>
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
let questionCount = 0;
let draggedElement = null;

function addQuestion(type) {
    questionCount++;
    const container = document.getElementById('questions');
    const questionDiv = document.createElement('div');
    questionDiv.className = 'box mb-3';
    questionDiv.draggable = true;
    questionDiv.dataset.questionId = questionCount;

    questionDiv.innerHTML = `
        <div class="field">
            <label class="label">
                <span class="icon has-text-grey" style="cursor: move;">
                    <i class="fas fa-grip-vertical"></i>
                </span>
                ${type === 'rating' ? '<span class="icon"><i class="fas fa-star"></i></span> Bewertungsfrage' : '<span class="icon"><i class="fas fa-align-left"></i></span> Textfrage'}
                <button type="button" class="button is-small is-danger is-pulled-right" onclick="this.closest('.box').remove(); updateQuestionOrder();">
                    <span class="icon is-small">
                        <i class="fas fa-times"></i>
                    </span>
                </button>
            </label>
            <div class="control">
                <input type="hidden" name="questions[${questionCount}][type]" value="${type}" class="question-type">
                <input class="input question-text" type="text" name="questions[${questionCount}][text]" placeholder="Deine Frage eingeben..." required>
            </div>
            ${type === 'rating' ? '<p class="help">Teilnehmer können mit 1-5 Sternen bewerten</p>' : '<p class="help">Teilnehmer können Text eingeben</p>'}
        </div>
    `;

    // Add drag event listeners
    questionDiv.addEventListener('dragstart', handleDragStart);
    questionDiv.addEventListener('dragover', handleDragOver);
    questionDiv.addEventListener('drop', handleDrop);
    questionDiv.addEventListener('dragend', handleDragEnd);

    container.appendChild(questionDiv);
}

function handleDragStart(e) {
    draggedElement = this;
    this.style.opacity = '0.5';
    e.dataTransfer.effectAllowed = 'move';
}

function handleDragOver(e) {
    if (e.preventDefault) {
        e.preventDefault();
    }
    e.dataTransfer.dropEffect = 'move';

    const afterElement = getDragAfterElement(e.currentTarget.parentNode, e.clientY);
    if (afterElement == null) {
        e.currentTarget.parentNode.appendChild(draggedElement);
    } else {
        e.currentTarget.parentNode.insertBefore(draggedElement, afterElement);
    }

    return false;
}

function handleDrop(e) {
    if (e.stopPropagation) {
        e.stopPropagation();
    }
    updateQuestionOrder();
    return false;
}

function handleDragEnd(e) {
    this.style.opacity = '1';
}

function getDragAfterElement(container, y) {
    const draggableElements = [...container.querySelectorAll('.box:not(.dragging)')];

    return draggableElements.reduce((closest, child) => {
        const box = child.getBoundingClientRect();
        const offset = y - box.top - box.height / 2;

        if (offset < 0 && offset > closest.offset) {
            return { offset: offset, element: child };
        } else {
            return closest;
        }
    }, { offset: Number.NEGATIVE_INFINITY }).element;
}

function updateQuestionOrder() {
    const container = document.getElementById('questions');
    const boxes = container.querySelectorAll('.box');

    boxes.forEach((box, index) => {
        const typeInput = box.querySelector('.question-type');
        const textInput = box.querySelector('.question-text');

        if (typeInput && textInput) {
            const newIndex = index + 1;
            typeInput.name = `questions[${newIndex}][type]`;
            textInput.name = `questions[${newIndex}][text]`;
        }
    });
}

function copyCode(elementId, buttonElement) {
    const input = document.getElementById(elementId);
    input.select();
    document.execCommand('copy');

    const originalHTML = buttonElement.innerHTML;
    buttonElement.innerHTML = '<span class="icon"><i class="fas fa-check"></i></span>';
    setTimeout(() => {
        buttonElement.innerHTML = originalHTML;
    }, 2000);
}

// Add one rating and one text question by default
addQuestion('rating');
addQuestion('text');
</script>
