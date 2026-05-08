<?php
/**
 * contact_form_smtp.php
 * Procesa el formulario de contacto y envía el mensaje vía SMTP (PHPMailer).
 *
 * INSTALACIÓN:
 *   1. En la raíz de tu proyecto ejecuta:
 *        composer require phpmailer/phpmailer
 *   2. Ajusta la sección CONFIGURACIÓN más abajo.
 *   3. Apunta tu formulario HTML a este archivo.
 */

require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// ═══════════════════════════════════════════════════════════════
//  CONFIGURACIÓN — edita estos valores antes de subir al servidor
// ═══════════════════════════════════════════════════════════════

// Destinatario (a quién llegan los mensajes)
const RECIPIENT_EMAIL = 'mgarciat1090@gmail.com';
const RECIPIENT_NAME = 'Administrador';

// Credenciales SMTP
const SMTP_HOST = 'smtp.gmail.com';   // Gmail | 'smtp.mail.yahoo.com' | 'mail.tudominio.com'
const SMTP_PORT = 587;               // 587 = TLS  |  465 = SSL  |  25 = sin cifrado
const SMTP_ENCRYPTION = PHPMailer::ENCRYPTION_STARTTLS; // ::ENCRYPTION_SMTPS para puerto 465
const SMTP_USER = 'contacteltomamas@gmail.com';    // Tu cuenta SMTP
const SMTP_PASS = 'upfb uxxy hcpm hepr'; // Contraseña de aplicación (Gmail: myaccount.google.com/apppasswords)
const SMTP_FROM_EMAIL = 'contacteltomamas@gmail.com';    // Dirección "De:" (debe coincidir con SMTP_USER en Gmail)
const SMTP_FROM_NAME = 'Formulario Web';

// Asunto
const SUBJECT_PREFIX = '[Contacto] ';

// CORS — cambia '*' por tu dominio en producción: 'https://tusitio.com'
const ALLOWED_ORIGIN = 'eltomamas.com';

// Modo debug SMTP (0 = silencioso | 2 = verbose, útil en desarrollo)
const SMTP_DEBUG = 0;

// ═══════════════════════════════════════════════════════════════

// ── Cabeceras HTTP ──────────────────────────────────────────────
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: ' . ALLOWED_ORIGIN);
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

// ── Helpers ─────────────────────────────────────────────────────
function sanitize(string $v): string
{
    return htmlspecialchars(strip_tags(trim($v)), ENT_QUOTES, 'UTF-8');
}

function respond(bool $success, string $message, array $errors = [], int $code = 200): never
{
    http_response_code($code);
    $payload = ['success' => $success, 'message' => $message];
    if (!empty($errors)) {
        $payload['errors'] = $errors;
    }
    echo json_encode($payload);
    exit;
}

// ── Leer input (JSON o form-data) ───────────────────────────────
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$body = str_contains($contentType, 'application/json')
    ? (json_decode(file_get_contents('php://input'), true) ?? [])
    : $_POST;

// ── Validación ───────────────────────────────────────────────────
$errors = [];
$success = true;

$name = sanitize($body['name'] ?? '');
$email = sanitize($body['email'] ?? '');
$subject = sanitize($body['subject'] ?? '');
$message = sanitize($body['message'] ?? '');

if ($name === '')
    $errors['name'] = 'El nombre es obligatorio.';
if ($email === '')
    $errors['email'] = 'El correo electrónico es obligatorio.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors['email'] = 'El correo electrónico no es válido.';
if ($subject === '')
    $errors['subject'] = 'El asunto es obligatorio.';
if ($message === '')
    $errors['message'] = 'El mensaje es obligatorio.';
elseif (mb_strlen($message) < 10)
    $errors['message'] = 'El mensaje debe tener al menos 10 caracteres.';

if (!empty($errors)) {
    respond(false, 'Por favor corrige los errores indicados.', $errors, 422);
}

// ── Envío vía PHPMailer ──────────────────────────────────────────
$mail = new PHPMailer(true); // true = lanza excepciones

try {
    // Servidor SMTP
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->Port = SMTP_PORT;
    $mail->SMTPSecure = SMTP_ENCRYPTION;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPDebug = SMTP_DEBUG;

    // Codificación
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    // Remitente y destinatarios
    $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $mail->addAddress(RECIPIENT_EMAIL, RECIPIENT_NAME);
    $mail->addReplyTo($email, $name);   // "Responder a" apunta al usuario

    // Contenido — versión texto plano
    $mail->isHTML(false);
    $mail->Subject = SUBJECT_PREFIX . $subject;
    $mail->Body = implode("\n", [
        "Has recibido un nuevo mensaje desde el formulario de contacto.",
        str_repeat('─', 50),
        "Nombre:  {$name}",
        "Correo:  {$email}",
        "Asunto:  {$subject}",
        str_repeat('─', 50),
        "",
        "Mensaje:",
        $message,
        "",
        str_repeat('─', 50),
        "Fecha:  " . date('Y-m-d H:i:s'),
        "IP:     " . ($_SERVER['REMOTE_ADDR'] ?? 'desconocida'),
    ]);

    $mail->send();

    respond(true, '¡Mensaje enviado correctamente! Te responderemos pronto.');

} catch (Exception $e) {
    // Loguea el error real sin exponerlo al usuario
    error_log('[contact_form_smtp] Error al enviar: ' . $mail->ErrorInfo);

    respond(false, 'Ocurrió un error al enviar el mensaje. Por favor intenta de nuevo.', [], 500);
}
