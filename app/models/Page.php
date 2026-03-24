<?php

require_once __DIR__ . '/../core/Model.php';

class Page extends Model
{
    public function getAllByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM pages WHERE user_id = ? ORDER BY id DESC');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $pageId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM pages WHERE id = ?');
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $page = $stmt->get_result()->fetch_assoc();
        return $page ?: null;
    }

    public function getByIdForUser(int $pageId, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM pages WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $pageId, $userId);
        $stmt->execute();
        $page = $stmt->get_result()->fetch_assoc();
        return $page ?: null;
    }
}

