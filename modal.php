<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

// Sanitização
$nome     = trim($_POST['nome'] ?? '');
$email    = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$telefone = trim($_POST['telefone'] ?? '');
$valor    = trim($_POST['valor'] ?? '');

if (!$nome || !$email) {
    echo 'ERRO';
    exit;
}

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = 'smtp.hostinger.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'info@bdllgroup.com';
    $mail->Password = 'Kk811456kk@';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom('info@bdllgroup.com', 'BDLL Group');
    $mail->addAddress('info@bdllgroup.com');

    $mail->Subject = 'Novo Lead (Modal)';

    $mail->isHTML(true);
    $mail->Body = "
        <h3>Lead capturado no modal</h3>
        <p><b>Nome:</b> $nome</p>
        <p><b>Email:</b> $email</p>
        <p><b>Telefone:</b> $telefone</p>
        <p><b>Valor:</b> $valor</p>
    ";

    $mail->send();

    echo 'OK';

} catch (Exception $e) {
    echo 'ERRO';
}
