<?php require ROOT_PATH . '/app/Views/layout/header.php'; ?>

<section class="panel">
    <h2>Новая задача</h2>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=store" class="task-form">
        <div class="form-row">
            <label for="title">Тема:</label>
            <input
                type="text"
                id="title"
                name="title"
                value="<?= e($old['title'] ?? '') ?>"
            >
        </div>

        <div class="form-row">
            <label for="type">Тип:</label>
            <select id="type" name="type">
                <option value="">Выберите тип</option>
                <option value="Встреча" <?= selected($old['type'] ?? '', 'Встреча') ?>>Встреча</option>
                <option value="Звонок" <?= selected($old['type'] ?? '', 'Звонок') ?>>Звонок</option>
                <option value="Совещание" <?= selected($old['type'] ?? '', 'Совещание') ?>>Совещание</option>
                <option value="Дело" <?= selected($old['type'] ?? '', 'Дело') ?>>Дело</option>
            </select>
        </div>

        <div class="form-row">
            <label for="place">Место:</label>
            <input
                type="text"
                id="place"
                name="place"
                value="<?= e($old['place'] ?? '') ?>"
            >
        </div>

        <div class="form-row">
            <label for="start_datetime">Дата и время:</label>
            <input
                type="datetime-local"
                id="start_datetime"
                name="start_datetime"
                value="<?= e($old['start_datetime'] ?? '') ?>"
            >
        </div>

        <div class="form-row">
            <label for="duration_minutes">Длительность:</label>
            <select id="duration_minutes" name="duration_minutes">
                <option value="">Выберите длительность</option>
                <option value="30" <?= selected($old['duration_minutes'] ?? '', '30') ?>>30 минут</option>
                <option value="60" <?= selected($old['duration_minutes'] ?? '', '60') ?>>1 час</option>
                <option value="90" <?= selected($old['duration_minutes'] ?? '', '90') ?>>1 час 30 минут</option>
                <option value="120" <?= selected($old['duration_minutes'] ?? '', '120') ?>>2 часа</option>
                <option value="180" <?= selected($old['duration_minutes'] ?? '', '180') ?>>3 часа</option>
            </select>
        </div>

        <div class="form-row">
            <label for="comment">Комментарий:</label>
            <textarea id="comment" name="comment" rows="5"><?= e($old['comment'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit">Добавить</button>
        </div>
    </form>
</section>

<section class="panel">
    <h2>Список задач</h2>

    <form method="GET" action="index.php" class="filters">
        <span>Статус:</span>

        <select name="filter">
            <option value="current" <?= selected($filter, 'current') ?>>Текущие задачи</option>
            <option value="overdue" <?= selected($filter, 'overdue') ?>>Просроченные задачи</option>
            <option value="done" <?= selected($filter, 'done') ?>>Выполненные задачи</option>
        </select>

        <span>Дата:</span>

        <input type="date" name="date" value="<?= e($date) ?>">

        <button type="submit">Показать</button>

        <a href="index.php">сбросить</a>
    </form>

    <table class="tasks-table">
        <thead>
            <tr>
                <th>Тип</th>
                <th>Задача</th>
                <th>Место</th>
                <th>Дата и время</th>
                <th>Длительность</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tasks)): ?>
                <tr>
                    <td colspan="6" class="empty">Задачи не найдены</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?= e($task['type']) ?></td>
                    <td>
                        <a href="index.php?action=show&id=<?= e($task['id']) ?>">
                            <?= e($task['title']) ?>
                        </a>
                    </td>
                    <td><?= e($task['place'] ?: '-') ?></td>
                    <td><?= e(formatDateTime($task['start_datetime'])) ?></td>
                    <td><?= e(formatDuration($task['duration_minutes'])) ?></td>
                    <td>
                        <?php if ((int)$task['is_done'] === 1): ?>
                            Выполнена
                        <?php elseif (strtotime($task['start_datetime']) < time()): ?>
                            Просрочена
                        <?php else: ?>
                            Текущая
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php require ROOT_PATH . '/app/Views/layout/footer.php'; ?>
