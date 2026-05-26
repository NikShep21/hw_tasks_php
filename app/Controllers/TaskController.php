<?php

class TaskController
{
    private $taskModel;

    public function __construct($pdo)
    {
        $this->taskModel = new Task($pdo);
    }

    public function index($errors = [], $old = [])
    {
        $filter = $_GET['filter'] ?? 'current';
        $date = $_GET['date'] ?? '';
        $period = '';

        $tasks = $this->taskModel->getFiltered($filter, $date, $period);

        require ROOT_PATH . '/app/Views/tasks/index.php';
    }

    public function store()
    {
        $data = $this->getFormData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $old = $data;
            $this->index($errors, $old);
            return;
        }

        $this->taskModel->create($data);

        header('Location: index.php');
        exit;
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $task = $this->taskModel->findById($id);

        if (!$task) {
            header('Location: index.php');
            exit;
        }

        require ROOT_PATH . '/app/Views/tasks/show.php';
    }

    public function edit($errors = [], $old = [])
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $task = $this->taskModel->findById($id);

        if (!$task) {
            header('Location: index.php');
            exit;
        }

        if (!empty($old)) {
            $task = array_merge($task, $old);
        }

        require ROOT_PATH . '/app/Views/tasks/edit.php';
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $data = $this->getFormData();
        $data['is_done'] = $_POST['is_done'] ?? 0;

        $errors = $this->validate($data);

        if (!empty($errors)) {
            $_GET['id'] = $id;
            $this->edit($errors, $data);
            return;
        }

        $this->taskModel->update($id, $data);

        header('Location: index.php?action=show&id=' . $id);
        exit;
    }

    public function done()
    {
        $id = $_POST['id'] ?? null;

        if ($id) {
            $this->taskModel->markDone($id);
        }

        header('Location: index.php');
        exit;
    }

    private function getFormData()
    {
        return [
            'title' => trim($_POST['title'] ?? ''),
            'type' => $_POST['type'] ?? '',
            'place' => trim($_POST['place'] ?? ''),
            'start_datetime' => $_POST['start_datetime'] ?? '',
            'duration_minutes' => $_POST['duration_minutes'] ?? '',
            'comment' => trim($_POST['comment'] ?? '')
        ];
    }

    private function validate($data)
    {
        $errors = [];

        if ($data['title'] === '') {
            $errors[] = 'Введите тему задачи.';
        }

        if ($data['type'] === '') {
            $errors[] = 'Выберите тип задачи.';
        }

        if ($data['start_datetime'] === '') {
            $errors[] = 'Укажите дату и время.';
        }

        if ($data['duration_minutes'] === '') {
            $errors[] = 'Выберите длительность.';
        }

        return $errors;
    }
}
