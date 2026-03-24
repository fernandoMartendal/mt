<?php
$safeBackgrounds = [];
foreach ($backgrounds as $background) {
    $safeBackgrounds[] = [
        'id' => (int) $background['id'],
        'nome' => (string) $background['nome'],
        'url' => (string) url('public/uploads/posts/fundos/' . basename((string) $background['imagem'])),
    ];
}

$safeProducts = [];
foreach ($products as $product) {
    $safeProducts[] = [
        'id' => (int) $product['id'],
        'nome' => (string) $product['nome'],
        'url' => (string) url('public/uploads/posts/produtos/' . basename((string) $product['imagem'])),
    ];
}
?>

<style>
.post-header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;}
.post-header h3{margin:0;color:#111111;font-weight:600;}
.asset-actions{display:flex;gap:10px;flex-wrap:wrap;}
.btn-asset{background:#111111;color:#FFFFFF;border:none;padding:10px 14px;border-radius:6px;font-weight:600;}
.btn-asset:hover{background:#E84313;}
.btn-main-create{margin-top:12px;background:#E84313;border:none;color:#FFFFFF;padding:14px 18px;font-weight:700;border-radius:8px;font-size:16px;width:100%;}
.btn-main-create:hover{background:#C23A0F;}
.modal-header{background:#E84313;color:#FFFFFF;border:none;}
.thumb-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:10px;margin-top:14px;}
.thumb-card{border:1px solid #ececec;border-radius:8px;padding:8px;background:#FFFFFF;}
.thumb-card img{width:100%;height:90px;object-fit:cover;border-radius:6px;}
.thumb-name{font-size:12px;margin-top:6px;color:#333333;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.preview-wrap{margin-top:20px;}
.preview-wrap h5{font-weight:600;color:#111111;margin-bottom:10px;}
.preview-box{border:1px dashed #d9d9d9;border-radius:10px;padding:10px;background:#fafafa;}
.preview-box img{width:100%;max-width:540px;border-radius:8px;display:block;}
.download-row{margin-top:10px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;}
.product-check-list{max-height:180px;overflow:auto;border:1px solid #ececec;border-radius:8px;padding:10px;}
</style>

<div class="post-header">
<h3>Criar poste</h3>
<div class="asset-actions">
<button class="btn btn-asset" data-bs-toggle="modal" data-bs-target="#modalFundo">Fundo</button>
<button class="btn btn-asset" data-bs-toggle="modal" data-bs-target="#modalProduto">Produto</button>
</div>
</div>

<?php if (!empty($createdBackground)): ?>
<div class="alert alert-success">Fundo criado com sucesso.</div>
<?php endif; ?>
<?php if (!empty($createdProduct)): ?>
<div class="alert alert-success">Produto criado com sucesso.</div>
<?php endif; ?>

<button class="btn btn-main-create" data-bs-toggle="modal" data-bs-target="#modalCriarPost">Criar post</button>

<div class="preview-wrap">
<h5>Preview do post</h5>
<div class="preview-box">
<img id="postPreviewImage" alt="Preview do post" style="display:none;">
<div id="postPreviewEmpty" class="text-muted">Nenhum post gerado ainda.</div>
<div class="download-row">
<button type="button" id="btnBaixarPost" class="btn btn-success" style="display:none;">Baixar</button>
</div>
</div>
</div>

<div class="mt-4">
<h6>Fundos cadastrados</h6>
<?php if (empty($safeBackgrounds)): ?>
<div class="text-muted">Nenhum fundo cadastrado.</div>
<?php else: ?>
<div class="thumb-grid">
<?php foreach ($safeBackgrounds as $background): ?>
<div class="thumb-card">
<img src="<?php echo e($background['url']); ?>" alt="<?php echo e($background['nome']); ?>">
<div class="thumb-name"><?php echo e($background['nome']); ?></div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>

<div class="mt-4">
<h6>Produtos cadastrados</h6>
<?php if (empty($safeProducts)): ?>
<div class="text-muted">Nenhum produto cadastrado.</div>
<?php else: ?>
<div class="thumb-grid">
<?php foreach ($safeProducts as $product): ?>
<div class="thumb-card">
<img src="<?php echo e($product['url']); ?>" alt="<?php echo e($product['nome']); ?>">
<div class="thumb-name"><?php echo e($product['nome']); ?></div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>

<div class="modal fade" id="modalFundo" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Criar fundo</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="POST" action="<?php echo e(url('postes/fundo/create')); ?>" enctype="multipart/form-data">
<?php echo $this->csrfField(); ?>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Nome</label>
<input type="text" name="nome" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label class="form-label">Foto do fundo</label>
<input type="file" name="imagem" class="form-control" accept="image/png,image/jpeg,image/webp" required>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
<button type="submit" class="btn btn-primary">Salvar fundo</button>
</div>
</form>
</div>
</div>
</div>

<div class="modal fade" id="modalProduto" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Criar produto</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="POST" action="<?php echo e(url('postes/produto/create')); ?>" enctype="multipart/form-data">
<?php echo $this->csrfField(); ?>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Nome</label>
<input type="text" name="nome" class="form-control" maxlength="120" required>
</div>
<div class="mb-3">
<label class="form-label">Foto do produto</label>
<input type="file" name="imagem" class="form-control" accept="image/png,image/jpeg,image/webp" required>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
<button type="submit" class="btn btn-primary">Salvar produto</button>
</div>
</form>
</div>
</div>
</div>

<div class="modal fade" id="modalCriarPost" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Configurar post</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Selecione o fundo</label>
<select class="form-select" id="selectFundo">
<option value="">Selecione...</option>
<?php foreach ($safeBackgrounds as $background): ?>
<option value="<?php echo (int) $background['id']; ?>"><?php echo e($background['nome']); ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">Selecione os produtos</label>
<div class="product-check-list" id="productCheckList">
<?php if (empty($safeProducts)): ?>
<div class="text-muted">Nenhum produto cadastrado.</div>
<?php else: ?>
<?php foreach ($safeProducts as $product): ?>
<div class="form-check">
<input class="form-check-input post-product-check" type="checkbox" value="<?php echo (int) $product['id']; ?>" id="prod_<?php echo (int) $product['id']; ?>">
<label class="form-check-label" for="prod_<?php echo (int) $product['id']; ?>">
<?php echo e($product['nome']); ?>
</label>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Preco de alavancagem</label>
<input type="text" class="form-control" id="inputAlavancagem" placeholder="Ex: R$ 29,90">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Preco promocional</label>
<input type="text" class="form-control" id="inputPromocional" placeholder="Ex: R$ 19,90">
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Data inicio promocao</label>
<input type="date" class="form-control" id="inputDataInicio">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Data final promocao</label>
<input type="date" class="form-control" id="inputDataFim">
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
<button type="button" class="btn btn-primary" id="btnGerarPost">Gerar</button>
</div>
</div>
</div>
</div>

<script>
const postBackgrounds = <?php echo json_encode($safeBackgrounds, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?> || [];
const postProducts = <?php echo json_encode($safeProducts, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?> || [];

const btnGerarPost = document.getElementById('btnGerarPost');
const btnBaixarPost = document.getElementById('btnBaixarPost');
const postPreviewImage = document.getElementById('postPreviewImage');
const postPreviewEmpty = document.getElementById('postPreviewEmpty');

let generatedDataUrl = null;

btnGerarPost.addEventListener('click', async () => {
const fundoId = Number(document.getElementById('selectFundo').value || 0);
const selectedProductIds = Array.from(document.querySelectorAll('.post-product-check:checked')).map((el) => Number(el.value));
const alavancagem = document.getElementById('inputAlavancagem').value.trim();
const promocional = document.getElementById('inputPromocional').value.trim();
const dataInicio = document.getElementById('inputDataInicio').value;
const dataFim = document.getElementById('inputDataFim').value;

if (!fundoId) {
alert('Selecione um fundo.');
return;
}
if (selectedProductIds.length === 0) {
alert('Selecione pelo menos um produto.');
return;
}
if (!promocional || !dataInicio || !dataFim) {
alert('Preencha preco promocional e periodo da promocao.');
return;
}

const fundo = postBackgrounds.find((item) => item.id === fundoId);
if (!fundo) {
alert('Fundo invalido.');
return;
}

const selectedProducts = postProducts.filter((item) => selectedProductIds.includes(item.id));
if (selectedProducts.length === 0) {
alert('Produtos invalidos.');
return;
}

if (selectedProducts.length > 6) {
alert('Voce selecionou mais de 6 produtos. O post sera gerado com os 6 primeiros.');
}

try {
const dataUrl = await generatePostImage(fundo, selectedProducts.slice(0, 6), {
alavancagem,
promocional,
dataInicio,
dataFim
});

generatedDataUrl = dataUrl;
postPreviewImage.src = dataUrl;
postPreviewImage.style.display = 'block';
postPreviewEmpty.style.display = 'none';
btnBaixarPost.style.display = 'inline-block';

const modalEl = document.getElementById('modalCriarPost');
const modal = bootstrap.Modal.getInstance(modalEl);
if (modal) {
modal.hide();
}
} catch (error) {
alert('Nao foi possivel gerar o post. Verifique as imagens cadastradas.');
}
});

btnBaixarPost.addEventListener('click', () => {
if (!generatedDataUrl) {
return;
}
const link = document.createElement('a');
link.href = generatedDataUrl;
link.download = 'post-promocional.png';
document.body.appendChild(link);
link.click();
document.body.removeChild(link);
});

window.addEventListener('beforeunload', clearPreviewState);

function clearPreviewState(){
generatedDataUrl = null;
postPreviewImage.removeAttribute('src');
postPreviewImage.style.display = 'none';
postPreviewEmpty.style.display = 'block';
btnBaixarPost.style.display = 'none';
}

async function generatePostImage(background, products, options){
const canvas = document.createElement('canvas');
canvas.width = 1080;
canvas.height = 1480;
const ctx = canvas.getContext('2d');

const W = canvas.width;
const H = canvas.height;
const headerH = 392;

const bgImage = await loadImage(background.url);
drawImageCover(ctx, bgImage, 0, 0, W, H);

ctx.fillStyle = 'rgba(0,0,0,0.22)';
ctx.fillRect(0, 0, W, H);

const topGradient = ctx.createLinearGradient(0, 0, W, headerH + 40);
topGradient.addColorStop(0, 'rgba(115, 11, 2, 0.95)');
topGradient.addColorStop(0.55, 'rgba(222, 74, 0, 0.9)');
topGradient.addColorStop(1, 'rgba(255, 131, 0, 0.78)');
ctx.fillStyle = topGradient;
ctx.fillRect(0, 0, W, headerH + 20);

ctx.fillStyle = 'rgba(255, 210, 120, 0.14)';
ctx.fillRect(0, 170, W, 84);

drawScallopTop(ctx, W, 26, '#8b1609');
drawScallopBottom(ctx, W, H, 26, '#8b1609');

const logoX = 120;
const logoY = 120;
ctx.fillStyle = '#ff7f18';
ctx.beginPath();
ctx.arc(logoX, logoY, 76, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = '#860f07';
ctx.beginPath();
ctx.arc(logoX, logoY, 65, 0, Math.PI * 2);
ctx.fill();
ctx.fillStyle = '#ffffff';
ctx.font = '700 25px Arial Black, Arial';
ctx.textAlign = 'center';
ctx.fillText('CASTELAO', logoX, logoY - 6);
ctx.font = '700 22px Arial Black, Arial';
ctx.fillText('FRUT', logoX, logoY + 24);
ctx.textAlign = 'start';

ctx.fillStyle = '#ffffff';
ctx.font = '900 76px Arial Black, Arial';
ctx.fillText('AQUI', 45, 250);
ctx.font = '900 88px Arial Black, Arial';
ctx.fillText('VOCE', 45, 328);
ctx.fillStyle = '#ffd84d';
ctx.font = '900 62px Arial Black, Arial';
ctx.fillText('ECONOMIZA!', 45, 390);

drawHexBadge(ctx, 560, 54, 480, 294, 'OFERTAS DO', 'FINAL DE', 'SEMANA');

ctx.fillStyle = 'rgba(255,255,255,0.98)';
roundRect(ctx, 24, 370, 1032, 1084, 24, true, false);

const panelX = 24;
const panelY = 370;
const panelW = 1032;
const panelH = 1084;

const cols = 3;
const rows = Math.max(1, Math.ceil(products.length / cols));
const gridTop = panelY + 20;
const gridBottom = panelY + panelH - 122;
const gap = 12;
const cellW = (panelW - (cols + 1) * gap) / cols;
const cellH = (gridBottom - gridTop - (rows + 1) * gap) / rows;

for (let i = 0; i < products.length; i++) {
const product = products[i];
const row = Math.floor(i / cols);
const col = i % cols;
const x = panelX + gap + col * (cellW + gap);
const y = gridTop + gap + row * (cellH + gap);

const productImage = await loadImage(product.url);
ctx.fillStyle = '#ffffff';
roundRect(ctx, x + 2, y + 2, cellW - 4, cellH - 4, 16, true, false);

ctx.fillStyle = '#5a0a08';
drawCenteredFitText(ctx, product.nome.toUpperCase(), x + cellW / 2, y + 33, cellW - 20, 28, 14, 900);

drawImageContain(ctx, productImage, x + 14, y + 42, cellW - 28, cellH - 130);

const tagW = 144;
const tagH = 58;
const tagX = x + cellW - tagW - 8;
const tagY = y + cellH - tagH - 8;
ctx.fillStyle = '#7d0000';
roundRect(ctx, tagX, tagY, tagW, tagH, 10, true, false);

const promoPrice = splitPrice(options.promocional);

if (options.alavancagem) {
ctx.fillStyle = '#ffffff';
ctx.font = '700 14px Arial Black, Arial';
ctx.fillText('DE ' + options.alavancagem.toUpperCase(), tagX + 10, tagY + 16);
ctx.strokeStyle = '#ffffff';
ctx.lineWidth = 2;
ctx.beginPath();
ctx.moveTo(tagX + 8, tagY + 13);
ctx.lineTo(tagX + tagW - 58, tagY + 13);
ctx.stroke();
}

ctx.fillStyle = '#ffffff';
ctx.font = '800 20px Arial Black, Arial';
ctx.fillText(promoPrice.prefix, tagX + 9, tagY + 44);

ctx.fillStyle = '#ffd33a';
ctx.font = '900 37px Arial Black, Arial';
ctx.fillText(promoPrice.amount, tagX + 34, tagY + 46);
ctx.fillStyle = '#ffffff';
ctx.font = '700 17px Arial Black, Arial';
ctx.fillText('KG', tagX + tagW - 31, tagY + 46);
}

ctx.fillStyle = '#7c120b';
ctx.font = '700 18px Arial Black, Arial';
ctx.textAlign = 'center';
ctx.fillText(
'OFERTAS VALIDAS DE ' + formatDateBR(options.dataInicio) + ' A ' + formatDateBR(options.dataFim),
W / 2,
H - 46
);
ctx.fillText('OU ENQUANTO DURAREM OS ESTOQUES', W / 2, H - 24);
ctx.textAlign = 'start';

return canvas.toDataURL('image/png');
}

function drawHexBadge(ctx, x, y, w, h, line1, line2, line3){
const p = 26;
const grad = ctx.createLinearGradient(x, y, x + w, y + h);
grad.addColorStop(0, '#7b0000');
grad.addColorStop(1, '#f01900');

ctx.beginPath();
ctx.moveTo(x + p, y);
ctx.lineTo(x + w - p, y);
ctx.lineTo(x + w, y + h / 2);
ctx.lineTo(x + w - p, y + h);
ctx.lineTo(x + p, y + h);
ctx.lineTo(x, y + h / 2);
ctx.closePath();
ctx.fillStyle = grad;
ctx.fill();

ctx.strokeStyle = '#ffe168';
ctx.lineWidth = 6;
ctx.stroke();

ctx.fillStyle = '#ffe168';
ctx.font = '900 42px Arial';
ctx.textAlign = 'center';
ctx.fillText(line1, x + w / 2, y + 86);

ctx.fillStyle = '#ffffff';
ctx.font = '900 66px Arial';
ctx.fillText(line2, x + w / 2, y + 166);
ctx.fillText(line3, x + w / 2, y + 236);
ctx.textAlign = 'start';
}

function drawCenteredFitText(ctx, text, centerX, y, maxWidth, startSize, minSize, weight){
let size = startSize;
while (size > minSize) {
ctx.font = weight + ' ' + size + 'px Arial';
if (ctx.measureText(text).width <= maxWidth) {
break;
}
size--;
}
ctx.textAlign = 'center';
ctx.fillText(text, centerX, y);
ctx.textAlign = 'start';
}

function drawImageContain(ctx, image, x, y, w, h){
const ratio = Math.min(w / image.width, h / image.height);
const drawW = image.width * ratio;
const drawH = image.height * ratio;
const drawX = x + (w - drawW) / 2;
const drawY = y + (h - drawH) / 2;
ctx.drawImage(image, drawX, drawY, drawW, drawH);
}

function drawImageCover(ctx, image, x, y, w, h){
const ratio = Math.max(w / image.width, h / image.height);
const drawW = image.width * ratio;
const drawH = image.height * ratio;
const drawX = x + (w - drawW) / 2;
const drawY = y + (h - drawH) / 2;
ctx.drawImage(image, drawX, drawY, drawW, drawH);
}

function drawScallopTop(ctx, width, size, color){
ctx.save();
ctx.fillStyle = color;
ctx.beginPath();
ctx.rect(0, 0, width, size);
ctx.clip();
for (let x = -size; x <= width + size; x += size * 2) {
ctx.beginPath();
ctx.arc(x + size, size, size, 0, Math.PI * 2);
ctx.fill();
}
ctx.restore();
}

function drawScallopBottom(ctx, width, height, size, color){
ctx.save();
ctx.fillStyle = color;
ctx.beginPath();
ctx.rect(0, height - size, width, size);
ctx.clip();
for (let x = -size; x <= width + size; x += size * 2) {
ctx.beginPath();
ctx.arc(x + size, height - size, size, 0, Math.PI * 2);
ctx.fill();
}
ctx.restore();
}

function splitPrice(value){
const raw = String(value || '').trim();
if (!raw) {
return { prefix: 'R$', amount: '0,00' };
}
const amount = raw.toUpperCase().replace('R$', '').trim() || '0,00';
return { prefix: 'R$', amount };
}

function roundRect(ctx, x, y, width, height, radius, fill, stroke) {
if (typeof radius === 'undefined') {
radius = 5;
}
ctx.beginPath();
ctx.moveTo(x + radius, y);
ctx.lineTo(x + width - radius, y);
ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
ctx.lineTo(x + width, y + height - radius);
ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
ctx.lineTo(x + radius, y + height);
ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
ctx.lineTo(x, y + radius);
ctx.quadraticCurveTo(x, y, x + radius, y);
ctx.closePath();
if (fill) {
ctx.fill();
}
if (stroke) {
ctx.stroke();
}
}

function loadImage(src){
return new Promise((resolve, reject) => {
const img = new Image();
img.crossOrigin = 'anonymous';
img.onload = () => resolve(img);
img.onerror = reject;
img.src = src;
});
}

function formatDateBR(isoDate){
if (!isoDate || !isoDate.includes('-')) {
return '';
}
const [year, month, day] = isoDate.split('-');
return day + '/' + month + '/' + year;
}
</script>
