<?php
/**
 * JEWJ Technical Consultants - Public Form Submission API
 * Handles: event_rsvp, program_apply, contact_inquiry
 */
require_once __DIR__ . '/../includes/security.php';
sendSecurityHeaders(true);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$clientIp = getClientIp();
$rate = checkRateLimit('public_submit', $clientIp, 15, 600);
if (!$rate['allowed']) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'message' => 'Too many submissions. Please wait a few minutes and try again.']);
    exit;
}

if (!$pdo) {
    http_response_code(503);
    echo json_encode([
        'ok' => false,
        'message' => 'Service is temporarily unavailable. Please try again later.'
    ]);
    exit;
}

function validLength(string $val, int $max): bool
{
    return function_exists('mb_strlen') ? mb_strlen($val, 'UTF-8') <= $max : strlen($val) <= $max;
}

function validPhone(string $phone): bool
{
    return (bool) preg_match('/^[0-9+\-\s()]{7,40}$/', $phone);
}

$action   = trim((string) ($_POST['action'] ?? ''));
$fullName = trim((string) ($_POST['full_name'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));
$phone    = trim((string) ($_POST['phone'] ?? ''));

if ($fullName === '' || !validLength($fullName, 120) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !validLength($email, 150)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please provide a valid full name (max 120 chars) and email address.']);
    exit;
}

try {
    if ($action === 'event_rsvp') {
        $eventId = (int) ($_POST['event_id'] ?? 0);
        $org     = trim((string) ($_POST['organization'] ?? ''));
        $notes   = trim((string) ($_POST['notes'] ?? ''));

        if ($eventId <= 0 || !validPhone($phone) || !validLength($org, 150) || !validLength($notes, 400)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Please select an event and provide a valid phone number.']);
            exit;
        }

        $stmt = $pdo->prepare(
            "SELECT e.id, e.title, e.status, e.capacity,
                    (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS rsvp_count
             FROM events e
             WHERE e.id = ?
             LIMIT 1"
        );
        $stmt->execute([$eventId]);
        $event = $stmt->fetch();
        if (!$event) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Selected event was not found.']);
            exit;
        }
        if (!in_array($event['status'], ['upcoming', 'ongoing'], true)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Registration for this event is closed.']);
            exit;
        }
        if ((int) $event['rsvp_count'] >= (int) $event['capacity']) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'This event has reached full capacity.']);
            exit;
        }

        $ins = $pdo->prepare(
            "INSERT INTO event_registrations (event_id, full_name, email, phone, organization, notes)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $ins->execute([$eventId, $fullName, $email, $phone, $org, $notes]);
        recordRateLimitHit('public_submit', $clientIp, 600);

        echo json_encode([
            'ok' => true,
            'message' => 'Thank you! Your registration for "' . $event['title'] . '" has been received.'
        ]);
        exit;
    }

    if ($action === 'program_apply') {
        $scheduleId = (int) ($_POST['schedule_id'] ?? 0);
        $org        = trim((string) ($_POST['organization'] ?? ''));
        $role       = trim((string) ($_POST['role_applied'] ?? ''));
        $exp        = trim((string) ($_POST['experience_level'] ?? 'Beginner / Artisan'));
        $notes      = trim((string) ($_POST['notes'] ?? ''));

        $allowedExp = [
            'Beginner / Artisan',
            'Intermediate Processor',
            'Plant Supervisor / Manager',
            'Graduate / Trainee',
        ];
        if (!in_array($exp, $allowedExp, true)) {
            $exp = 'Beginner / Artisan';
        }

        if ($scheduleId <= 0 || !validPhone($phone) || !validLength($org, 150) || !validLength($role, 120) || !validLength($notes, 400)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Please select an open cohort and provide a valid phone number.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id, cohort_title, status FROM program_schedules WHERE id = ? LIMIT 1");
        $stmt->execute([$scheduleId]);
        $sched = $stmt->fetch();
        if (!$sched) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Program cohort was not found.']);
            exit;
        }
        if ($sched['status'] !== 'open') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Applications for this cohort are closed.']);
            exit;
        }

        $ins = $pdo->prepare(
            "INSERT INTO program_applications (schedule_id, full_name, email, phone, organization, role_applied, experience_level, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $ins->execute([$scheduleId, $fullName, $email, $phone, $org, $role, $exp, $notes]);
        recordRateLimitHit('public_submit', $clientIp, 600);

        echo json_encode([
            'ok' => true,
            'message' => 'Application submitted for "' . $sched['cohort_title'] . '". Our training & recruitment team will contact you shortly.'
        ]);
        exit;
    }

    if ($action === 'contact_inquiry') {
        $subject = trim((string) ($_POST['subject'] ?? 'General Inquiry'));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($subject === '' || !validLength($subject, 180) || $message === '' || !validLength($message, 5000)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Please enter a valid subject and message.']);
            exit;
        }
        if ($phone !== '' && !validPhone($phone)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Please enter a valid phone number.']);
            exit;
        }

        $ins = $pdo->prepare(
            "INSERT INTO contact_inquiries (full_name, email, phone, subject, message)
             VALUES (?, ?, ?, ?, ?)"
        );
        $ins->execute([$fullName, $email, $phone, $subject, $message]);
        recordRateLimitHit('public_submit', $clientIp, 600);

        echo json_encode([
            'ok' => true,
            'message' => 'Thank you for contacting JEWJ Technical Consultants Limited. We will respond within 1 business day.'
        ]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Unknown submission action.']);
} catch (PDOException $e) {
    error_log('JEWJ Submit Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'An error occurred while saving your submission.']);
}
