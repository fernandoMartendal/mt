<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Database.php';

class PageController extends Controller
{
    public function create()
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();

        $db = Database::connect();
        $payload = $this->validatePagePayload($_POST);
        $buttons = $this->validateCreateButtons($_POST);

        $db->begin_transaction();

        try {
            $stmt = $db->prepare(
                'INSERT INTO pages (user_id, title, whatsapp_number, whatsapp_message, instagram) VALUES (?,?,?,?,?)'
            );
            $stmt->bind_param(
                'issss',
                $userId,
                $payload['title'],
                $payload['whatsapp_number'],
                $payload['whatsapp_message'],
                $payload['instagram']
            );
            $stmt->execute();
            $pageId = (int) $db->insert_id;

            $order = 1;
            foreach ($buttons as $button) {
                $stmt = $db->prepare(
                    'INSERT INTO buttons (page_id, button_name, button_link, button_order) VALUES (?,?,?,?)'
                );
                $stmt->bind_param('issi', $pageId, $button['name'], $button['link'], $order);
                $stmt->execute();
                $order++;
            }

            $stmt = $db->prepare('INSERT INTO settings (page_id, facebook_pixel, google_tag) VALUES (?,?,?)');
            $stmt->bind_param('iss', $pageId, $payload['facebook_pixel'], $payload['google_tag']);
            $stmt->execute();

            $db->commit();
        } catch (Throwable $exception) {
            $db->rollback();
            error_log('Page create failed: ' . $exception->getMessage());
            $this->abort(500, 'Nao foi possivel criar a pagina.');
        }

