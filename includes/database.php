<?php
// Database functions

function getDatabase() {
    return getDB();
}

function createSurvey($title, $questions) {
    $db = getDB();

    // Generate unique codes
    do {
        $publicCode = generateCode(8);
    } while (getSurveyByPublicCode($publicCode));

    do {
        $privateCode = generateCode(8);
    } while (getSurveyByPrivateCode($privateCode));

    $expiresAt = date('Y-m-d H:i:s', strtotime('+' . CODE_VALIDITY_DAYS . ' days'));

    $db->beginTransaction();
    try {
        // Insert survey
        $stmt = $db->prepare("
            INSERT INTO surveys (public_code, private_code, title, expires_at)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$publicCode, $privateCode, $title, $expiresAt]);
        $surveyId = $db->lastInsertId();

        // Insert questions
        $stmt = $db->prepare("
            INSERT INTO questions (survey_id, question_text, question_type, sort_order)
            VALUES (?, ?, ?, ?)
        ");

        foreach ($questions as $index => $question) {
            $stmt->execute([
                $surveyId,
                $question['text'],
                $question['type'],
                $index
            ]);
        }

        $db->commit();

        return [
            'id' => $surveyId,
            'public_code' => $publicCode,
            'private_code' => $privateCode
        ];
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}

function getSurveyByPublicCode($code) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT * FROM surveys
        WHERE public_code = ? AND expires_at > datetime('now')
    ");
    $stmt->execute([$code]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getSurveyByPrivateCode($code) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT * FROM surveys
        WHERE private_code = ?
    ");
    $stmt->execute([$code]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getQuestions($surveyId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT * FROM questions
        WHERE survey_id = ?
        ORDER BY sort_order
    ");
    $stmt->execute([$surveyId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function saveResponse($surveyId, $questionId, $type, $value) {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO responses (survey_id, question_id, response_text, response_rating)
        VALUES (?, ?, ?, ?)
    ");

    if ($type === 'rating') {
        $stmt->execute([$surveyId, $questionId, null, $value]);
    } else {
        $stmt->execute([$surveyId, $questionId, $value, null]);
    }
}

function getResponses($surveyId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT r.*, q.question_text, q.question_type
        FROM responses r
        JOIN questions q ON r.question_id = q.id
        WHERE r.survey_id = ?
        ORDER BY r.submitted_at, q.sort_order
    ");
    $stmt->execute([$surveyId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getResponseCount($surveyId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT COUNT(DISTINCT
            CAST(julianday(submitted_at) * 86400 AS INTEGER)
        ) as count
        FROM responses
        WHERE survey_id = ?
    ");
    $stmt->execute([$surveyId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'] ?? 0;
}

function getAverageRating($surveyId, $questionId) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT AVG(response_rating) as avg_rating
        FROM responses
        WHERE survey_id = ? AND question_id = ? AND response_rating IS NOT NULL
    ");
    $stmt->execute([$surveyId, $questionId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['avg_rating'] ? round($result['avg_rating'], 2) : null;
}
