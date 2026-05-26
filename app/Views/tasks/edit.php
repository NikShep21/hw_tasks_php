<?php require ROOT_PATH . '/app/Views/layout/header.php'; ?>

<section class="panel">
    <div class="top-line">
        <h2>Редактирование задачи</h2>
        <a href="index.php?action=show&id=<?= e($task['id']) ?>">Назад к карточке</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=update" class="task-form">
        <input type="hidden" name="id" value="<?= e($task['id']) ?>">

        <div class="form-row">
            <label for="title">Тема:</label>
            <input
                type="text"
                id="title"
                name="title"
                value="<?= e($task['title']) ?>"
            >
        </div>

        <div class="form-row">
            <label for="type">Тип:</label>
            <select id="type" name="type">
                <option value="">Выберите тип</option>
                <option value="Встреча" <?= selected($task['type'], 'Встреча') ?>>Встреча</option>
                <option value="Звонок" <?= selected($task['type'], 'Звонок') ?>>Звонок</option>
                <option value="Совещание" <?= selected($task['type'], 'Совещание') ?>>Совещание</option>
                <option value="Дело" <?= selected($task['type'], 'Дело') ?>>Дело</option>
            </select>
        </div>

        <div class="form-row">
            <label for="place">Место:</label>
            <input
                type="text"
                id="place"
                name="place"
                value="<?= e($task['place']) ?>"
            >
        </div>

        <div class="form-row">
            <label for="start_datetime">Дата и время:</label>
            <input
                type="datetime-local"
                id="start_datetime"
                name="start_datetime"
                value="<?= e(strpos($task['start_datetime'], 'T') !== false ? $task['start_datetime'] : datetimeLocalValue($task['start_datetime'])) ?>"
            >
        </div>

        <div class="form-row">
            <label for="duration_minutes">Длительность:</label>
            <select id="duration_minutes" name="duration_minutes">
                <option value="">Выберите длительность</option>
                <option value="30" <?= selected((string)$task['duration_minutes'], '30') ?>>30 минут</option>
                <option value="60" <?= selected((string)$task['duration_minutes'], '60') ?>>1 час</option>
                <option value="90" <?= selected((string)$task['duration_minutes'], '90') ?>>1 час 30 минут</option>
                <option value="120" <?= selected((string)$task['duration_minutes'], '120') ?>>2 часа</option>
                <option value="180" <?= selected((string)$task['duration_minutes'], '180') ?>>3 часа</option>
            </select>
        </div>

        <div class="form-row">
            <label for="comment">Комментарий:</label>
            <textarea id="comment" name="comment" rows="5"><?= e($task['comment']) ?></textarea>
        </div>

        <div class="form-row checkbox-row">
            <label></label>
            <div>
                <input
                    type="checkbox"
                    id="is_done"
                    name="is_done"
                    value="1"
                    <?= checked($task['is_done']) ?>
                >
                <label for="is_done">Задача выполнена</label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Сохранить</button>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layout/footer.php'; ?>
