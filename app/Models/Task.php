<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Task
{
    public function __construct(private PDO $pdo) {}

    public function allByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, description, due_date, status, created_at
             FROM tasks WHERE user_id = :user_id
             ORDER BY status ASC, due_date IS NULL, due_date ASC, created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function countsByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) AS total,
                    SUM(status = 'pending') AS pending,
                    SUM(status = 'completed') AS completed
             FROM tasks WHERE user_id = :user_id"
        );
        $stmt->execute(['user_id' => $userId]);
        $counts = $stmt->fetch() ?: [];
        return [
            'total' => (int) ($counts['total'] ?? 0),
            'pending' => (int) ($counts['pending'] ?? 0),
            'completed' => (int) ($counts['completed'] ?? 0),
        ];
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, description, due_date, status FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $task = $stmt->fetch();
        return $task ?: null;
    }

    public function create(int $userId, string $title, string $description, ?string $dueDate): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tasks (user_id, title, description, due_date, status)
             VALUES (:user_id, :title, :description, :due_date, 'pending')"
        );
        return $stmt->execute([
            'user_id' => $userId,
            'title' => $title,
            'description' => $description !== '' ? $description : null,
            'due_date' => $dueDate ?: null,
        ]);
    }

    public function update(int $id, int $userId, string $title, string $description, ?string $dueDate, string $status): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE tasks SET title = :title, description = :description, due_date = :due_date, status = :status
             WHERE id = :id AND user_id = :user_id'
        );
        return $stmt->execute([
            'title' => $title,
            'description' => $description !== '' ? $description : null,
            'due_date' => $dueDate ?: null,
            'status' => $status,
            'id' => $id,
            'user_id' => $userId,
        ]);
    }

    public function toggleStatus(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE tasks SET status = IF(status = 'pending', 'completed', 'pending')
             WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :user_id');
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }
}
