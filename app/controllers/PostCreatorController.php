<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/PostAsset.php';

class PostCreatorController extends Controller
{
    public function index()
    {
        $userId = $this->requireAuth();

        $assetModel = new PostAsset();
        $backgrounds = $assetModel->getBackgroundsByUser($userId);
        $products = $assetModel->getProductsByUser($userId);

        $this->view('pages/create_post', [
            'backgrounds' => $backgrounds,
            'products' => $products,
            'createdBackground' => isset($_GET['bg_created']) && $_GET['bg_created'] === '1',
            'createdProduct' => isset($_GET['prod_created']) && $_GET['prod_created'] === '1',
        ]);
    }

    public function createBackground()
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();

        $name = trim((string) ($_POST['nome'] ?? ''));
        if ($name === '') {
            $this->abort(422, 'Nome do fundo e obrigatorio.');
        }
        if ($this->strLength($name) > 120) {
            $this->abort(422, 'Nome do fundo muito longo.');
        }

        $filename = $this->storeImage($_FILES['imagem'] ?? null, 'fundos');

        $assetModel = new PostAsset();
        $assetModel->createBackground($userId, $name, $filename);

        $this->redirect('/criar-poste?bg_created=1');
    }

    public function createProduct()
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();

        $name = trim((string) ($_POST['nome'] ?? ''));
        if ($name === '') {
            $this->abort(422, 'Nome do produto e obrigatorio.');
        }
        if ($this->strLength($name) > 120) {
            $this->abort(422, 'Nome do produto muito longo.');
        }

        $filename = $this->storeImage($_FILES['imagem'] ?? null, 'produtos');

        $assetModel = new PostAsset();
        $assetModel->createProduct($userId, $name, $filename);

        $this->redirect('/criar-poste?prod_created=1');
    }

    private function storeImage(?array $file, string $type): string
    {
        if (!$file || empty($file['name'])) {
            $this->abort(422, 'Imagem obrigatoria.');
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $this->abort(422, 'Falha no upload da imagem.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > 10 * 1024 * 1024) {
            $this->abort(422, 'Imagem deve ter ate 10MB.');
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

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mime])) {
            $this->abort(422, 'Formato de imagem nao permitido.');
        }

        $dir = __DIR__ . '/../../public/uploads/posts/' . ($type === 'produtos' ? 'produtos' : 'fundos') . '/';
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            $this->abort(500, 'Nao foi possivel preparar pasta de upload.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $target = $dir . $filename;
        if (!move_uploaded_file($tmpName, $target)) {
            $this->abort(500, 'Nao foi possivel salvar a imagem.');
        }

        return $filename;
    }

    private function strLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }
}

