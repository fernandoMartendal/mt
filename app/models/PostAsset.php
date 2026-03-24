<?php

require_once __DIR__ . '/../core/Model.php';

class PostAsset extends Model
{
    public function getBackgroundsByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nome, imagem
             FROM post_backgrounds
             WHERE user_id = ?
             ORDER BY created_at DESC, id DESC'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getProductsByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nome, imagem
             FROM post_products
             WHERE user_id = ?
             ORDER BY created_at DESC, id DESC'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function createBackground(int $userId, string $name, string $image): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO post_backgrounds (user_id, nome, imagem) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('iss', $userId, $name, $image);
        $stmt->execute();
    }

    public function createProduct(int $userId, string $name, string $image): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO post_products (user_id, nome, imagem) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('iss', $userId, $name, $image);
        $stmt->execute();
    }
}

