<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class TaskController {
    public function index(): array {
        $stmt = Database::pdo()->query('SELECT id, title, is_done, created_at, updated_at FROM tasks ORDER BY id DESC');
        return ['data' => $stmt->fetchAll()];
    }

    public function store(): array {
        $body = read_json_body();
        $title = trim((string)($body['title'] ?? ''));
        if ($title === '' || strlen($title) > 255) {
            http_response_code(422);
            return ['error' => 'Validation failed', 'details' => ['title' => 'Title is required (1-255 chars).']];
        }

        $stmt = Database::pdo()->prepare('INSERT INTO tasks (title) VALUES (:title)');
        $stmt->execute(['title' => $title]);

        return ['message' => 'Created', 'id' => (int)Database::pdo()->lastInsertId()];
    }

    public function update(string $id): array {
        $taskId = (int)$id;
        $body = read_json_body();

        $fields = [];
        $params = ['id' => $taskId];

        if (array_key_exists('title', $body)) {
            $title = trim((string)$body['title']);
            if ($title === '' || strlen($title) > 255) {
                http_response_code(422);
                return ['error' => 'Validation failed', 'details' => ['title' => 'Title is required (1-255 chars).']];
            }
            $fields[] = 'title = :title';
            $params['title'] = $title;
        }

        if (array_key_exists('is_done', $body)) {
            $isDone = (int)!!$body['is_done'];
            $fields[] = 'is_done = :is_done';
            $params['is_done'] = $isDone;
        }

        if (!$fields) {
            http_response_code(422);
            return ['error' => 'No updatable fields provided'];
        }

        $sql = 'UPDATE tasks SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);

        return ['message' => 'Updated', 'id' => $taskId];
    }

    public function destroy(string $id): array {
        $taskId = (int)$id;
        $stmt = Database::pdo()->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute(['id' => $taskId]);
        return ['message' => 'Deleted', 'id' => $taskId];
    }
}
