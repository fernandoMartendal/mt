<style>
.page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;}
.page-header h4{font-weight:600;color:#111111;margin:0;}
.btn-create{background:#E84313;border:none;color:#FFFFFF;font-weight:600;padding:10px 18px;border-radius:6px;}
.btn-create:hover{background:#C23A0F;}
.pages-card{border:none;border-radius:10px;box-shadow:0 4px 14px rgba(0,0,0,0.06);overflow:hidden;}
.page-item{padding:16px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f1f1f1;transition:0.2s;}
.page-item:last-child{border-bottom:none;}
.page-item:hover{background:#fafafa;}
.btn-open{background:#111111;color:#FFFFFF;border:none;padding:6px 14px;font-size:14px;border-radius:4px;}
.btn-open:hover{background:#E84313;}
.modal-header{background:#E84313;color:#FFFFFF;border:none;}
.modal-title{font-weight:600;}
.form-control{border-radius:6px;border:1px solid #ddd;}
.btn-add{background:#E84313;border:none;color:white;}
.btn-add:hover{background:#C23A0F;}
.btn-remove{background:#888888;border:none;color:white;}
.btn-remove:hover{background:#111111;}
</style>

<div class="page-header">
<h4>Minhas Landing Pages</h4>
<button class="btn btn-create" data-bs-toggle="modal" data-bs-target="#createPage">Criar Pagina</button>
</div>

<div class="card pages-card">
<?php if (empty($pages)): ?>
<div class="p-4 text-center text-muted">Nenhuma pagina criada.</div>
<?php else: ?>
<?php foreach ($pages as $page): ?>
<div class="page-item">
<strong><?php echo e($page['title']); ?></strong>
<a href="<?php echo e(url('page_adm/' . (int) $page['id'])); ?>" class="btn btn-open">Abrir</a>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div>

<div class="modal fade" id="createPage" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Criar Nova Pagina</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<form method="POST" action="<?php echo e(url('page/create')); ?>">
<?php echo $this->csrfField(); ?>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Nome da Pagina</label>
<input type="text" name="title" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label class="form-label">Numero WhatsApp</label>
<input type="text" name="whatsapp_number" class="form-control" maxlength="20" placeholder="5511999999999">
</div>
<div class="mb-3">
<label class="form-label">Instagram</label>
<input type="url" name="instagram" class="form-control" placeholder="https://instagram.com/seuperfil">
</div>
<div class="mb-3">
<label class="form-label">Mensagem WhatsApp</label>
<input type="text" name="whatsapp_message" class="form-control" maxlength="500" placeholder="Ola, quero saber mais">
</div>

<hr>
<h6>Botoes de Links</h6>
<div id="links-container">
<div class="row mb-2 link-item">
<div class="col">
<input type="text" name="link_name[]" class="form-control" maxlength="80" placeholder="Nome do botao">
</div>
<div class="col">
<input type="url" name="link_url[]" class="form-control" placeholder="https://link.com">
</div>
</div>
</div>

<div class="mb-3">
<button type="button" class="btn btn-add btn-sm" onclick="addLink()">+ Adicionar botao</button>
<button type="button" class="btn btn-remove btn-sm" onclick="removeLink()">- Remover botao</button>
</div>

<hr>
<div class="mb-3">
<label class="form-label">Pixel Facebook</label>
<input type="text" name="facebook_pixel" class="form-control" maxlength="100" placeholder="ID do Pixel">
</div>
<div class="mb-3">
<label class="form-label">Tag Google</label>
<input type="text" name="google_tag" class="form-control" maxlength="100" placeholder="G-XXXXXXX">
</div>
</div>

<div class="modal-footer">
<button type="button" class="btn btn-remove" data-bs-dismiss="modal">Cancelar</button>
<button type="submit" class="btn btn-create">Criar Pagina</button>
</div>
</form>
</div>
</div>
</div>

<script>
function addLink(){
let container = document.getElementById("links-container");
let html = `
<div class="row mb-2 link-item">
<div class="col">
<input type="text" name="link_name[]" class="form-control" maxlength="80" placeholder="Nome do botao">
</div>
<div class="col">
<input type="url" name="link_url[]" class="form-control" placeholder="https://link.com">
</div>
</div>
`;
container.insertAdjacentHTML("beforeend", html);
}

function removeLink(){
let container = document.getElementById("links-container");
let items = container.querySelectorAll(".link-item");
if(items.length > 1){
items[items.length - 1].remove();
}
}
</script>
