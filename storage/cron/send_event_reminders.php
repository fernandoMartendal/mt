<?php

require_once __DIR__ . '/../../app/core/Database.php';
require_once __DIR__ . '/../../app/core/Mailer.php';

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'America/Cuiaba');

$windowMinutes = isset($argv[1]) ? (int) $argv[1] : 15;
if ($windowMinutes <= 0 || $windowMinutes > 180) {
    $windowMinutes = 15;
}

$db = Database::connect();

$now = new DateTimeImmutable('now');
$windowStart = $now->sub(new DateInterval('PT' . $windowMinutes . 'M'));
$occurrenceStart = $now;
$occurrenceEnd = $now->add(new DateInterval('P2D'));

$events = fetchEvents($db);
$sentCount = 0;
$checkedCount = 0;

foreach ($events as $event) {
    $occurrences = buildOccurrences($event, $occurrenceStart, $occurrenceEnd);

    foreach ($occurrences as $occurrence) {
        $checkedCount++;

        $dayBeforeReminderAt = $occurrence->sub(new DateInterval('P1D'));
        if (isInsideWindow($dayBeforeReminderAt, $windowStart, $now)) {
            if (sendReminder($db, $event, $occurrence, 'day_before')) {
                $sentCount++;
            }
        }

        $hourBeforeReminderAt = $occurrence->sub(new DateInterval('PT1H'));
        if (isInsideWindow($hourBeforeReminderAt, $windowStart, $now)) {
            if (sendReminder($db, $event, $occurrence, 'hour_before')) {
                $sentCount++;
            }
        }
    }
}

echo '[event-reminders] checked=' . $checkedCount . ' sent=' . $sentCount . PHP_EOL;

function fetchEvents(mysqli $db): array
{
    $sql = 'SELECT eventos.id,
                   eventos.nome_evento,
                   eventos.nome_estabelecimento,
                   eventos.nome_participantes,
                   eventos.atividade,
                   eventos.data_base,
                   eventos.hora_evento,
                   eventos.recorrencia,
                   users.name AS user_name,
                   users.email AS user_email
            FROM eventos
            INNER JOIN users ON users.id = eventos.user_id
            WHERE users.email IS NOT NULL AND users.email <> ""';

    $result = $db->query($sql);
    if (!$result) {
        return [];
    }

    return $result->fetch_all(MYSQLI_ASSOC);
}

function buildOccurrences(array $event, DateTimeImmutable $start, DateTimeImmutable $end): array
{
    $base = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $event['data_base'] . ' ' . $event['hora_evento']);
    if (!$base) {
        return [];
    }

    if ($end < $base) {
        return [];
    }

    if ($event['recorrencia'] === 'semanal') {
        return weeklyOccurrences($base, $start, $end);
    }

    if ($event['recorrencia'] === 'mensal') {
        return monthlyOccurrences($base, $start, $end);
    }

    if ($event['recorrencia'] === 'nenhuma') {
        if ($base >= $start && $base <= $end) {
            return [$base];
        }
        return [];
    }

    return [];
}

function weeklyOccurrences(DateTimeImmutable $base, DateTimeImmutable $start, DateTimeImmutable $end): array
{
    $occurrences = [];
    $candidate = $base;

    if ($candidate < $start) {
        $diffSeconds = max(0, $start->getTimestamp() - $base->getTimestamp());
        $weeks = intdiv($diffSeconds, 7 * 24 * 60 * 60);
        $candidate = $base->modify('+' . $weeks . ' weeks');
        while ($candidate < $start) {
            $candidate = $candidate->modify('+1 week');
        }
    }

    while ($candidate <= $end) {
        $occurrences[] = $candidate;
        $candidate = $candidate->modify('+1 week');
    }

    return $occurrences;
}

