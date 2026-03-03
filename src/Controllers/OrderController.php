<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class OrderController {

    public function index(): array {
        $sql = "SELECT 
                    o.id, o.order_number, o.status, o.total_cents, o.currency, o.created_at, o.updated_at,
                    c.id AS customer_id, c.full_name, c.email
                FROM orders o
                JOIN customers c ON c.id = o.customer_id
                ORDER BY o.id DESC";
        $stmt = Database::pdo()->query($sql);
        return ['data' => $stmt->fetchAll()];
    }

    public function store(): array {
        $body = read_json_body();

        $customerId = (int)($body['customer_id'] ?? 0);
        $totalCents = (int)($body['total_cents'] ?? 0);
        $currency = strtoupper(trim((string)($body['currency'] ?? 'CAD')));

        $errors = [];
        if ($customerId <= 0) $errors['customer_id'] = 'Required (existing customer id).';
        if ($totalCents < 0) $errors['total_cents'] = 'Must be >= 0.';
        if (!preg_match('/^[A-Z]{3}$/', $currency)) $errors['currency'] = 'Must be a 3-letter currency code.';
        if ($errors) { http_response_code(422); return ['error'=>'Validation failed','details'=>$errors]; }

        // Ensure customer exists
        $check = Database::pdo()->prepare("SELECT id FROM customers WHERE id = :id");
        $check->execute(['id'=>$customerId]);
        if (!$check->fetch()) {
            http_response_code(404);
            return ['error' => 'Customer not found'];
        }

        // Generate an order number (simple + unique-ish)
        $orderNumber = 'ORD-' . date('Ymd') . '-' . substr(bin2hex(random_bytes(4)), 0, 8);

        $stmt = Database::pdo()->prepare(
            "INSERT INTO orders (customer_id, order_number, total_cents, currency) 
             VALUES (:cid, :on, :t, :cur)"
        );
        $stmt->execute([
            'cid'=>$customerId,
            'on'=>$orderNumber,
            't'=>$totalCents,
            'cur'=>$currency
        ]);

        return ['message'=>'Created','id'=>(int)Database::pdo()->lastInsertId(),'order_number'=>$orderNumber];
    }

    public function updateStatus(string $id): array {
        $orderId = (int)$id;
        $body = read_json_body();
        $status = strtolower(trim((string)($body['status'] ?? '')));

        $allowed = ['pending','paid','shipped','cancelled'];
        if (!in_array($status, $allowed, true)) {
            http_response_code(422);
            return ['error'=>'Validation failed','details'=>['status'=>'Must be one of: '.implode(', ', $allowed)]];
        }

        $stmt = Database::pdo()->prepare("UPDATE orders SET status = :s WHERE id = :id");
        $stmt->execute(['s'=>$status, 'id'=>$orderId]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            return ['error'=>'Order not found'];
        }

        return ['message'=>'Updated','id'=>$orderId,'status'=>$status];
    }
}