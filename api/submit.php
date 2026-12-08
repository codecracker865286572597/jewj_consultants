<?php
/**
 * JEWJ Technical Consultants - Public Form Submission API
 * Handles: event_rsvp, program_apply, contact_inquiry
 */
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

if (!$pdo) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'Database connection is not configured yet. Please import database/schema.sql first.'
    ]);
    exit;
}

$action = trim($_POST['action'] ?? '');
$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please provide your full name and a valid email address.']);
    exit;
}

try {
    if ($action === 'event_rsvp') {
        $eventId = (int) ($_POST['event_id'] ?? 0);
        $org     = trim($_POST['organization'] ?? '');
        $notes   = trim($_POST['notes'] ?? '');

        if ($eventId <= 0 || $phone === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Please select an event and provide your phone number.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id, title FROM events WHERE id = ? LIMIT 1");
        $stmt->execute([$eventId]);
        $event = $stmt->fetch();
        if (!$event) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Selected event was not found.']);
            exit;
        }

        $ins = $pdo->prepare(
            "INSERT INTO event_registrations (event_id, full_name, email, phone, organization, notes)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $ins->execute([$eventId, $fullName, $email, $phone, $org, $notes]);

        echo json_encode([
            'ok' => true,
            'message' => 'Thank you! Your registration for "' . $event['title'] . '" has been received.'
        ]);
        exit;
    }

    if ($action === 'program_apply') {
        $scheduleId = (int) ($_POST['schedule_id'] ?? 0);
        $org        = trim($_POST['organization'] ?? '');
        $role       = trim($_POST['role_applied'] ?? '');
        $exp        = trim($_POST['experience_level'] ?? 'Beginner / Artisan');
        $notes      = trim($_POST['notes'] ?? '');

        if ($scheduleId <= 0 || $phone === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Please select a program cohort and provide your phone number.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id, cohort_title FROM program_schedules WHERE id = ? LIMIT 1");
        $stmt->execute([$scheduleId]);
        $sched = $stmt->fetch();
        if (!$sched) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Program cohort was not found.']);
            exit;
        }

        $ins = $pdo->prepare(
            "INSERT INTO program_applications (schedule_id, full_name, email, phone, organization, role_applied, experience_level, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $ins->execute([$scheduleId, $fullName, $email, $phone, $org, $role, $exp, $notes]);

        echo json_encode([
            'ok' => true,
            'message' => 'Application submitted for "' . $sched['cohort_title'] . '". Our training & recruitment team will contact you shortly.'
        ]);
        exit;
    }

    if ($action === 'contact_inquiry') {
        $subject = trim($_POST['subject'] ?? 'General Inquiry');
        $message = trim($_POST['message'] ?? '');

        if ($message === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'message' => 'Please enter your message.']);
            exit;
        }

        $ins = $pdo->prepare(
            "INSERT INTO contact_inquiries (full_name, email, phone, subject, message)
             VALUES (?, ?, ?, ?, ?)"
        );
        $ins->execute([$fullName, $email, $phone, $subject, $message]);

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
