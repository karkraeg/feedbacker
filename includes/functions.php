<?php
// Helper functions

function escape($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function showError($message) {
    return '<div class="notification is-danger">
        <button class="delete"></button>
        ' . escape($message) . '
    </div>';
}

function showSuccess($message) {
    return '<div class="notification is-success">
        <button class="delete"></button>
        ' . escape($message) . '
    </div>';
}

function showInfo($message) {
    return '<div class="notification is-info">
        <button class="delete"></button>
        ' . escape($message) . '
    </div>';
}

function renderStars($rating, $interactive = false) {
    $html = '<div class="star-' . ($interactive ? 'rating' : 'display') . '">';
    for ($i = 5; $i >= 1; $i--) {
        $active = $i <= $rating ? 'active' : '';
        $html .= '<span class="star ' . $active . '" data-value="' . $i . '">★</span>';
    }
    $html .= '</div>';
    return $html;
}

function formatDate($datetime) {
    return date('d.m.Y H:i', strtotime($datetime));
}

function getTimeRemaining($expiresAt) {
    $now = time();
    $expires = strtotime($expiresAt);
    $diff = $expires - $now;

    if ($diff <= 0) {
        return 'Abgelaufen';
    }

    $days = floor($diff / 86400);
    $hours = floor(($diff % 86400) / 3600);

    if ($days > 0) {
        return $days . ' Tag' . ($days != 1 ? 'e' : '');
    } else {
        return $hours . ' Stunde' . ($hours != 1 ? 'n' : '');
    }
}

function groupResponsesBySubmission($responses) {
    $grouped = [];
    $currentGroup = [];
    $lastTime = null;

    foreach ($responses as $response) {
        if ($lastTime && abs(strtotime($response['submitted_at']) - strtotime($lastTime)) > 10) {
            if (!empty($currentGroup)) {
                $grouped[] = $currentGroup;
            }
            $currentGroup = [];
        }
        $currentGroup[] = $response;
        $lastTime = $response['submitted_at'];
    }

    if (!empty($currentGroup)) {
        $grouped[] = $currentGroup;
    }

    return $grouped;
}

function generateQRCode($url, $size = 200) {
    // Using QuickChart API for QR code generation
    $encodedUrl = urlencode($url);
    return "https://quickchart.io/qr?text={$encodedUrl}&size={$size}";
}
