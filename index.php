<?php
require_once 'config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

$db = getDatabase();

// Handle QR code PNG download (only for valid existing public codes)
if (isset($_GET['qr_download']) && isset($_GET['code'])) {
    $code = trim($_GET['code']);
    $survey = getSurveyByPublicCode($code);

    if ($survey) {
        $publicUrl = getBaseUrl() . '?code=' . $survey['public_code'];
        $qrUrl = generateQRCode($publicUrl, 512);
        $context = stream_context_create(['http' => ['timeout' => 5]]);
        $png = @file_get_contents($qrUrl, false, $context);

        if ($png !== false) {
            header('Content-Type: image/png');
            header('Content-Disposition: attachment; filename="feedbacksafe-' . $survey['public_code'] . '-qr.png"');
            header('Cache-Control: private, max-age=3600');
            echo $png;
            exit;
        }
    }

    http_response_code(404);
    exit('QR-Code konnte nicht geladen werden.');
}

// Handle CSV export
if (isset($_GET['export']) && isset($_GET['secret'])) {
    $code = $_GET['secret'];
    $survey = getSurveyByPrivateCode($code);

    if ($survey) {
        $questions = getQuestions($survey['id']);
        $responses = getResponses($survey['id']);
        $groupedResponses = groupResponsesBySubmission($responses);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="feedback_' . $survey['public_code'] . '_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        $headers = ['Zeitstempel'];
        foreach ($questions as $question) {
            $headers[] = $question['question_text'];
        }
        fputcsv($output, $headers, ';', '"', '\\');

        foreach ($groupedResponses as $group) {
            $row = [];
            $timestamp = '';
            $responsesByQuestion = [];

            foreach ($group as $response) {
                if (empty($timestamp)) {
                    $timestamp = formatDate($response['submitted_at']);
                }
                $responsesByQuestion[$response['question_id']] =
                    $response['question_type'] === 'rating'
                    ? $response['response_rating']
                    : $response['response_text'];
            }

            $row[] = $timestamp;
            foreach ($questions as $question) {
                $row[] = $responsesByQuestion[$question['id']] ?? '';
            }

            fputcsv($output, $row, ';', '"', '\\');
        }

        fclose($output);
        exit;
    }
}

// Determine which page to show
$page = 'home';
if (isset($_GET['code'])) {
    $page = 'feedback';
} elseif (isset($_GET['secret'])) {
    $page = 'results';
} elseif (isset($_POST['title']) || isset($_GET['create'])) {
    $page = 'create';
} elseif (isset($_GET['page'])) {
    $allowedPages = ['home', 'create', 'about', 'impressum'];
    $page = in_array($_GET['page'], $allowedPages, true) ? $_GET['page'] : 'home';
}

$pageTitle = match ($page) {
    'feedback' => 'Feedback geben · Feedbacksafe',
    'results' => 'Ergebnisse · Feedbacksafe',
    'create' => 'Formular erstellen · Feedbacksafe',
    'about' => 'Über · Feedbacksafe',
    'impressum' => 'Impressum · Feedbacksafe',
    default => 'Feedbacksafe · Anonymes Feedback-Tool'
};

$isWidePage = $page === 'results' || ($page === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST');
$containerClass = $isWidePage ? 'container container--wide' : 'container';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($pageTitle) ?></title>
    <script>
        (function() {
            try {
                var t = localStorage.getItem('feedbacksafe-theme');
                if (t === 'dark' || t === 'light') {
                    document.documentElement.dataset.theme = t;
                }
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Zum Inhalt springen</a>

    <header class="site-header">
        <div class="site-header__inner">
            <a href="index.php" class="brand">
                <span class="brand__mark" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                        <polyline points="9.5 12 11.2 13.7 15 9.8"/>
                    </svg>
                </span>
                <span>Feedbacksafe</span>
            </a>

            <nav class="site-nav" aria-label="Hauptnavigation">
                <a href="?create" class="site-nav__link"<?= $page === 'create' ? ' aria-current="page"' : '' ?>>Erstellen</a>
                <a href="?page=about" class="site-nav__link"<?= $page === 'about' ? ' aria-current="page"' : '' ?>>Über</a>
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Farbschema umschalten" aria-pressed="false">
                    <span class="icon-moon"><?= svgIcon('moon', 18) ?></span>
                    <span class="icon-sun"><?= svgIcon('sun', 18) ?></span>
                </button>
            </nav>
        </div>
    </header>

    <main id="main-content" class="site-main">
        <div class="<?= $containerClass ?>">
            <?php
            switch ($page) {
                case 'feedback':
                    require 'pages/feedback.php';
                    break;
                case 'results':
                    require 'pages/results.php';
                    break;
                case 'create':
                    require 'pages/create.php';
                    break;
                case 'about':
                    require 'pages/about.php';
                    break;
                case 'impressum':
                    require 'pages/impressum.php';
                    break;
                default:
                    require 'pages/home.php';
                    break;
            }
            ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="site-footer__inner">
            <span>Anonymes Feedback ohne Anmeldung, Cookies oder Tracking.</span>
            <div class="site-footer__links">
                <a href="?page=about">Über</a>
                <a href="?page=impressum">Impressum</a>
            </div>
        </div>
    </footer>

    <script src="assets/app.js" defer></script>
</body>
</html>
