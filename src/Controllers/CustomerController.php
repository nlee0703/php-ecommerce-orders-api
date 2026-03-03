<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class CustomerController {
    public function index(): array {
        $stmt = Database::pdo()->query("SELECT id, full_name, email, created_at FROM customers ORDER BY id DESC");
        return ['data' => $stmt->fetchAll()];
    }

    public function store(): array {
        $body = read_json_body();
        $name = trim((string)($body['full_name'] ?? ''));
        $email = trim((string)($body['email'] ?? ''));

        $errors = [];
        if ($name === '' || strlen($name) > 120) $errors['full_name'] = 'Required (1-120 chars).';
        if ($email === '' || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Valid email required.';
        if ($errors) { http_response_code(422); return ['error'=>'Validation failed','details'=>$errors]; }

        try {
            $stmt = Database::pdo()->prepare("INSERT INTO customers (full_name, email) VALUES (:n, :e)");
            $stmt->execute(['n'=>$name, 'e'=>$email]);
        } catch (\PDOException $e) {
            http_response_code(409);
            return ['error' => 'Email already exists'];
        }

        return ['message'=>'Created','id'=>(int)Database::pdo()->lastInsertId()];
    }
}