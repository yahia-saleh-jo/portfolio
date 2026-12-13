<?php
/**
 * ---------------------------------------------------------------------------
 * handlers/contact-handler.php
 * ---------------------------------------------------------------------------
 * Receives the contact form, on the server:
 *   1. Accepts POST requests only.
 *   2. Ignores spam bots (honeypot field).
 *   3. Cleans and validates every field.
 *   4. Saves the message to storage/messages/messages.csv.
 *   5. Tries to email it to OWNER_EMAIL.
 *   6. Answers in JSON (for JavaScript) or redirects back (without JavaScript).
 *
 * Never trust the browser: JavaScript checks can be skipped, so the server
 * always checks again here.
 */

require_once __DIR__ . '/../includes/bootstrap.php';

// main.js sends this header, so we know the request came from JavaScript.
$isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

/**
 * Send the result and stop the script.
 */
function respond(bool $success, string $message, bool $isAjax): void
{
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($success ? 200 : 422); // 422 = "the data is not valid"
        echo json_encode(['success' => $success, 'message' => $message]);
    } else {
        $status = $success ? 'sent' : 'error';
        header('Location: ../index.php?status=' . $status . '#contact');
    }
    exit;
}

/* ---------- 1. POST only ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

/* ---------- 2. Honeypot: pretend success so the bot goes away ---------- */
if (!empty($_POST['website'])) {
    respond(true, 'Thank you! Your message has been sent.', $isAjax);
}

/* ---------- 3. Read, clean and validate ---------- */
$name    = input('name', 100);
$email   = input('email', 150);
$subject = input('subject', 150);
$message = input('message', 2000);

// Line breaks in name or subject could inject extra email headers: remove them.
$name    = str_replace("\n", ' ', $name);
$subject = str_replace("\n", ' ', $subject) ?: 'New message from portfolio';

$errors = [];
if ($name === '') {
    $errors[] = 'name';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'email';
}
if (mb_strlen($message) < 10) {
    $errors[] = 'message (at least 10 characters)';
}
if ($errors) {
    respond(false, 'Please check: ' . implode(', ', $errors) . '.', $isAjax);
}

/* ---------- 4. Save to CSV (opens in Excel) ---------- */
if (!is_dir(STORAGE_PATH)) {
    mkdir(STORAGE_PATH, 0755, true);
}
$file = fopen(STORAGE_PATH . '/messages.csv', 'a'); // 'a' = append to the end
if ($file) {
    fputcsv($file, [date('Y-m-d H:i:s'), $name, $email, $subject, $message]);
    fclose($file);
}

/* ---------- 5. Email (works only on servers with mail set up) ---------- */
$body    = "Name: $name\nEmail: $email\n\n$message";
$headers = 'From: Portfolio <no-reply@' . ($_SERVER['SERVER_NAME'] ?? 'localhost') . ">\r\n"
         . "Reply-To: $email\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n";
@mail(OWNER_EMAIL, $subject, $body, $headers); // @ hides the warning on local PCs without mail

/* ---------- 6. Done ---------- */
respond(true, "Thank you, $name! Your message has been sent.", $isAjax);
