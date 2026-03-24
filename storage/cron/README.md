# Lembretes de eventos por e-mail

Este projeto inclui a rotina:

- `storage/cron/send_event_reminders.php`

Ela envia e-mails:

- 1 dia antes do evento
- 1 hora antes do evento

## Como executar manualmente

```powershell
C:\xampp\php\php.exe C:\xampp\htdocs\mt\storage\cron\send_event_reminders.php
```

Opcional: informar janela de busca em minutos (padrao: `15`):

```powershell
C:\xampp\php\php.exe C:\xampp\htdocs\mt\storage\cron\send_event_reminders.php 15
```

## Agendamento no Windows (Task Scheduler)

Sugestao: executar a cada 5 minutos.

Acao:

```text
Program/script: C:\xampp\php\php.exe
Add arguments: C:\xampp\htdocs\mt\storage\cron\send_event_reminders.php 15
```

## Configuracao de remetente

Opcionalmente defina variaveis de ambiente:

- `MAIL_FROM` (exemplo: `no-reply@seudominio.com`)
- `MAIL_FROM_NAME` (exemplo: `Agenda de Eventos`)
- `APP_TIMEZONE` (exemplo: `America/Cuiaba`)

