<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Database.php';

class PromotionController extends Controller
{
    public function create()
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();
        $db = Database::connect();

        $pageId = $this->asPositiveInt($_POST['page_id'] ?? null);
        $name = trim((string) ($_POST['name'] ?? ''));
        $start = trim((string) ($_POST['start_date'] ?? ''));
        $end = trim((string) ($_POST['end_date'] ?? ''));

        $this->validatePromotionPayload($name, $start, $end);
        $this->assertPageOwner($db, $pageId, $userId);

        $image = $this->storePromotionImage($_FILES['image'] ?? null);

        $stmt = $db->prepare('INSERT INTO promotions (page_id, name, image, start_date, end_date) VALUES (?,?,?,?,?)');
        $stmt->bind_param('issss', $pageId, $name, $image, $start, $end);
        $stmt->execute();

        $this->redirect('/page_adm/' . $pageId);
    }

    public function update()
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();
        $db = Database::connect();

        $promotionId = $this->asPositiveInt($_POST['id'] ?? null);
        $name = trim((string) ($_POST['name'] ?? ''));
        $start = trim((string) ($_POST['start_date'] ?? ''));
        $end = trim((string) ($_POST['end_date'] ?? ''));

        $this->validatePromotionPayload($name, $start, $end);

        $promotion = $this->findOwnedPromotion($db, $promotionId, $userId);
        if (!$promotion) {
            $this->abort(404, 'Promocao nao encontrada.');
        }

        $newImage = $this->storePromotionImage($_FILES['image'] ?? null);
        if ($newImage) {
            $stmt = $db->prepare(
                'UPDATE promotions SET name = ?, image = ?, start_date = ?, end_date = ? WHERE id = ?'
            );
            $stmt->bind_param('ssssi', $name, $newImage, $start, $end, $promotionId);
            $stmt->execute();

            $this->deletePromotionImage((string) ($promotion['image'] ?? ''));
        } else {
            $stmt = $db->prepare('UPDATE promotions SET name = ?, start_date = ?, end_date = ? WHERE id = ?');
            $stmt->bind_param('sssi', $name, $start, $end, $promotionId);
            $stmt->execute();
        }

        $this->redirect('/page_adm/' . (int) $promotion['page_id']);
    }

    public function delete($id)
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();
        $db = Database::connect();

        $promotionId = $this->asPositiveInt($id);
        $promotion = $this->findOwnedPromotion($db, $promotionId, $userId);
        if (!$promotion) {
            $this->abort(404, 'Promocao nao encontrada.');
        }

        $stmt = $db->prepare('DELETE FROM promotions WHERE id = ?');
        $stmt->bind_param('i', $promotionId);
        $stmt->execute();

        $this->deletePromotionImage((string) ($promotion['image'] ?? ''));
        $this->redirect('/page_adm/' . (int) $promotion['page_id']);
    }

    private function validatePromotionPayload(string $name, string $start, string $end): void
    {
        if ($name === '' || $this->strLength($name) > 120) {
            $this->abort(422, 'Nome da promocao invalido.');
        }

        $startDate = DateTime::createFromFormat('Y-m-d', $start);
        $endDate = DateTime::createFromFormat('Y-m-d', $end);
        $startIsValid = $startDate && $startDate->format('Y-m-d') === $start;
        $endIsValid = $endDate && $endDate->format('Y-m-d') === $end;
        if (!$startIsValid || !$endIsValid) {
            $this->abort(422, 'Datas da promocao invalidas.');
        }
        if ($startDate > $endDate) {
            $this->abort(422, 'A data final deve ser maior ou igual a inicial.');
        }
    }

    private function assertPageOwner(mysqli $db, int $pageId, int $userId): void
    {
        $stmt = $db->prepare('SELECT id FROM pages WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $pageId, $userId);
        $stmt->execute();
        if (!$stmt->get_result()->fetch_assoc()) {
            $this->abort(404, 'Pagina nao encontrada.');
        }
    }

    private function findOwnedPromotion(mysqli $db, int $promotionId, int $userId): ?array
    {
        $stmt = $db->prepare(
            'SELECT promotions.id, promotions.page_id, promotions.image
             FROM promotions
             INNER JOIN pages ON pages.id = promotions.page_id
             WHERE promotions.id = ? AND pages.user_id = ?'
        );
        $stmt->bind_param('ii', $promotionId, $userId);
        $stmt->execute();
        $promotion = $stmt->get_result()->fetch_assoc();
        return $promotion ?: null;
    }

    private function storePromotionImage(?array $file): ?string
    {
        if (!$file || empty($file['name'])) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $this->abort(422, 'Falha no upload da imagem.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > 5 * 1024 * 1024) {
            $this->abort(422, 'Imagem deve ter ate 5MB.');
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpName)) {
            $this->abort(422, 'Arquivo de upload invalido.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $tmpName) : false;
        if ($finfo) {
            finfo_close($finfo);
        }

        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];

        if (!isset($allowedMimes[$mime])) {
            $this->abort(422, 'Formato de imagem nao permitido.');
        }

        $uploadDir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            $this->abort(500, 'Nao foi possivel preparar pasta de upload.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
        $target = $uploadDir . $filename;
        if (!move_uploaded_file($tmpName, $target)) {
            $this->abort(500, 'Nao foi possivel salvar a imagem.');
        }

        return $filename;
    }

    private function deletePromotionImage(string $image): void
    {
        $basename = basename($image);
        if ($basename === '') {
            return;
        }

        $path = __DIR__ . '/../../public/uploads/' . $basename;
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private function asPositiveInt($value): int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            $this->abort(400, 'Parametro invalido.');
        }
        return (int) $id;
    }

    private function strLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }
}
