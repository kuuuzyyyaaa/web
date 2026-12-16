<?php
declare(strict_types=1);

$to = 'kirillkuzn20052005@gmail.com';
$subject = '';
$body = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectInput = $_POST['subject'] ?? '';
    $bodyInput = $_POST['body'] ?? '';

    if (is_string($subjectInput) && is_string($bodyInput)) {
        $subject = trim(str_replace(["\r", "\n"], ' ', strip_tags($subjectInput)));
        $body = trim(strip_tags($bodyInput));
    }

    if ($subject === '' || $body === '') {
        $message = 'Заполните тему и содержание письма.';
    } elseif (filter_var($to, FILTER_VALIDATE_EMAIL) === false) {
        $message = 'Укажите рабочий e-mail получателя в файле contact.php.';
    } else {
        $encodedSubject = @iconv_mime_encode('Subject', $subject, [
            'input-charset' => 'UTF-8',
            'output-charset' => 'UTF-8',
            'scheme' => 'B',
        ]);
        $headers = [
            'From' => 'admin@center.ogu',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'quoted-printable',
        ];

        if ($encodedSubject === false) {
            $message = 'Не удалось обработать тему письма.';
        } elseif (@mail($to, substr($encodedSubject, strlen('Subject: ')), quoted_printable_encode($body), $headers)) {
            $message = 'Письмо передано почтовому серверу.';
            $subject = '';
            $body = '';
        } else {
            $message = 'Не удалось отправить письмо. Проверьте настройки почты на сервере.';
        }
    }
}
?>
<!-- Область основного контента -->
<h2>Адрес</h2>
<address>123456 Москва, Малый Американский переулок 21</address>
<h2>Задайте вопрос</h2>
<?php if ($message !== ''): ?>
  <p role="status"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>
<form method="post">
  <label for="subject">Тема письма:</label>
  <br>
  <input id="subject" name="subject" type="text" size="50" value="<?= htmlspecialchars($subject) ?>" required>
  <br>
  <label for="body">Содержание:</label>
  <br>
  <textarea id="body" name="body" cols="50" rows="10" required><?= htmlspecialchars($body) ?></textarea>
  <br>
  <br>
  <input type="submit" value="Отправить">
</form>
