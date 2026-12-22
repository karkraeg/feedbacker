<?php
// Helper functions

function escape($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function getBaseUrl() {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    return $scheme . '://' . $host . $script;
}

function svgIcon($name, $size = 18) {
    $s = (int)$size;
    $paths = [
        'plus' => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'arrow-right' => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
        'check' => '<polyline points="20 6 9 17 4 12"/>',
        'copy' => '<rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
        'expand' => '<polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/>',
        'qr' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v3h-3M14 20h7"/>',
        'lock' => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'users' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'chart' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'clock' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'star' => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'text' => '<line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="14" y2="17"/>',
        'refresh' => '<polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>',
        'alert' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
        'close' => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="4"/><line x1="12" y1="20" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="6.34" y2="6.34"/><line x1="17.66" y1="17.66" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="4" y2="12"/><line x1="20" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="6.34" y2="17.66"/><line x1="17.66" y1="6.34" x2="19.07" y2="4.93"/>',
        'moon' => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    ];
    $body = $paths[$name] ?? '';
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

function showAlert($message, $type = 'info') {
    $icon = $type === 'success' ? 'check' : 'alert';
    $role = $type === 'danger' ? 'alert' : 'status';
    return '<div class="alert alert--' . escape($type) . '" role="' . $role . '">
        <span class="alert__icon">' . svgIcon($icon, 18) . '</span>
        <div class="alert__body">' . escape($message) . '</div>
        <button type="button" class="btn btn--ghost btn--icon alert__close" data-alert-close aria-label="Hinweis schließen">' . svgIcon('close', 16) . '</button>
    </div>';
}

function showError($message) {
    return showAlert($message, 'danger');
}

function showSuccess($message) {
    return showAlert($message, 'success');
}

function showInfo($message) {
    return showAlert($message, 'info');
}

function renderStarDisplay($rating) {
    $filled = (int)round((float)$rating);
    $html = '<div class="star-display" aria-label="' . escape(number_format((float)$rating, 1, ',', '.')) . ' von 5 Sternen">';
    for ($i = 1; $i <= 5; $i++) {
        $cls = $i <= $filled ? 'star-display__star star-display__star--filled' : 'star-display__star';
        $html .= '<svg class="' . $cls . '" viewBox="0 0 24 24" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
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
    } elseif ($hours > 0) {
        return $hours . ' Stunde' . ($hours != 1 ? 'n' : '');
    } else {
        return 'Weniger als 1 Stunde';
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

function generateQRCode($url, $size = 240) {
    $encodedUrl = urlencode($url);
    $s = max(120, min(600, (int)$size));
    return "https://quickchart.io/qr?text={$encodedUrl}&size={$s}&margin=2";
}
