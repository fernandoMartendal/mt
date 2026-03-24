<style>
.page-title{font-weight:600;color:#111111;margin-bottom:25px;}
.metric-card{background:#FFFFFF;border:none;border-radius:10px;padding:20px;box-shadow:0 4px 14px rgba(0,0,0,0.05);text-align:center;}
.metric-card h6{color:#888888;margin-bottom:8px;}
.metric-number{font-size:28px;font-weight:700;color:#111111;}
.metric-btn{background:#111111;color:#FFFFFF;border:none;}
.metric-btn:hover{background:#E84313;}
.buttons-card{border:none;border-radius:10px;box-shadow:0 4px 14px rgba(0,0,0,0.05);overflow:hidden;}
.button-item{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid #f2f2f2;cursor:pointer;}
.button-item:last-child{border-bottom:none;}
.button-clicks{color:#888888;font-size:14px;}
.btn-main{background:#E84313;border:none;color:white;}
.btn-main:hover{background:#C23A0F;}
.btn-delete{background:#888888;border:none;color:white;}
.btn-delete:hover{background:#111111;}
.promo-image{width:60px;border-radius:6px;object-fit:cover;height:60px;}
.modal-header{background:#E84313;color:white;border:none;}
.modal-title{font-weight:600;}
</style>

<h3 class="page-title"><?php echo e($page['title']); ?></h3>

<div class="row mb-4">
<div class="col-md-4">
<div class="metric-card">
<h6>Visitas</h6>
<div class="metric-number"><?php echo (int) ($visits['total'] ?? 0); ?></div>
</div>
</div>
<div class="col-md-4">
<div class="metric-card">
<h6>Cliques WhatsApp</h6>
<div class="metric-number"><?php echo (int) ($whatsapp['total'] ?? 0); ?></div>
</div>
</div>
<div class="col-md-4">
<div class="metric-card">
<h6>Pagina Publica</h6>
<a href="<?php echo e(url('page/' . (int) $page['id'])); ?>" target="_blank" rel="noopener noreferrer" class="btn metric-btn btn-sm mt-2">Ver Pagina</a>
</div>
</div>
</div>

<h4 class="mb-3">Botoes</h4>
<div class="card buttons-card">
<?php if (empty($buttons)): ?>
<div class="p-3 text-muted">Nenhum botao criado.</div>
<?php endif; ?>
<?php foreach ($buttons as $button): ?>
<div class="button-item">
<strong><?php echo e($button['button_name']); ?></strong>
<div class="button-clicks"><?php echo (int) ($buttonClicks[(int) $button['id']] ?? 0); ?> cliques</div>
</div>
<?php endforeach; ?>
</div>

<div class="d-flex gap-2 mt-3">
<button class="btn btn-main" data-bs-toggle="modal" data-bs-target="#editPageModal">Editar Pagina</button>
<form method="POST" action="<?php echo e(url('page/delete/' . (int) $page['id'])); ?>" onsubmit="return confirm('Deseja realmente excluir esta pagina?');">
<?php echo $this->csrfField(); ?>
<button type="submit" class="btn btn-delete">Excluir Pagina</button>
</form>
</div>

<hr class="mt-5">
<div class="d-flex justify-content-between align-items-center mb-3">
<h4>Promocoes</h4>
<button class="btn btn-main" data-bs-toggle="modal" data-bs-target="#createPromotion">Criar Promocao</button>
</div>

<div class="card buttons-card">
<?php if (empty($promotions)): ?>
<div class="p-3 text-muted">Nenhuma promocao criada.</div>
<?php endif; ?>
<?php foreach ($promotions as $promo): ?>
<div
class="button-item"
data-promo-id="<?php echo (int) $promo['id']; ?>"
data-promo-name="<?php echo e($promo['name']); ?>"
data-promo-start="<?php echo e($promo['start_date']); ?>"
data-promo-end="<?php echo e($promo['end_date']); ?>"
onclick="openPromotion(this)"
>
<div>
<strong><?php echo e($promo['name']); ?></strong>
<div class="button-clicks"><?php echo e($promo['start_date']); ?> ate <?php echo e($promo['end_date']); ?></div>
</div>
<?php if (!empty($promo['image'])): ?>
<img src="<?php echo e(url('public/uploads/' . $promo['image'])); ?>" class="promo-image" alt="Promocao">
<?php else: ?>
<div class="button-clicks">Sem imagem</div>
<?php endif; ?>
</div>
<?php endforeach; ?>
</div>

<div class="modal fade" id="createPromotion">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Nova Promocao</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="POST" action="<?php echo e(url('promotion/create')); ?>" enctype="multipart/form-data">
<?php echo $this->csrfField(); ?>
<div class="modal-body">
<div class="mb-3">
<label>Nome</label>
<input type="text" name="name" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label>Imagem</label>
<input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp,image/gif">
</div>
<div class="mb-3">
<label>Data inicio</label>
<input type="date" name="start_date" class="form-control" required>
</div>
<div class="mb-3">
<label>Data final</label>
<input type="date" name="end_date" class="form-control" required>
</div>
<input type="hidden" name="page_id" value="<?php echo (int) $page['id']; ?>">
</div>
<div class="modal-footer">
<button class="btn btn-main" type="submit">Criar Promocao</button>
</div>
</form>
</div>
</div>
</div>

<div class="modal fade" id="editPromotion">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Editar Promocao</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="POST" action="<?php echo e(url('promotion/update')); ?>" enctype="multipart/form-data" id="editPromotionForm">
<?php echo $this->csrfField(); ?>
<div class="modal-body">
<input type="hidden" name="id" id="promo_id">
<div class="mb-3">
<label>Nome</label>
<input type="text" name="name" id="promo_name" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label>Imagem</label>
<input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp,image/gif">
</div>
<div class="mb-3">
<label>Data inicio</label>
<input type="date" name="start_date" id="promo_start" class="form-control" required>
</div>
<div class="mb-3">
<label>Data final</label>
<input type="date" name="end_date" id="promo_end" class="form-control" required>
</div>
</div>
<div class="modal-footer d-flex justify-content-between">
<button class="btn btn-main" type="submit">Salvar</button>
<button type="button" class="btn btn-delete" id="deletePromoButton">Excluir</button>
</div>
</form>
<form method="POST" id="deletePromotionForm" style="display:none;">
<?php echo $this->csrfField(); ?>
</form>
</div>
</div>
</div>

<div class="modal fade" id="editPageModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Editar Pagina</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="POST" action="<?php echo e(url('page/update/' . (int) $page['id'])); ?>">
<?php echo $this->csrfField(); ?>
<div class="modal-body">
<div class="mb-3">
<label>Nome da Pagina</label>
<input type="text" name="title" class="form-control" maxlength="120" value="<?php echo e($page['title']); ?>" required>
</div>
<div class="mb-3">
<label>WhatsApp</label>
<input type="text" name="whatsapp_number" class="form-control" value="<?php echo e($page['whatsapp_number']); ?>">
</div>
<div class="mb-3">
<label>Mensagem WhatsApp</label>
<input type="text" name="whatsapp_message" class="form-control" maxlength="500" value="<?php echo e($page['whatsapp_message']); ?>">
</div>
<div class="mb-3">
<label>Instagram</label>
<input type="url" name="instagram" class="form-control" placeholder="https://instagram.com/seuperfil" value="<?php echo e($page['instagram'] ?? ''); ?>">
</div>
<hr>
<h5>Botoes</h5>
<div id="buttons-container">
<?php foreach ($buttons as $button): ?>
<div class="row mb-2 button-row align-items-center">
<input type="hidden" name="button_id[]" value="<?php echo (int) $button['id']; ?>">
<input type="hidden" name="delete_button[]" value="0" class="delete-flag">
<div class="col">
<input type="text" name="button_name[]" class="form-control" value="<?php echo e($button['button_name']); ?>" maxlength="80">
</div>
<div class="col">
<input type="url" name="button_link[]" class="form-control" value="<?php echo e($button['button_link']); ?>">
</div>
<div class="col-auto">
<button type="button" class="btn btn-delete btn-sm" onclick="removeButton(this)">X</button>
</div>
</div>
<?php endforeach; ?>
</div>
<button type="button" class="btn btn-main mt-2" onclick="addButton()">+ Adicionar botao</button>
<hr>
<div class="mb-3">
<label>Facebook Pixel</label>
<input type="text" name="facebook_pixel" class="form-control" maxlength="100" value="<?php echo e($settings['facebook_pixel'] ?? ''); ?>">
</div>
<div class="mb-3">
<label>Google Tag</label>
<input type="text" name="google_tag" class="form-control" maxlength="100" value="<?php echo e($settings['google_tag'] ?? ''); ?>">
</div>
</div>
<div class="modal-footer">
<button class="btn btn-main" type="submit">Salvar alteracoes</button>
<button type="button" class="btn btn-delete" data-bs-dismiss="modal">Cancelar</button>
</div>
</form>
</div>
</div>
</div>

<script>
function addButton(){
let html = `
<div class="row mb-2 button-row align-items-center">
<input type="hidden" name="button_id[]" value="">
<input type="hidden" name="delete_button[]" value="0" class="delete-flag">
<div class="col">
<input type="text" name="button_name[]" class="form-control" placeholder="Nome botao" maxlength="80">
</div>
<div class="col">
<input type="url" name="button_link[]" class="form-control" placeholder="https://link.com">
</div>
<div class="col-auto">
<button type="button" class="btn btn-delete btn-sm" onclick="removeButton(this)">X</button>
</div>
</div>
`;
document.getElementById("buttons-container").insertAdjacentHTML("beforeend", html);
}

function openPromotion(element){
document.getElementById("promo_id").value = element.dataset.promoId || '';
document.getElementById("promo_name").value = element.dataset.promoName || '';
document.getElementById("promo_start").value = element.dataset.promoStart || '';
document.getElementById("promo_end").value = element.dataset.promoEnd || '';

const deleteForm = document.getElementById("deletePromotionForm");
deleteForm.action = <?php echo json_encode(url('promotion/delete')); ?> + "/" + encodeURIComponent(element.dataset.promoId || '');

let modal = new bootstrap.Modal(document.getElementById('editPromotion'));
modal.show();
}

function removeButton(btn){
let row = btn.closest('.button-row');
let deleteFlag = row.querySelector('.delete-flag');
if(deleteFlag){
deleteFlag.value = "1";
}
row.style.display = "none";
}

document.getElementById("deletePromoButton").addEventListener("click", function(){
if(confirm('Deseja realmente excluir esta promocao?')){
document.getElementById("deletePromotionForm").submit();
}
});
</script>
