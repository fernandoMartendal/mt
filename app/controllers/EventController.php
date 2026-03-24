<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Event.php';

class EventController extends Controller
{
    public function index()
    {
        $userId = $this->requireAuth();

        $eventModel = new Event();
        $events = $eventModel->getAllByUser($userId);

        $this->view('pages/calendario', [
            'events' => $events,
            'created' => isset($_GET['created']) && $_GET['created'] === '1',
            'updated' => isset($_GET['updated']) && $_GET['updated'] === '1',
            'deleted' => isset($_GET['deleted']) && $_GET['deleted'] === '1',
        ]);
    }

    public function create()
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();

        $payload = $this->validatePayload($_POST);

        $eventModel = new Event();
        $eventModel->create([
            'user_id' => $userId,
            'nome_evento' => $payload['nome_evento'],
            'nome_estabelecimento' => $payload['nome_estabelecimento'],
            'nome_participantes' => $payload['nome_participantes'],
            'atividade' => $payload['atividade'],
            'data_base' => $payload['data_base'],
            'hora_evento' => $payload['hora_evento'],
            'recorrencia' => $payload['recorrencia'],
        ]);

        $this->redirect('/calendario?created=1');
    }

    public function update($eventId)
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();

        $eventId = $this->asPositiveInt($eventId);
        $payload = $this->validatePayload($_POST);

        $eventModel = new Event();
        $event = $eventModel->findByIdForUser($eventId, $userId);
        if (!$event) {
            $this->abort(404, 'Evento nao encontrado.');
        }

        $eventModel->updateForUser($eventId, $userId, $payload);
        $this->redirect('/calendario?updated=1');
    }

    public function delete($eventId)
    {
        $this->requirePost();
        $userId = $this->requireAuth();
        $this->validateCsrf();

        $eventId = $this->asPositiveInt($eventId);

        $eventModel = new Event();
        $event = $eventModel->findByIdForUser($eventId, $userId);
        if (!$event) {
            $this->abort(404, 'Evento nao encontrado.');
        }

        $eventModel->deleteForUser($eventId, $userId);
        $this->redirect('/calendario?deleted=1');
    }

    private function validatePayload(array $source): array
    {
        $nomeEvento = trim((string) ($source['nome_evento'] ?? ''));
        $nomeEstabelecimento = trim((string) ($source['nome_estabelecimento'] ?? ''));
        $nomeParticipantes = trim((string) ($source['nome_participantes'] ?? ''));
        $atividade = trim((string) ($source['atividade'] ?? ''));
        $dataBase = trim((string) ($source['data_base'] ?? ''));
        $horaEvento = trim((string) ($source['hora_evento'] ?? '00:00'));
        $recorrencia = trim((string) ($source['recorrencia'] ?? ''));

        if ($nomeEvento === '' || $nomeEstabelecimento === '' || $nomeParticipantes === '' || $atividade === '') {
            $this->abort(422, 'Preencha todos os campos do evento.');
        }

        if ($this->strLength($nomeEvento) > 120 || $this->strLength($nomeEstabelecimento) > 120) {
            $this->abort(422, 'Nome do evento/estabelecimento muito longo.');
        }

        if ($this->strLength($nomeParticipantes) > 255) {
            $this->abort(422, 'Nome dos participantes muito longo.');
        }
        if ($this->strLength($atividade) > 2000) {
            $this->abort(422, 'Atividade muito longa.');
        }

        $isValidDate = DateTime::createFromFormat('Y-m-d', $dataBase);
        if (!$isValidDate || $isValidDate->format('Y-m-d') !== $dataBase) {
            $this->abort(422, 'Data do evento invalida.');
        }

        $isValidTime = preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $horaEvento) === 1;
        if (!$isValidTime) {
            $this->abort(422, 'Hora do evento invalida.');
        }

        if (!in_array($recorrencia, ['nenhuma', 'semanal', 'mensal'], true)) {
            $this->abort(422, 'Tipo de recorrencia invalido.');
        }

        return [
            'nome_evento' => $nomeEvento,
            'nome_estabelecimento' => $nomeEstabelecimento,
            'nome_participantes' => $nomeParticipantes,
            'atividade' => $atividade,
            'data_base' => $dataBase,
            'hora_evento' => $horaEvento . ':00',
            'recorrencia' => $recorrencia,
        ];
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
