<?php
declare(strict_types=1);

$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = filter_input(INPUT_POST, 'num1', FILTER_VALIDATE_FLOAT);
    $num2 = filter_input(INPUT_POST, 'num2', FILTER_VALIDATE_FLOAT);
    $operator = $_POST['operator'] ?? '';

    if ($num1 === false || $num1 === null || $num2 === false || $num2 === null) {
        $error = 'Введите корректные числа.';
    } elseif (!in_array($operator, ['+', '-', '*', '/'], true)) {
        $error = 'Неизвестный оператор.';
    } else {
        switch ($operator) {
            case '+':
                $result = $num1 + $num2;
                break;
            case '-':
                $result = $num1 - $num2;
                break;
            case '*':
                $result = $num1 * $num2;
                break;
            case '/':
                if ($num2 == 0) {
                    $error = 'На ноль делить нельзя.';
                } else {
                    $result = $num1 / $num2;
                }
                break;
        }
    }
}

if ($error !== null) {
    echo '<p>' . htmlspecialchars($error) . '</p>';
} elseif ($result !== null) {
    echo '<p>' . htmlspecialchars("{$num1} {$operator} {$num2} = {$result}") . '</p>';
}
?>

<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="post">

    <p><label for="num1">Число 1</label><br>
    <input type="number" step="any" name="num1" id="num1" required></p>

    <p><label for="operator">Оператор</label><br>
    <select name="operator" id="operator">
        <option value="+" selected>+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select></p>

    <p><label for="num2">Число 2</label><br>
    <input type="number" step="any" name="num2" id="num2" required></p>

    <button type="submit">Считать!</button>

</form>