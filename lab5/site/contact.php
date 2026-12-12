<?php
declare(strict_types=1);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim(strip_tags((string)($_POST['subject'] ?? '')));
    $body = trim(strip_tags((string)($_POST['body'] ?? '')));

    $subject = str_replace(["\r", "\n"], '', $subject);

    if ($subject === '' || $body === '') {
        $message = 'Заполните все поля формы.';
    } else {
        $to = 'senior.morgunoff2017@yandex.ru';

        $headers = "From: admin@center.ogu\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($to, mb_encode_mimeheader($subject, 'UTF-8'), $body, $headers)) {
            $message = 'Письмо успешно отправлено!';
        } else {
            $message = 'Не удалось отправить письмо.';
        }
    }
}
?>

<h2>Адрес</h2>
<address>123456 Москва, Малый Американский переулок 21</address>

<h2>Задайте вопрос</h2>

<?php
if ($message !== '') {
    echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
}
?>

<form method="post" action="<?= htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8') ?>">
    <label>Тема письма:</label>
    <br>
    <input name="subject" type="text" size="50" required>
    <br>

    <label>Содержание:</label>
    <br>
    <textarea name="body" cols="50" rows="10" required></textarea>
    <br>
    <br>

    <input type="submit" value="Отправить">
</form>