function monthlyOccurrences(DateTimeImmutable $base, DateTimeImmutable $start, DateTimeImmutable $end): array
{
    $occurrences = [];
    $day = (int) $base->format('d');
    $time = $base->format('H:i:s');

    $cursor = new DateTimeImmutable($start->format('Y-m-01') . ' ' . $time);
    $lastMonth = new DateTimeImmutable($end->format('Y-m-01') . ' ' . $time);

    while ($cursor <= $lastMonth) {
        $daysInMonth = (int) $cursor->format('t');
        if ($day <= $daysInMonth) {
            $candidate = DateTimeImmutable::createFromFormat(
                'Y-m-d H:i:s',
                $cursor->format('Y-m-') . str_pad((string) $day, 2, '0', STR_PAD_LEFT) . ' ' . $time
            );

            if ($candidate && $candidate >= $base && $candidate >= $start && $candidate <= $end) {
                $occurrences[] = $candidate;
            }
        }

        $cursor = $cursor->modify('+1 month');
    }

    return $occurrences;
}

function isInsideWindow(DateTimeImmutable $target, DateTimeImmutable $start, DateTimeImmutable $end): bool
{
    return $target > $start && $target <= $end;
}

function sendReminder(mysqli $db, array $event, DateTimeImmutable $occurrence, string $type): bool
{
    $eventId = (int) $event['id'];
    $occurrenceKey = $occurrence->format('Y-m-d H:i:s');

    if (alreadySent($db, $eventId, $occurrenceKey, $type)) {
        return false;
    }

    $subject = buildSubject($event['nome_evento'], $type);
    $body = buildBody($event, $occurrence, $type);

    $sent = Mailer::send((string) $event['user_email'], $subject, $body);
    if (!$sent) {
        error_log('[event-reminders] send failed for event_id=' . $eventId . ' email=' . $event['user_email']);
        return false;
    }

    registerSent($db, $eventId, $occurrenceKey, $type);
    return true;
}

function alreadySent(mysqli $db, int $eventId, string $occurrenceDateTime, string $type): bool
{
    $stmt = $db->prepare(
        'SELECT id
         FROM evento_lembretes
         WHERE evento_id = ? AND ocorrencia_data_hora = ? AND tipo = ?
         LIMIT 1'
    );
    $stmt->bind_param('iss', $eventId, $occurrenceDateTime, $type);
    $stmt->execute();
    return (bool) $stmt->get_result()->fetch_assoc();
}

function registerSent(mysqli $db, int $eventId, string $occurrenceDateTime, string $type): void
{
    $stmt = $db->prepare(
        'INSERT INTO evento_lembretes (evento_id, ocorrencia_data_hora, tipo)
         VALUES (?, ?, ?)'
    );
    $stmt->bind_param('iss', $eventId, $occurrenceDateTime, $type);
    $stmt->execute();
}

function buildSubject(string $eventName, string $type): string
{
    if ($type === 'day_before') {
        return 'Lembrete: evento "' . $eventName . '" e amanha';
    }

    return 'Lembrete: evento "' . $eventName . '" em 1 hora';
}

function buildBody(array $event, DateTimeImmutable $occurrence, string $type): string
{
    if ($event['recorrencia'] === 'nenhuma') {
        $recorrencia = 'Sem recorrencia';
    } elseif ($event['recorrencia'] === 'semanal') {
        $recorrencia = 'Sempre neste dia da semana';
    } else {
        $recorrencia = 'Sempre neste dia do mes';
    }

    $intro = $type === 'day_before'
        ? 'Seu evento acontece amanha.'
        : 'Seu evento acontece em 1 hora.';

    $lines = [];
    $lines[] = 'Ola, ' . $event['user_name'] . '!';
    $lines[] = '';
    $lines[] = $intro;
    $lines[] = '';
    $lines[] = 'Evento: ' . $event['nome_evento'];
    $lines[] = 'Estabelecimento: ' . $event['nome_estabelecimento'];
    $lines[] = 'Participantes: ' . $event['nome_participantes'];
    $lines[] = 'Atividade: ' . ($event['atividade'] ?? '');
    $lines[] = 'Data e hora: ' . $occurrence->format('d/m/Y H:i');
    $lines[] = 'Recorrencia: ' . $recorrencia;
    $lines[] = '';
    $lines[] = 'Mensagem automatica - Agenda de Eventos';

    return implode(PHP_EOL, $lines);
}
