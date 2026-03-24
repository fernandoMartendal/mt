<?php

require_once __DIR__ . '/../core/Model.php';

class Event extends Model
{
    public function getAllByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT eventos.id,
                    eventos.user_id,
                    eventos.nome_evento,
                    eventos.nome_estabelecimento,
                    eventos.nome_participantes,
                    eventos.atividade,
                    eventos.data_base,
                    eventos.hora_evento,
                    eventos.recorrencia,
                    users.name AS criador_nome,
                    users.email AS criador_email
             FROM eventos
             INNER JOIN users ON users.id = eventos.user_id
             WHERE eventos.user_id = ?
             ORDER BY eventos.data_base ASC, eventos.hora_evento ASC, eventos.id DESC'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function findByIdForUser(int $eventId, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT *
             FROM eventos
             WHERE id = ? AND user_id = ?
             LIMIT 1'
        );
        $stmt->bind_param('ii', $eventId, $userId);
        $stmt->execute();
        $event = $stmt->get_result()->fetch_assoc();

        return $event ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO eventos (user_id, nome_evento, nome_estabelecimento, nome_participantes, atividade, data_base, hora_evento, recorrencia)
             VALUES (?,?,?,?,?,?,?,?)'
        );

        $stmt->bind_param(
            'isssssss',
            $data['user_id'],
            $data['nome_evento'],
            $data['nome_estabelecimento'],
            $data['nome_participantes'],
            $data['atividade'],
            $data['data_base'],
            $data['hora_evento'],
            $data['recorrencia']
        );

        $stmt->execute();
    }

    public function updateForUser(int $eventId, int $userId, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE eventos
             SET nome_evento = ?,
                 nome_estabelecimento = ?,
                 nome_participantes = ?,
                 atividade = ?,
                 data_base = ?,
                 hora_evento = ?,
                 recorrencia = ?
             WHERE id = ? AND user_id = ?'
        );

        $stmt->bind_param(
            'sssssssii',
            $data['nome_evento'],
            $data['nome_estabelecimento'],
            $data['nome_participantes'],
            $data['atividade'],
            $data['data_base'],
            $data['hora_evento'],
            $data['recorrencia'],
            $eventId,
            $userId
        );

        $stmt->execute();
    }

    public function deleteForUser(int $eventId, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM eventos WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $eventId, $userId);
        $stmt->execute();
    }
}
