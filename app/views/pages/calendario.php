<?php
$safeEvents = [];
foreach ($events as $event) {
    $safeEvents[] = [
        'id' => (int) $event['id'],
        'nome_evento' => (string) $event['nome_evento'],
        'nome_estabelecimento' => (string) $event['nome_estabelecimento'],
        'nome_participantes' => (string) $event['nome_participantes'],
        'atividade' => (string) ($event['atividade'] ?? ''),
        'data_base' => (string) $event['data_base'],
        'hora_evento' => substr((string) $event['hora_evento'], 0, 5),
        'recorrencia' => (string) $event['recorrencia'],
        'criador_nome' => (string) $event['criador_nome'],
        'criador_email' => (string) $event['criador_email'],
    ];
}
?>

<style>
.calendar-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:10px;flex-wrap:wrap;}
.calendar-header h3{margin:0;font-weight:600;color:#111111;}
.btn-create-event{background:#E84313;border:none;color:#FFFFFF;font-weight:600;padding:10px 18px;border-radius:6px;}
.btn-create-event:hover{background:#C23A0F;}
.calendar-card{border:none;border-radius:12px;box-shadow:0 4px 14px rgba(0,0,0,0.05);overflow:hidden;}
.calendar-toolbar{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid #f2f2f2;}
.calendar-month{font-size:18px;font-weight:600;color:#111111;}
.calendar-nav{display:flex;gap:10px;}
.calendar-nav button{border:none;background:#111111;color:#FFFFFF;padding:8px 12px;border-radius:6px;}
.calendar-nav button:hover{background:#E84313;}
.calendar-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:8px;padding:16px;}
.calendar-weekday{font-size:12px;font-weight:700;color:#888888;text-transform:uppercase;text-align:center;padding:4px 0;}
.calendar-day{min-height:84px;border:1px solid #ececec;border-radius:10px;background:#FFFFFF;padding:8px;cursor:pointer;position:relative;transition:0.2s;text-align:left;}
.calendar-day:hover{border-color:#E84313;}
.calendar-day.empty{background:#fafafa;cursor:default;}
.calendar-day.active{border-color:#E84313;box-shadow:0 0 0 1px #E84313 inset;}
.calendar-day-number{font-size:13px;font-weight:700;color:#111111;}
.event-dot{width:8px;height:8px;background:#E84313;border-radius:50%;display:inline-block;margin-top:8px;}
.event-count{position:absolute;top:8px;right:8px;background:#111111;color:#FFFFFF;font-size:11px;line-height:1;padding:4px 6px;border-radius:999px;}
.search-area{margin-top:20px;}
.search-area label{font-weight:600;margin-bottom:8px;display:block;}
.search-results{margin-top:12px;}
.events-list{margin-top:22px;}
.events-list h5{font-weight:600;color:#111111;margin-bottom:14px;}
.event-card{border:none;border-left:4px solid #E84313;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.04);margin-bottom:10px;}
.event-card .card-body{padding:14px 16px;}
.event-meta{font-size:13px;color:#666666;margin-bottom:4px;}
.event-title{font-size:16px;font-weight:700;margin-bottom:8px;color:#111111;}
.event-actions{margin-top:10px;}
.modal-header{background:#E84313;color:#FFFFFF;border:none;}
.btn-save-event{background:#E84313;border:none;color:#FFFFFF;}
.btn-save-event:hover{background:#C23A0F;}
.btn-delete-event{background:#888888;border:none;color:#FFFFFF;}
.btn-delete-event:hover{background:#111111;}
@media (max-width:768px){
.calendar-day{min-height:76px;}
}
</style>

<div class="calendar-header">
<h3>Calendario de eventos</h3>
<button class="btn btn-create-event" data-bs-toggle="modal" data-bs-target="#createEventModal">Criar evento</button>
</div>

<?php if (!empty($created)): ?>
<div class="alert alert-success">Evento criado e marcado no calendario com sucesso.</div>
<?php endif; ?>
<?php if (!empty($updated)): ?>
<div class="alert alert-success">Evento atualizado com sucesso.</div>
<?php endif; ?>
<?php if (!empty($deleted)): ?>
<div class="alert alert-success">Evento excluido com sucesso.</div>
<?php endif; ?>

<div class="card calendar-card">
<div class="calendar-toolbar">
<div class="calendar-month" id="calendarMonthLabel">Mes</div>
<div class="calendar-nav">
<button type="button" id="calendarPrevBtn">Anterior</button>
<button type="button" id="calendarNextBtn">Proximo</button>
</div>
</div>
<div class="calendar-grid" id="calendarGrid"></div>
</div>

<div class="search-area">
<label for="eventSearchInput">Buscar evento (nome, estabelecimento, atividade, data ou hora)</label>
<input type="text" id="eventSearchInput" class="form-control" placeholder="Digite para filtrar...">
<div class="search-results" id="eventSearchResults"></div>
</div>

<div class="events-list">
<h5 id="selectedDateLabel">Eventos do dia</h5>
<div id="eventsContainer"></div>
</div>

<div class="modal fade" id="createEventModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Criar evento</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="POST" action="<?php echo e(url('eventos/create')); ?>">
<?php echo $this->csrfField(); ?>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Nome do evento</label>
<input type="text" name="nome_evento" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label class="form-label">Nome do estabelecimento</label>
<input type="text" name="nome_estabelecimento" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label class="form-label">Nome dos participantes</label>
<input type="text" name="nome_participantes" class="form-control" maxlength="255" placeholder="Ex: Joao, Maria, Pedro" required>
</div>
<div class="mb-3">
<label class="form-label">Atividade (o que sera feito no evento)</label>
<textarea name="atividade" class="form-control" rows="3" maxlength="2000" required></textarea>
</div>
<div class="mb-3">
<label class="form-label">Data base do evento</label>
<input type="date" name="data_base" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Hora do evento</label>
<input type="time" name="hora_evento" class="form-control" value="00:00" required>
</div>
<div class="mb-2">
<label class="form-label d-block">Recorrencia</label>
<div class="form-check">
<input class="form-check-input" type="radio" name="recorrencia" id="recNenhuma" value="nenhuma" checked>
<label class="form-check-label" for="recNenhuma">Sem recorrencia</label>
</div>
<div class="form-check">
<input class="form-check-input" type="radio" name="recorrencia" id="recSemanal" value="semanal">
<label class="form-check-label" for="recSemanal">Sempre neste dia da semana</label>
</div>
<div class="form-check">
<input class="form-check-input" type="radio" name="recorrencia" id="recMensal" value="mensal">
<label class="form-check-label" for="recMensal">Sempre neste dia do mes</label>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
<button type="submit" class="btn btn-save-event">Criar evento</button>
</div>
</form>
</div>
</div>
</div>

<div class="modal fade" id="editEventModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Editar evento</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="POST" id="editEventForm">
<?php echo $this->csrfField(); ?>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Nome do evento</label>
<input type="text" name="nome_evento" id="edit_nome_evento" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label class="form-label">Nome do estabelecimento</label>
<input type="text" name="nome_estabelecimento" id="edit_nome_estabelecimento" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label class="form-label">Nome dos participantes</label>
<input type="text" name="nome_participantes" id="edit_nome_participantes" class="form-control" maxlength="255" required>
</div>
<div class="mb-3">
<label class="form-label">Atividade</label>
<textarea name="atividade" id="edit_atividade" class="form-control" rows="3" maxlength="2000" required></textarea>
</div>
<div class="mb-3">
<label class="form-label">Data base do evento</label>
<input type="date" name="data_base" id="edit_data_base" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Hora do evento</label>
<input type="time" name="hora_evento" id="edit_hora_evento" class="form-control" required>
</div>
<div class="mb-2">
<label class="form-label d-block">Recorrencia</label>
<div class="form-check">
<input class="form-check-input" type="radio" name="recorrencia" id="editRecNenhuma" value="nenhuma">
<label class="form-check-label" for="editRecNenhuma">Sem recorrencia</label>
</div>
<div class="form-check">
<input class="form-check-input" type="radio" name="recorrencia" id="editRecSemanal" value="semanal">
<label class="form-check-label" for="editRecSemanal">Sempre neste dia da semana</label>
</div>
<div class="form-check">
<input class="form-check-input" type="radio" name="recorrencia" id="editRecMensal" value="mensal">
<label class="form-check-label" for="editRecMensal">Sempre neste dia do mes</label>
</div>
</div>
</div>
<div class="modal-footer d-flex justify-content-between">
<button type="button" class="btn btn-delete-event" id="deleteEventBtn">Excluir</button>
<div class="d-flex gap-2">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
<button type="submit" class="btn btn-save-event">Salvar</button>
</div>
</div>
</form>
<form method="POST" id="deleteEventForm" style="display:none;">
<?php echo $this->csrfField(); ?>
</form>
</div>
</div>
</div>

<script>
const events = <?php echo json_encode($safeEvents, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?> || [];

const monthLabel = document.getElementById('calendarMonthLabel');
const calendarGrid = document.getElementById('calendarGrid');
const eventsContainer = document.getElementById('eventsContainer');
const selectedDateLabel = document.getElementById('selectedDateLabel');
const prevBtn = document.getElementById('calendarPrevBtn');
const nextBtn = document.getElementById('calendarNextBtn');
const searchInput = document.getElementById('eventSearchInput');
const searchResults = document.getElementById('eventSearchResults');

const editEventForm = document.getElementById('editEventForm');
const deleteEventForm = document.getElementById('deleteEventForm');
const deleteEventBtn = document.getElementById('deleteEventBtn');

const weekdayLabels = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab'];
const monthLabels = ['Janeiro', 'Fevereiro', 'Marco', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];

let currentMonthDate = new Date();
let selectedDate = stripTime(new Date());
let currentEditEvent = null;

function parseISODate(value){
const [year, month, day] = String(value).split('-').map(Number);
return new Date(year, month - 1, day);
}

function stripTime(date){
return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}

function formatDateBR(date){
const dd = String(date.getDate()).padStart(2, '0');
const mm = String(date.getMonth() + 1).padStart(2, '0');
const yy = date.getFullYear();
return dd + '/' + mm + '/' + yy;
}

function sameDate(a, b){
return a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
}

function normalizeText(value){
return String(value || '')
.toLowerCase()
.normalize('NFD')
.replace(/[\u0300-\u036f]/g, '');
}

function eventOccursOnDate(event, date){
const base = parseISODate(event.data_base);
const target = stripTime(date);
if (target < base) {
return false;
}

if (event.recorrencia === 'nenhuma') {
return sameDate(target, base);
}

if (event.recorrencia === 'semanal') {
return target.getDay() === base.getDay();
}

if (event.recorrencia === 'mensal') {
return target.getDate() === base.getDate();
}

return false;
}

function eventsForDate(date){
return events.filter((event) => eventOccursOnDate(event, date));
}

function renderCalendar(){
const year = currentMonthDate.getFullYear();
const month = currentMonthDate.getMonth();
monthLabel.textContent = monthLabels[month] + ' ' + year;

calendarGrid.innerHTML = '';

weekdayLabels.forEach((weekday) => {
const el = document.createElement('div');
el.className = 'calendar-weekday';
el.textContent = weekday;
calendarGrid.appendChild(el);
});

const firstDay = new Date(year, month, 1);
const lastDay = new Date(year, month + 1, 0);
const offset = firstDay.getDay();

for (let i = 0; i < offset; i++) {
const empty = document.createElement('div');
empty.className = 'calendar-day empty';
calendarGrid.appendChild(empty);
}

for (let day = 1; day <= lastDay.getDate(); day++) {
const dayDate = new Date(year, month, day);
const dayEvents = eventsForDate(dayDate);

const button = document.createElement('button');
button.type = 'button';
button.className = 'calendar-day' + (sameDate(dayDate, selectedDate) ? ' active' : '');
button.addEventListener('click', () => {
selectedDate = dayDate;
renderCalendar();
renderSelectedDayEvents();
});

const dayNumber = document.createElement('div');
dayNumber.className = 'calendar-day-number';
dayNumber.textContent = String(day);
button.appendChild(dayNumber);

if (dayEvents.length > 0) {
const dot = document.createElement('span');
dot.className = 'event-dot';
button.appendChild(dot);

const count = document.createElement('span');
count.className = 'event-count';
count.textContent = String(dayEvents.length);
button.appendChild(count);
}

calendarGrid.appendChild(button);
}
}

function recurrenceLabel(type){
if (type === 'nenhuma') {
return 'Sem recorrencia';
}
if (type === 'semanal') {
return 'Sempre neste dia da semana';
}
return 'Sempre neste dia do mes';
}

function eventCardHTML(event){
return `
<div class="card event-card">
<div class="card-body">
<div class="event-title">${escapeHtml(event.nome_evento)}</div>
<div class="event-meta"><strong>Estabelecimento:</strong> ${escapeHtml(event.nome_estabelecimento)}</div>
<div class="event-meta"><strong>Participantes:</strong> ${escapeHtml(event.nome_participantes)}</div>
<div class="event-meta"><strong>Atividade:</strong> ${escapeHtml(event.atividade || '')}</div>
<div class="event-meta"><strong>Data base:</strong> ${escapeHtml(formatDateBR(parseISODate(event.data_base)))}</div>
<div class="event-meta"><strong>Hora:</strong> ${escapeHtml(event.hora_evento)}</div>
<div class="event-meta"><strong>Recorrencia:</strong> ${escapeHtml(recurrenceLabel(event.recorrencia))}</div>
<div class="event-meta"><strong>Criado por:</strong> ${escapeHtml(event.criador_nome)} (${escapeHtml(event.criador_email)})</div>
<div class="event-actions">
<button type="button" class="btn btn-sm btn-save-event" data-event-id="${event.id}">Editar</button>
</div>
</div>
</div>
`;
}

function attachEditButtons(scope){
scope.querySelectorAll('button[data-event-id]').forEach((btn) => {
btn.addEventListener('click', () => openEditEvent(btn.getAttribute('data-event-id')));
});
}

function renderSelectedDayEvents(){
const dayEvents = eventsForDate(selectedDate);
selectedDateLabel.textContent = 'Eventos do dia ' + formatDateBR(selectedDate);

if (dayEvents.length === 0) {
eventsContainer.innerHTML = '<div class="text-muted">Nenhum evento para este dia.</div>';
return;
}

eventsContainer.innerHTML = dayEvents.map((event) => eventCardHTML(event)).join('');
attachEditButtons(eventsContainer);
}

function renderSearchResults(query){
const normalizedQuery = normalizeText(query);
if (normalizedQuery === '') {
searchResults.innerHTML = '<div class="text-muted">Digite para filtrar os eventos.</div>';
return;
}

const filtered = events.filter((event) => {
const haystack = normalizeText(
event.nome_evento + ' ' +
event.nome_estabelecimento + ' ' +
event.nome_participantes + ' ' +
(event.atividade || '') + ' ' +
formatDateBR(parseISODate(event.data_base)) + ' ' +
event.hora_evento
);
return haystack.includes(normalizedQuery);
});

if (filtered.length === 0) {
searchResults.innerHTML = '<div class="text-muted">Nenhum evento encontrado para esse filtro.</div>';
return;
}

searchResults.innerHTML = filtered.map((event) => eventCardHTML(event)).join('');
attachEditButtons(searchResults);
}

function openEditEvent(eventId){
const event = events.find((item) => Number(item.id) === Number(eventId));
if (!event) {
return;
}

currentEditEvent = event;

document.getElementById('edit_nome_evento').value = event.nome_evento || '';
document.getElementById('edit_nome_estabelecimento').value = event.nome_estabelecimento || '';
document.getElementById('edit_nome_participantes').value = event.nome_participantes || '';
document.getElementById('edit_atividade').value = event.atividade || '';
document.getElementById('edit_data_base').value = event.data_base || '';
document.getElementById('edit_hora_evento').value = event.hora_evento || '00:00';

document.getElementById('editRecNenhuma').checked = event.recorrencia === 'nenhuma';
document.getElementById('editRecSemanal').checked = event.recorrencia === 'semanal';
document.getElementById('editRecMensal').checked = event.recorrencia === 'mensal';

editEventForm.action = <?php echo json_encode(url('eventos/update')); ?> + '/' + encodeURIComponent(event.id);
deleteEventForm.action = <?php echo json_encode(url('eventos/delete')); ?> + '/' + encodeURIComponent(event.id);

const modal = new bootstrap.Modal(document.getElementById('editEventModal'));
modal.show();
}

deleteEventBtn.addEventListener('click', () => {
if (!currentEditEvent) {
return;
}
if (confirm('Deseja realmente excluir este evento?')) {
deleteEventForm.submit();
}
});

function escapeHtml(value){
return String(value)
.replace(/&/g, '&amp;')
.replace(/</g, '&lt;')
.replace(/>/g, '&gt;')
.replace(/"/g, '&quot;')
.replace(/'/g, '&#039;');
}

prevBtn.addEventListener('click', () => {
currentMonthDate = new Date(currentMonthDate.getFullYear(), currentMonthDate.getMonth() - 1, 1);
renderCalendar();
});

nextBtn.addEventListener('click', () => {
currentMonthDate = new Date(currentMonthDate.getFullYear(), currentMonthDate.getMonth() + 1, 1);
renderCalendar();
});

searchInput.addEventListener('input', (event) => {
renderSearchResults(event.target.value);
});

renderCalendar();
renderSelectedDayEvents();
renderSearchResults('');
</script>