        $this->redirect('/dashboard');
    }

    public function show($id)
    {
        $pageId = $this->asPositiveInt($id);
        $this->startSession();
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM pages WHERE id = ?');
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $page = $stmt->get_result()->fetch_assoc();
        if (!$page) {
            $this->abort(404, 'Pagina nao encontrada.');
        }

        $stmt = $db->prepare('SELECT * FROM buttons WHERE page_id = ? ORDER BY button_order ASC, id ASC');
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $buttons = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt = $db->prepare('SELECT * FROM settings WHERE page_id = ?');
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $settings = $stmt->get_result()->fetch_assoc() ?: [];

        $stmt = $db->prepare(
            'SELECT * FROM promotions WHERE page_id = ? AND start_date <= CURDATE() AND end_date >= CURDATE() ORDER BY start_date ASC'
        );
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $promotions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        if (!isset($_SESSION['visited_page_' . $pageId])) {
            $stmt = $db->prepare("INSERT INTO clicks (page_id, click_type) VALUES (?, 'visit')");
            $stmt->bind_param('i', $pageId);
            $stmt->execute();
            $_SESSION['visited_page_' . $pageId] = true;
        }

        $page['instagram'] = normalize_external_url($page['instagram'] ?? '') ?? '';
        $page['whatsapp_number'] = $this->normalizeWhatsappForStorage($page['whatsapp_number'] ?? '');

        foreach ($buttons as &$button) {
            $button['button_link'] = normalize_external_url($button['button_link'] ?? '') ?? '#';
        }
        unset($button);

        foreach ($promotions as &$promotion) {
            $promotion['image'] = basename((string) ($promotion['image'] ?? ''));
        }
        unset($promotion);

        $this->view('pages/view', [
            'page' => $page,
            'buttons' => $buttons,
            'settings' => $settings,
            'promotions' => $promotions,
        ], false);
    }

    public function clickWhatsapp($id)
    {
        $this->requirePost();
        $pageId = $this->asPositiveInt($id);
        $db = Database::connect();

        $stmt = $db->prepare('SELECT id FROM pages WHERE id = ?');
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        if (!$stmt->get_result()->fetch_assoc()) {
            $this->abort(404, 'Pagina nao encontrada.');
        }

        $stmt = $db->prepare("INSERT INTO clicks (page_id, click_type) VALUES (?, 'whatsapp')");
        $stmt->bind_param('i', $pageId);
        $stmt->execute();

        http_response_code(204);
    }

    public function clickButton($buttonId)
    {
        $this->requirePost();
        $buttonId = $this->asPositiveInt($buttonId);
        $db = Database::connect();

        $stmt = $db->prepare('SELECT page_id FROM buttons WHERE id = ?');
        $stmt->bind_param('i', $buttonId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if (!$result) {
            $this->abort(404, 'Botao nao encontrado.');
        }

        $pageId = (int) $result['page_id'];
        $stmt = $db->prepare("INSERT INTO clicks (page_id, button_id, click_type) VALUES (?, ?, 'button')");
        $stmt->bind_param('ii', $pageId, $buttonId);
        $stmt->execute();

        http_response_code(204);
    }

    public function admin($id)
    {
        $userId = $this->requireAuth();
        $pageId = $this->asPositiveInt($id);
        $db = Database::connect();

        $page = $this->findOwnedPage($db, $pageId, $userId);
        if (!$page) {
            $this->abort(404, 'Pagina nao encontrada.');
        }

        $stmt = $db->prepare('SELECT * FROM buttons WHERE page_id = ? ORDER BY button_order ASC, id ASC');
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $buttons = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt = $db->prepare('SELECT * FROM settings WHERE page_id = ?');
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $settings = $stmt->get_result()->fetch_assoc() ?: [];

        $stmt = $db->prepare("SELECT COUNT(*) as total FROM clicks WHERE page_id = ? AND click_type = 'visit'");
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $visits = $stmt->get_result()->fetch_assoc() ?: ['total' => 0];

        $stmt = $db->prepare("SELECT COUNT(*) as total FROM clicks WHERE page_id = ? AND click_type = 'whatsapp'");
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $whatsapp = $stmt->get_result()->fetch_assoc() ?: ['total' => 0];

        $stmt = $db->prepare('SELECT * FROM promotions WHERE page_id = ? ORDER BY start_date DESC, id DESC');
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $promotions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        foreach ($promotions as &$promotion) {
            $promotion['image'] = basename((string) ($promotion['image'] ?? ''));
        }
        unset($promotion);

        $stmt = $db->prepare(
            "SELECT button_id, COUNT(*) as total FROM clicks WHERE page_id = ? AND click_type = 'button' GROUP BY button_id"
        );
        $stmt->bind_param('i', $pageId);
        $stmt->execute();
        $buttonClicks = [];
        foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
            $buttonClicks[(int) $row['button_id']] = (int) $row['total'];
        }

        $this->view('pages/admin', [
            'page' => $page,
            'buttons' => $buttons,
            'visits' => $visits,
            'whatsapp' => $whatsapp,
            'promotions' => $promotions,
            'settings' => $settings,
            'buttonClicks' => $buttonClicks,
        ]);
    }

    public function update($id)
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();

        $pageId = $this->asPositiveInt($id);
        $db = Database::connect();

        if (!$this->findOwnedPage($db, $pageId, $userId)) {
            $this->abort(404, 'Pagina nao encontrada.');
        }

        $payload = $this->validatePagePayload($_POST);
        $buttons = $this->validateUpdateButtons($_POST);

        $db->begin_transaction();

        try {
            $stmt = $db->prepare(
                'UPDATE pages SET title = ?, whatsapp_number = ?, whatsapp_message = ?, instagram = ? WHERE id = ? AND user_id = ?'
            );
            $stmt->bind_param(
                'ssssii',
                $payload['title'],
                $payload['whatsapp_number'],
                $payload['whatsapp_message'],
                $payload['instagram'],
                $pageId,
                $userId
            );
            $stmt->execute();

            $order = 1;
            foreach ($buttons as $button) {
                if ($button['delete'] && $button['id'] > 0) {
                    $stmt = $db->prepare('DELETE FROM buttons WHERE id = ? AND page_id = ?');
                    $stmt->bind_param('ii', $button['id'], $pageId);
                    $stmt->execute();
                    continue;
                }

                if ($button['name'] === '' && $button['link'] === '') {
                    continue;
                }

                if ($button['id'] > 0) {
                    $stmt = $db->prepare(
                        'UPDATE buttons SET button_name = ?, button_link = ?, button_order = ? WHERE id = ? AND page_id = ?'
                    );
                    $stmt->bind_param('ssiii', $button['name'], $button['link'], $order, $button['id'], $pageId);
                    $stmt->execute();
                } else {
                    $stmt = $db->prepare(
                        'INSERT INTO buttons (page_id, button_name, button_link, button_order) VALUES (?,?,?,?)'
                    );
                    $stmt->bind_param('issi', $pageId, $button['name'], $button['link'], $order);
                    $stmt->execute();
                }
                $order++;
            }

            $stmt = $db->prepare('SELECT id FROM settings WHERE page_id = ? LIMIT 1');
            $stmt->bind_param('i', $pageId);
            $stmt->execute();
            $settingExists = (bool) $stmt->get_result()->fetch_assoc();

            if ($settingExists) {
                $stmt = $db->prepare('UPDATE settings SET facebook_pixel = ?, google_tag = ? WHERE page_id = ?');
                $stmt->bind_param('ssi', $payload['facebook_pixel'], $payload['google_tag'], $pageId);
                $stmt->execute();
            } else {
                $stmt = $db->prepare('INSERT INTO settings (page_id, facebook_pixel, google_tag) VALUES (?,?,?)');
                $stmt->bind_param('iss', $pageId, $payload['facebook_pixel'], $payload['google_tag']);
                $stmt->execute();
            }

            $db->commit();
        } catch (Throwable $exception) {
            $db->rollback();
            error_log('Page update failed: ' . $exception->getMessage());
            $this->abort(500, 'Nao foi possivel atualizar a pagina.');
        }

        $this->redirect('/page_adm/' . $pageId);
    }

    public function delete($id)
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();

        $pageId = $this->asPositiveInt($id);
        $db = Database::connect();
        if (!$this->findOwnedPage($db, $pageId, $userId)) {
            $this->abort(404, 'Pagina nao encontrada.');
        }

        $db->begin_transaction();

        try {
            $stmt = $db->prepare('SELECT image FROM promotions WHERE page_id = ? AND image IS NOT NULL AND image <> ""');
            $stmt->bind_param('i', $pageId);
            $stmt->execute();
            $images = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            $stmt = $db->prepare('DELETE FROM buttons WHERE page_id = ?');
            $stmt->bind_param('i', $pageId);
            $stmt->execute();

            $stmt = $db->prepare('DELETE FROM settings WHERE page_id = ?');
            $stmt->bind_param('i', $pageId);
            $stmt->execute();

            $stmt = $db->prepare('DELETE FROM clicks WHERE page_id = ?');
            $stmt->bind_param('i', $pageId);
            $stmt->execute();

            $stmt = $db->prepare('DELETE FROM promotions WHERE page_id = ?');
            $stmt->bind_param('i', $pageId);
            $stmt->execute();

            $stmt = $db->prepare('DELETE FROM pages WHERE id = ? AND user_id = ?');
            $stmt->bind_param('ii', $pageId, $userId);
            $stmt->execute();

            $db->commit();

            foreach ($images as $imageRow) {
                $this->deletePromotionImage((string) $imageRow['image']);
            }
        } catch (Throwable $exception) {
            $db->rollback();
            error_log('Page delete failed: ' . $exception->getMessage());
            $this->abort(500, 'Nao foi possivel excluir a pagina.');
        }

        $this->redirect('/dashboard');
    }

    private function findOwnedPage(mysqli $db, int $pageId, int $userId): ?array
    {
        $stmt = $db->prepare('SELECT * FROM pages WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $pageId, $userId);
        $stmt->execute();
        $page = $stmt->get_result()->fetch_assoc();
        return $page ?: null;
    }

    private function validatePagePayload(array $payload): array
    {
        $title = trim((string) ($payload['title'] ?? ''));
        if ($title === '' || $this->strLength($title) > 120) {
            $this->abort(422, 'Titulo invalido.');
        }

        $whatsapp = $this->normalizeWhatsappForStorage($payload['whatsapp_number'] ?? '');
        $whatsappMessage = trim((string) ($payload['whatsapp_message'] ?? ''));
        if ($this->strLength($whatsappMessage) > 500) {
            $this->abort(422, 'Mensagem do WhatsApp muito longa.');
        }

        $instagram = trim((string) ($payload['instagram'] ?? ''));
        $instagram = $instagram === '' ? '' : (normalize_external_url($instagram) ?? '');

        $facebookPixel = trim((string) ($payload['facebook_pixel'] ?? ''));
        $googleTag = trim((string) ($payload['google_tag'] ?? ''));

        if ($this->strLength($facebookPixel) > 100 || $this->strLength($googleTag) > 100) {
            $this->abort(422, 'Dados de tracking invalidos.');
        }

        return [
            'title' => $title,
            'whatsapp_number' => $whatsapp,
            'whatsapp_message' => $whatsappMessage,
            'instagram' => $instagram,
            'facebook_pixel' => $facebookPixel,
            'google_tag' => $googleTag,
        ];
    }

    private function validateCreateButtons(array $payload): array
    {
        $names = is_array($payload['link_name'] ?? null) ? $payload['link_name'] : [];
        $links = is_array($payload['link_url'] ?? null) ? $payload['link_url'] : [];
        $buttons = [];

        foreach ($names as $index => $rawName) {
            $name = trim((string) $rawName);
            $link = trim((string) ($links[$index] ?? ''));

            if ($name === '' && $link === '') {
                continue;
            }
            if ($name === '' || $link === '') {
                $this->abort(422, 'Todos os botoes devem ter nome e link.');
            }
            if ($this->strLength($name) > 80) {
                $this->abort(422, 'Nome de botao muito longo.');
            }

            $normalizedLink = normalize_external_url($link);
            if (!$normalizedLink) {
                $this->abort(422, 'Link de botao invalido.');
            }

            $buttons[] = ['name' => $name, 'link' => $normalizedLink];
        }

        return $buttons;
    }

    private function validateUpdateButtons(array $payload): array
    {
        $names = is_array($payload['button_name'] ?? null) ? $payload['button_name'] : [];
        $links = is_array($payload['button_link'] ?? null) ? $payload['button_link'] : [];
        $ids = is_array($payload['button_id'] ?? null) ? $payload['button_id'] : [];
        $deleteFlags = is_array($payload['delete_button'] ?? null) ? $payload['delete_button'] : [];
        $buttons = [];

        foreach ($names as $index => $rawName) {
            $id = isset($ids[$index]) ? (int) $ids[$index] : 0;
            $delete = isset($deleteFlags[$index]) && (int) $deleteFlags[$index] === 1;
            $name = trim((string) $rawName);
            $link = trim((string) ($links[$index] ?? ''));

            if (!$delete && ($name !== '' || $link !== '')) {
                if ($name === '' || $link === '') {
                    $this->abort(422, 'Todos os botoes devem ter nome e link.');
                }
                if ($this->strLength($name) > 80) {
                    $this->abort(422, 'Nome de botao muito longo.');
                }
                $normalizedLink = normalize_external_url($link);
                if (!$normalizedLink) {
                    $this->abort(422, 'Link de botao invalido.');
                }
                $link = $normalizedLink;
            }

            $buttons[] = [
                'id' => $id,
                'delete' => $delete,
                'name' => $name,
                'link' => $link,
            ];
        }

        return $buttons;
    }

    private function normalizeWhatsappForStorage($value): string
    {
        $digits = normalize_whatsapp_number((string) $value);
        if ($digits !== '' && strlen($digits) <= 11) {
            $digits = '55' . $digits;
        }
        return $digits;
    }

    private function strLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }

    private function asPositiveInt($value): int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            $this->abort(400, 'Parametro invalido.');
        }
        return (int) $id;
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
}
