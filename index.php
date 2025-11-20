<?php
require_once 'config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

$db = getDatabase();

// Handle CSV export
if (isset($_GET['export']) && isset($_GET['secret'])) {
    $code = $_GET['secret'];
    $survey = getSurveyByPrivateCode($code);

    if ($survey) {
        $questions = getQuestions($survey['id']);
        $responses = getResponses($survey['id']);
        $groupedResponses = groupResponsesBySubmission($responses);

        // Set CSV headers
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="feedback_' . $survey['public_code'] . '_' . date('Y-m-d') . '.csv"');

        // Open output stream
        $output = fopen('php://output', 'w');

        // Add BOM for UTF-8 Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Create header row
        $headers = ['Zeitstempel'];
        foreach ($questions as $question) {
            $headers[] = $question['question_text'];
        }
        fputcsv($output, $headers, ';', '"', '\\');

        // Add data rows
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
    $page = $_GET['page'];
}

$pageTitle = match($page) {
    'feedback' => 'Feedback geben',
    'results' => 'Ergebnisse',
    'create' => 'Erstellen',
    'about' => 'Über uns',
    'impressum' => 'Impressum',
    default => 'Feedbacksafe'
};
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .star-rating {
            font-size: 2rem;
            cursor: pointer;
            user-select: none;
        }
        .star-rating .star {
            color: #ddd;
            transition: color 0.2s;
        }
        .star-rating .star.active,
        .star-rating .star:hover,
        .star-rating .star:hover ~ .star {
            color: #FFD700;
        }
        .star-display {
            font-size: 1.5rem;
        }
        .star-display .star {
            color: #FFD700;
        }
        .star-display .star.empty {
            color: #ddd;
        }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .box-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .box-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .qr-code {
            border: 2px solid #dbdbdb;
            border-radius: 8px;
            padding: 10px;
            background: white;
            display: inline-block;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .box[draggable="true"] {
            cursor: move;
        }
        .box[draggable="true"]:hover {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>
    <section class="hero is-primary is-small">
        <div class="hero-body">
            <div class="container has-text-centered">
                <h1 class="title is-1">
                    <a href="index.php" class="has-text-white" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 15px;">
                        <img src="assets/logo.png" alt="Feedbacksafe Logo" style="height: 60px; width: auto;">
                        <span>Feedbacksafe</span>
                    </a>
                </h1>
                <p class="subtitle is-4">
                    Anonymes Feedback-Tool
                </p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <?php
            switch($page) {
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
    </section>

    <footer class="footer">
        <div class="content has-text-centered">


            <p class="mt-3">
                <a href="?page=about" class="has-text-grey mr-3">

                    <span>Über</span>
                </a>
                <a href="?page=impressum" class="has-text-grey">

                    <span>Impressum</span>
                </a>
            </p>
        </div>
    </footer>
</body>
</html>
