<?php
declare(strict_types=1);
?>

<h2>Адрес</h2>
<address>123456 Москва, Малый Американский переулок 21</address>
<h2>Задайте вопрос</h2>
<form method="post">
    <label>Тема письма: </label>
    <br>
    <input name="subject" type="text" size="50">
    <br>
    <label>Содержание: </label>
    <br>
    <textarea name="body" cols="50" rows="10"></textarea>
    <br>
    <br>
    <input type="submit" value="Отправить">
</form>