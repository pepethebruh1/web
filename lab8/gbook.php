<?php
declare(strict_types=1);

/* ЗАДАНИЕ 1
- Создайте файл config.php и определите в нём константы DB_NAME, DB_USER, DB_PASSWORD, DB_HOST, DB_CHARSET
- С помощью require_once подключите config.php
- Подключитесь к серверу MySQL, выберите базу данных
- Установите кодировку по умолчанию для текущего соединения
- Проверьте, была ли корректным образом отправлена форма
- Если она была отправлена: отфильтруйте полученные данные
  с помощью функций trim(), htmlspecialchars() и mysqli_real_escape_string(),
  сформируйте SQL-оператор на вставку данных в таблицу msgs и выполните его с помощью функции mysqli_query().
  После этого с помощью функции header() выполните перезапрос страницы,
  чтобы избавиться от информации, переданной через форму
*/

if (file_exists(__DIR__ . '/config.php')) {
	require_once __DIR__ . '/config.php';
} else {
	require_once __DIR__ . '/config-sample.php';
}

$dbError = null;
mysqli_report(MYSQLI_REPORT_OFF);
$link = @mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if (!$link) {
	$dbError = 'Ошибка подключения к базе данных: ' . mysqli_connect_error();
} else {
	mysqli_set_charset($link, DB_CHARSET);

	// Добавление записи (POST)
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$name = trim((string)($_POST['name'] ?? ''));
		$email = trim((string)($_POST['email'] ?? ''));
		$msg = trim((string)($_POST['msg'] ?? ''));

		if ($name !== '' && $email !== '' && $msg !== '') {
			$name = mysqli_real_escape_string($link, htmlspecialchars($name, ENT_QUOTES, 'UTF-8'));
			$email = mysqli_real_escape_string($link, htmlspecialchars($email, ENT_QUOTES, 'UTF-8'));
			$msg = mysqli_real_escape_string($link, htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'));

			$sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
			mysqli_query($link, $sql);
		}

		header('Location: ' . $_SERVER['PHP_SELF']);
		exit;
	}

	/*
	ЗАДАНИЕ 3
	- Проверьте, был ли запрос методом GET на удаление записи
	- Если он был: отфильтруйте полученные данные,
	  сформируйте SQL-оператор на удаление записи и выполните его.
	  После этого выполните перезапрос страницы, чтобы избавиться от информации, переданной методом GET
	*/
	if (isset($_GET['del'])) {
		$delId = abs((int)$_GET['del']);
		if ($delId > 0) {
			$sql = "DELETE FROM msgs WHERE id = $delId";
			mysqli_query($link, $sql);
		}

		header('Location: ' . $_SERVER['PHP_SELF']);
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>

<h1>Гостевая книга</h1>

<?php if ($dbError !== null): ?>
	<p style="color: red;"><?=htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8')?></p>
<?php endif; ?>

<form action="<?=htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8')?>" method="post">
	<p>
		<label for="name">Ваше имя:</label><br>
		<input type="text" name="name" id="name" size="40" required>
	</p>
	<p>
		<label for="email">Ваш E-mail:</label><br>
		<input type="email" name="email" id="email" size="40" required>
	</p>
	<p>
		<label for="msg">Сообщение:</label><br>
		<textarea name="msg" id="msg" cols="50" rows="5" required></textarea>
	</p>
	<p>
		<input type="submit" value="Добавить!">
	</p>
</form>

<hr>

<?php
/*
ЗАДАНИЕ 2
- Сформируйте SQL-оператор на выборку всех данных из таблицы
  msgs в обратном порядке и выполните его. Результат выборки
  сохраните в переменной.
- Закройте соединение с БД
- С помощью функции mysqli_num_rows() получите количество рядов результата выборки и выведите его на экран
- В цикле функцией mysqli_fetch_assoc() получите очередной ряд результата выборки в виде ассоциативного массива.
  Таким образом, используя этот цикл, выведите на экран все сообщения, а также информацию
  об авторе каждого сообщения. После каждого сообщения сформируйте ссылку для удаления этой
  записи. Информацию об идентификаторе удаляемого сообщения передавайте методом GET.
  Для каждой ссылки добавьте в обработчик onclick запрос на подверждение удаления записи.
*/
if ($link) {
	$sql = 'SELECT id, name, email, msg FROM msgs ORDER BY id DESC';
	$res = mysqli_query($link, $sql);
	mysqli_close($link);

	if ($res !== false) {
		$totalMsgs = mysqli_num_rows($res);
		echo "<p>Всего сообщений: $totalMsgs</p>\n";

		while ($row = mysqli_fetch_assoc($res)) {
			$id = (int)$row['id'];
			$authorName = (string)$row['name'];
			$authorEmail = (string)$row['email'];
			$messageText = nl2br((string)$row['msg']);
			$selfUrl = htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8');

			echo "<p>\n";
			echo "\t<a href=\"mailto:$authorEmail\">$authorName</a><br>\n";
			echo "\t$messageText<br>\n";
			echo "\t<a href=\"$selfUrl?del=$id\" onclick=\"return confirm('Вы уверены, что хотите удалить запись?');\">Удалить</a>\n";
			echo "</p>\n<hr>\n";
		}
		mysqli_free_result($res);
	}
}
?>

</body>
</html>