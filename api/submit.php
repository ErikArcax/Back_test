<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Метод не поддерживается.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/../config/pdo.php';

function respond(bool $success, string $message, int $status = 200): never
{
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function validateName(string $name): ?string
{
    $name = trim($name);

    if ($name === '') {
        return null;
    }

    if (strlen($name) > 255) {
        return null;
    }

    return $name;
}

function validateEmail(string $email): ?string
{
    $email = strtolower(trim($email));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return null;
    }

    return $email;
}

function validatePhone(string $phone): ?string
{
    $digits = preg_replace('/\D/', '', $phone) ?? '';

    if ($digits === '') {
        return null;
    }

    if (strlen($digits) === 11 && ($digits[0] === '7' || $digits[0] === '8')) {
        $digits = substr($digits, 1);
    }

    if (strlen($digits) !== 10) {
        return null;
    }

    return '+7' . $digits;
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput ?: '', true);

if (!is_array($data)) {
    respond(false, 'Некорректный формат данных.', 400);
}

$name = validateName((string) ($data['name'] ?? ''));
$email = validateEmail((string) ($data['email'] ?? ''));
$phone = validatePhone((string) ($data['phone'] ?? ''));

if ($name === null) {
    respond(false, 'Укажите корректное имя.');
}

if ($email === null) {
    respond(false, 'Укажите корректный email.');
}

if ($phone === null) {
    respond(false, 'Укажите корректный телефон.');
}

try {
    $pdo = getPdo();

    $duplicateStmt = $pdo->prepare(
        'SELECT id
         FROM applications
         WHERE (name = :name OR email = :email OR phone = :phone)
           AND created_at > NOW() - INTERVAL \'5 minutes\'
         LIMIT 1'
    );

    $duplicateStmt->execute([
        'name'  => $name,
        'email' => $email,
        'phone' => $phone,
    ]);

    if ($duplicateStmt->fetch()) {
        respond(false, 'Заявка с такими данными уже была отправлена. Повторите попытку через 5 минут.');
    }

    $insertStmt = $pdo->prepare(
        'INSERT INTO applications (name, email, phone)
         VALUES (:name, :email, :phone)'
    );

    $insertStmt->execute([
        'name'  => $name,
        'email' => $email,
        'phone' => $phone,
    ]);

    respond(true, 'Заявка успешно отправлена!');
} catch (PDOException) {
    respond(false, 'Ошибка сервера. Попробуйте позже.', 500);
}
