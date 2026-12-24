<?php
require __DIR__ . '/../db.php';
$title = 'Запись';
$errors = [];
function field($key) {
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}
$name = field('full_name');
$phone = field('phone');
$email = field('email');
$id = field('direction');
$consent = field('consent') === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!preg_match('/^[А-Яа-яЁё ]+$/uD', $name) || trim($name) === '') {
        $errors['full_name'] = 'Введите ФИО кириллицей, используя только буквы и пробелы.';
    }
    if (!preg_match('/^\+7\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $phone)) {
        $errors['phone'] = 'Введите телефон в формате +7(XXX)-XXX-XX-XX.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Проверьте адрес электронной почты.';
    }
    if (!in_array($id, array_map('strval', array_column($directions, 'id')), true)) {
        $errors['direction'] = 'Выберите направление.';
    }
    if (!$consent) {
        $errors['consent'] = 'Подтвердите согласие с политикой школы.';
    }
    if (!$errors) {
        $query = $db->prepare('INSERT INTO registrations (full_name, phone, email, direction_id, consent) VALUES (?, ?, ?, ?, 1)');
        $query->execute([trim($name), $phone, $email, $id]);
        header('Location: signup.php?success=1', true, 303);
        exit;
    }
}
require __DIR__ . '/../header.php';
?>
<main class="wrap section signup">
    <form method="post" action="signup.php" id="signup" novalidate>
        <h1>Запись на пробное занятие</h1>
        <?php if (isset($_GET['success'])): ?>
            <p role="status">Вы записаны на пробное занятие!</p>
        <?php endif ?>
        <label>ФИО
            <input name="full_name" autocomplete="name" required value="<?= htmlspecialchars($name) ?>">
        </label>
        <small id="full_name-error"><?= $errors['full_name'] ?? '' ?></small>
        <label>Телефон
            <input name="phone" type="tel" required placeholder="+7(XXX)-XXX-XX-XX" value="<?= htmlspecialchars($phone) ?>">
        </label>
        <small id="phone-error"><?= $errors['phone'] ?? '' ?></small>
        <label>Электронная почта
            <input name="email" type="email" required placeholder="name@example.com" value="<?= htmlspecialchars($email) ?>">
        </label>
        <small id="email-error"><?= $errors['email'] ?? '' ?></small>
        <label>Направление
            <select name="direction" required>
                <option value="">Выберите направление</option>
                <?php foreach ($directions as $dance): ?>
                    <option value="<?= $dance['id'] ?>" <?= $id === (string)$dance['id'] ? 'selected' : '' ?>><?= $dance['name'] ?></option>
                <?php endforeach ?>
            </select>
        </label>
        <small id="direction-error"><?= $errors['direction'] ?? '' ?></small>
        <label class="agree">
            <input type="checkbox" name="consent" value="1" required <?= $consent ? 'checked' : '' ?>>
            Согласен с политикой школы
        </label>
        <small id="consent-error"><?= $errors['consent'] ?? '' ?></small>
        <button class="button">Записаться</button>
    </form>
    <img src="media/10.jpg" alt="Групповое занятие в школе танцев">
</main>
<?php require __DIR__ . '/../footer.php'; ?>
