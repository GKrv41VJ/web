<?php

define('RECIPIENT_EMAIL', 'alexio.covalt@gmail.com');
define('SENDER_EMAIL', 'admin@center.ogu');

/**
 * Очищает и фильтрует пользовательскую строку.
 *
 * @param string $data Исходная строка из формы.
 * @return string Отфильтрованная строка.
 */
function sanitizeInput(string $data): string
{
    $data = trim($data);
    $data = strip_tags($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

    return $data;
}

/**
 * Отправляет электронное письмо через функцию mail().
 *
 * @param string $to Адрес получателя.
 * @param string $subject Тема письма.
 * @param string $body Текст письма.
 * @param string $from Адрес отправителя.
 * @return bool Возвращает true, если письмо принято к отправке, иначе false.
 */
function sendFeedbackEmail(string $to, string $subject, string $body, string $from): bool
{
    $headers = [
        'From: ' . $from,
        'Reply-To: ' . $from,
        'Content-Type: text/plain; charset=UTF-8',
    ];

    return mail($to, $subject, $body, implode("\r\n", $headers));
}

$statusMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = isset($_POST['subject']) ? sanitizeInput($_POST['subject']) : '';
    $body = isset($_POST['body']) ? sanitizeInput($_POST['body']) : '';

    if ($subject !== '' && $body !== '') {
        if (sendFeedbackEmail(RECIPIENT_EMAIL, $subject, $body, SENDER_EMAIL)) {
            $statusMessage = 'Письмо успешно отправлено!';
        } else {
            $statusMessage = 'Ошибка при отправке письма.';
        }
    } else {
        $statusMessage = 'Заполните тему письма и содержание.';
    }
}
?>
<!-- Область основного контента -->
<h2>Адрес</h2>
<address>123456 Москва, Малый Американский переулок 21</address>
<h2>Задайте вопрос</h2>

<?php if ($statusMessage !== ''): ?>
  <p><strong><?= htmlspecialchars($statusMessage, ENT_QUOTES, 'UTF-8') ?></strong></p>
<?php endif; ?>

<form method='post'>
  <label>Тема письма: </label>
  <br>
  <input name='subject' type='text' size="50">
  <br>
  <label>Содержание: </label>
  <br>
  <textarea name='body' cols="50" rows="10"></textarea>
  <br>
  <br>
  <input type='submit' value='Отправить'>
</form>
<!-- Область основного контента -->
