<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Proteção básica anti-bot (honeypot)
    if (!empty($_POST['website'])) {
        exit;
    }

    // Sanitização
    $nome     = trim(strip_tags($_POST['nome'] ?? ''));
    $email    = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $telefone = trim(strip_tags($_POST['telefone'] ?? ''));
    $valor    = trim(strip_tags($_POST['valor'] ?? ''));

    if (!$nome || !$email) {
        exit('Dados inválidos.');
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP HOSTINGER (CORRETO)
        $mail->isSMTP();
        $mail->Host       = 'smtp.hostinger.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@bdllgroup.com';
        $mail->Password   = 'SENHA_NOVA_DO_EMAIL';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remetente
        $mail->setFrom('info@bdllgroup.com', 'BDLL Group');
        $mail->addAddress('info@bdllgroup.com');

        // Responder para o cliente
        $mail->addReplyTo($email, $nome);

        // Assunto
        $mail->Subject = 'Nova Cotação Recebida pelo Site';

        // HTML
        $mail->isHTML(true);
        $mail->Body = "
            <h2>Nova cotação recebida</h2>
            <p><strong>Nome:</strong> {$nome}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Telefone:</strong> {$telefone}</p>
            <p><strong>Valor desejado:</strong> R$ {$valor}</p>
            <hr>
            <small>Mensagem enviada automaticamente pelo site bdllgroup.com</small>
        ";

        // Texto puro (ANTI-SPAM)
        $mail->AltBody =
            "Nova cotação recebida\n\n" .
            "Nome: {$nome}\n" .
            "Email: {$email}\n" .
            "Telefone: {$telefone}\n" .
            "Valor desejado: R$ {$valor}\n\n" .
            "Mensagem enviada automaticamente pelo site bdllgroup.com";

        $mail->send();

        // ================================
// E-MAIL AUTOMÁTICO PARA O CLIENTE
// ================================

// Limpa destinatários anteriores
$mail->clearAddresses();
$mail->clearReplyTos();

// Garante HTML
$mail->isHTML(true);

// Envia agora para o cliente
$mail->addAddress($email, $nome);

// Assunto para o cliente
$mail->Subject = 'Recebemos seu contato – BDLL Group';

// Corpo HTML
$mail->Body = "
    <h2>Olá, {$nome}!</h2>

    <p>A <strong>BDLL Group</strong> agradece o seu contato.</p>

    <p>Recebemos sua solicitação e em breve um de nossos consultores
    entrará em contato com você.</p>

    <p>
        Se preferir, você pode falar conosco agora mesmo clicando no botão abaixo:
    </p>

    <p style='margin: 30px 0;'>
        <a href='https://wa.me/5531999999999'
           style='background:#25D366;
                  color:#fff;
                  padding:14px 22px;
                  text-decoration:none;
                  border-radius:6px;
                  font-weight:bold;'>
           Falar no WhatsApp
        </a>
    </p>

    <p>Atenciosamente,<br>
    <strong>BDLL Group</strong></p>

    <hr>
    <small>Este é um e-mail automático. Não é necessário responder.</small>
";

// Versão texto (ANTI-SPAM)
$mail->AltBody =
"Olá, {$nome}!

A BDLL Group agradece o seu contato.
Recebemos sua solicitação e em breve um consultor entrará em contato.

Se preferir, fale conosco agora:
https://wa.me/5531999999999

BDLL Group
Este é um e-mail automático.";

// Envia o e-mail para o cliente
$mail->send();


        header('Location: index.html');
        exit;

    } catch (Exception $e) {
        echo "Erro ao enviar: {$mail->ErrorInfo}";
    }
}
