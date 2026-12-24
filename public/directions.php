<?php
require __DIR__ . '/../db.php';
$title = 'Направления';
require __DIR__ . '/../header.php';
?>
<main class="wrap section">
    <h1>Направления</h1>
    <div class="courses">
        <?php foreach ($directions as $dance): ?>
            <article>
                <img src="media/<?= $dance['image'] ?>" alt="<?= $dance['name'] ?>">
                <h3><?= $dance['name'] ?></h3>
                <b>от <?= $dance['price_from'] ?> руб. за занятие</b>
                <p><?= $dance['description'] ?></p>
            </article>
        <?php endforeach ?>
    </div>
    <section id="calculator">
        <h2>Абонемент на месяц</h2>
        <div class="fields">
            <label>Направление
                <select id="dance">
                    <?php foreach ($directions as $dance): ?>
                        <option data-beginner="<?= $dance['beginner'] ?>" data-basic="<?= $dance['basic'] ?>" data-advanced="<?= $dance['advanced'] ?>"><?= $dance['name'] ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <label>Количество занятий
                <select id="count">
                    <?php for ($i = 6; $i <= 14; $i++): ?>
                        <option><?= $i ?></option>
                    <?php endfor ?>
                </select>
            </label>
            <label>Уровень подготовки
                <select id="level">
                    <option value="beginner">Начальный</option>
                    <option value="basic">Базовый</option>
                    <option value="advanced">Продвинутый</option>
                </select>
            </label>
        </div>
        <p id="hint"></p>
        <strong>Примерная стоимость - <output id="total"></output></strong>
    </section>
</main>
<?php require __DIR__ . '/../footer.php'; ?>
