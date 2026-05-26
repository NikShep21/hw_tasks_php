<?php require ROOT_PATH . '/app/Views/layout/header.php'; ?>

<section class="panel">
    <div class="top-line">
        <h2>Карточка задачи</h2>
        <a href="index.php">Назад к списку</a>
    </div>

    <div class="task-card">
        <p>
            <strong>Тема:</strong>
            <?= e($task['title']) ?>
        </p>

        <p>
            <strong>Тип:</strong>
            <?= e($task['type']) ?>
        </p>

        <p>
            <strong>Место:</strong>
            <?= e($task['place'] ?: '-') ?>
        </p>

        <p>
            <strong>Дата и время:</strong>
            <?= e(formatDateTime($task['start_datetime'])) ?>
        </p>

        <p>
            <strong>Длительность:</strong>
            <?= e(formatDuration($task['duration_minutes'])) ?>
        </p>

        <p>
            <strong>Комментарий:</strong>
            <?= nl2br(e($task['comment'] ?: '-')) ?>
        </p>

        <p>
            <strong>Статус:</strong>
            <?php if ((int)$task['is_done'] === 1): ?>
                Выполнена
            <?php elseif (strtotime($task['start_datetime']) < time()): ?>
                Просрочена
            <?php else: ?>
                Текущая
            <?php endif; ?>
        </p>
    </div>

    <div class="actions">
        <a class="button-link" href="index.php?action=edit&id=<?= e($task['id']) ?>">
            Редактировать
        </a>

        <?php if ((int)$task['is_done'] !== 1): ?>
            <form method="POST" action="index.php?action=done" class="inline-form">
                <input type="hidden" name="id" value="<?= e($task['id']) ?>">
                <button type="submit">Отметить выполненной</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layout/footer.php'; ?>
