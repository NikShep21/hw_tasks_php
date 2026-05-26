<?php

class Task
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getFiltered($filter, $date, $period)
    {
        $sql = 'SELECT * FROM tasks';
        $where = [];
        $params = [];

        if ($filter === 'done') {
            $where[] = 'is_done = 1';
        } elseif ($filter === 'overdue') {
            $where[] = 'start_datetime < NOW()';
            $where[] = 'is_done = 0';
        } else {
            $where[] = 'start_datetime >= NOW()';
            $where[] = 'is_done = 0';
        }

        if (!empty($date)) {
            $where[] = 'DATE(start_datetime) = :date';
            $params[':date'] = $date;
        } elseif ($period === 'today') {
            $where[] = 'DATE(start_datetime) = CURDATE()';
        } elseif ($period === 'tomorrow') {
            $where[] = 'DATE(start_datetime) = DATE_ADD(CURDATE(), INTERVAL 1 DAY)';
        } elseif ($period === 'this_week') {
            $where[] = 'YEARWEEK(start_datetime, 1) = YEARWEEK(CURDATE(), 1)';
        } elseif ($period === 'next_week') {
            $where[] = 'YEARWEEK(start_datetime, 1) = YEARWEEK(DATE_ADD(CURDATE(), INTERVAL 1 WEEK), 1)';
        }

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY start_datetime ASC';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function findById($id)
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM tasks WHERE id = :id LIMIT 1'
        );

        $statement->execute([
            ':id' => $id
        ]);

        return $statement->fetch();
    }

    public function create($data)
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO tasks
            (title, type, place, start_datetime, duration_minutes, comment)
            VALUES
            (:title, :type, :place, :start_datetime, :duration_minutes, :comment)'
        );

        $statement->execute([
            ':title' => $data['title'],
            ':type' => $data['type'],
            ':place' => $data['place'],
            ':start_datetime' => $this->prepareDateTime($data['start_datetime']),
            ':duration_minutes' => $data['duration_minutes'],
            ':comment' => $data['comment']
        ]);
    }

    public function update($id, $data)
    {
        $statement = $this->pdo->prepare(
            'UPDATE tasks
            SET
                title = :title,
                type = :type,
                place = :place,
                start_datetime = :start_datetime,
                duration_minutes = :duration_minutes,
                comment = :comment,
                is_done = :is_done
            WHERE id = :id'
        );

        $statement->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':type' => $data['type'],
            ':place' => $data['place'],
            ':start_datetime' => $this->prepareDateTime($data['start_datetime']),
            ':duration_minutes' => $data['duration_minutes'],
            ':comment' => $data['comment'],
            ':is_done' => isset($data['is_done']) ? 1 : 0
        ]);
    }

    public function markDone($id)
    {
        $statement = $this->pdo->prepare(
            'UPDATE tasks SET is_done = 1 WHERE id = :id'
        );

        $statement->execute([
            ':id' => $id
        ]);
    }

    private function prepareDateTime($datetime)
    {
        return str_replace('T', ' ', $datetime);
    }
}
