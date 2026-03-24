<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($page['title']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),url('<?php echo e(url('assets/fundo.png')); ?>') no-repeat center center fixed;
background-size:cover;
font-family:Arial;
color:white;
margin:0;
}
.landing{max-width:500px;margin:auto;padding:15px;padding-bottom:40px;}
.topbar{background:#E84313;display:flex;align-items:center;position:sticky;top:0;z-index:100;box-shadow:0 2px 10px rgba(0,0,0,0.4);height:80px;padding:8px 18px;position:relative;}
.topbar-logo{height:32px;position:absolute;left:50%;top:6px;transform:translateX(-50%);}
.title-center{position:absolute;left:50%;top:40px;transform:translateX(-50%);font-size:16px;font-weight:bold;white-space:nowrap;}
.insta-btn{color:white;font-size:22px;text-decoration:none;transition:.2s;}
.insta-btn:hover{transform:scale(1.1);}
.topbar-space{width:24px;}
.carousel{margin-top:15px;}
.carousel-inner{overflow:hidden;border-radius:14px;}
.promo-img{width:100%;height:auto;cursor:pointer;}
.carousel-indicators button{width:8px;height:8px;border-radius:50%;}
.btn-main{background:#E84313;border:none;padding:15px;font-size:18px;border-radius:12px;font-weight:bold;transition:.2s;}
.btn-main:hover{background:#C23A0F;transform:scale(1.02);}
.btn-share{background:#25D366;border:none;padding:15px;font-size:18px;border-radius:12px;font-weight:bold;transition:.2s;}
.btn-share:hover{transform:scale(1.02);}
.btn-extra{border-radius:12px;padding:14px;font-size:17px;background:white;color:#111;border:none;transition:.2s;}
.btn-extra:hover{background:#f1f1f1;}
.footer{text-align:center;margin-top:40px;font-size:13px;color:white;background:#E84313;padding:30px 0;}
@media (max-width:480px){
.topbar{height:75px;}
.title-center{font-size:15px;}
}
</style>
</head>
<body>

<div class="topbar">
<?php if (!empty($page['instagram'])): ?>
<a href="<?php echo e($page['instagram']); ?>" class="insta-btn" target="_blank" rel="noopener noreferrer">
<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="white" viewBox="0 0 24 24">
<path d="M7.75 2C4.574 2 2 4.574 2 7.75v8.5C2 19.426 4.574 22 7.75 22h8.5C19.426 22 22 19.426 22 16.25v-8.5C22 4.574 19.426 2 16.25 2h-8.5zm0 2h8.5C18.544 4 20 5.456 20 7.75v8.5c0 2.294-1.456 3.75-3.75 3.75h-8.5C5.456 20 4 18.544 4 16.25v-8.5C4 5.456 5.456 4 7.75 4zm8.75 1.5a1.25 1.25 0 100 2.5 1.25 1.25 0 000-2.5zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/>
</svg>
</a>
<?php endif; ?>

<img src="<?php echo e(url('assets/logo_castelao.png')); ?>" class="topbar-logo" alt="Logo">
<div class="title-center"><?php echo e($page['title']); ?></div>
<div class="topbar-space"></div>
</div>

<div class="landing">
<?php if (!empty($promotions)): ?>
<div id="promoCarousel" class="carousel slide mt-3" data-bs-ride="carousel" data-bs-interval="5000" data-bs-touch="true">
<div class="carousel-inner">
<?php foreach ($promotions as $i => $promo): ?>
<div class="carousel-item <?php if ((int) $i === 0) echo 'active'; ?>">
<img src="<?php echo e(url('public/uploads/' . $promo['image'])); ?>" class="promo-img" onclick="clickCarousel(event)" alt="Promocao">
</div>
<?php endforeach; ?>
</div>
<div class="carousel-indicators">
<?php foreach ($promotions as $i => $promo): ?>
<button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="<?php echo (int) $i; ?>" class="<?php if ((int) $i === 0) echo 'active'; ?>"></button>
<?php endforeach; ?>
</div>
</div>
<?php endif; ?>

<?php if (!empty($page['whatsapp_number'])): ?>
<a
href="https://wa.me/<?php echo e($page['whatsapp_number']); ?>?text=<?php echo urlencode((string) ($page['whatsapp_message'] ?? '')); ?>"
onclick="return clickWhatsapp(event, <?php echo (int) $page['id']; ?>)"
class="btn btn-main w-100 mt-4 text-white"
>
Peca o seu
</a>
<?php endif; ?>

<button onclick="sharePage()" class="btn btn-share w-100 mt-3 text-white">Compartilhe no WhatsApp</button>

<?php foreach ($buttons as $button): ?>
<a
href="<?php echo e($button['button_link']); ?>"
onclick="return clickButton(event, <?php echo (int) $button['id']; ?>)"
class="btn btn-extra w-100 mt-3"
target="_blank"
rel="noopener noreferrer"
>
<?php echo e($button['button_name']); ?>
</a>
<?php endforeach; ?>
</div>

<div class="footer">
<div>(c) <?php echo date('Y'); ?> Castelao</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function clickWhatsapp(e,page){
e.preventDefault();
const destination = e.currentTarget.href;
fetch(<?php echo json_encode(url('page/clickWhatsapp')); ?>+"/"+page,{method:"POST",credentials:"same-origin"})
.finally(()=>{ window.location.href = destination; });
return false;
}

function clickButton(e,buttonId){
e.preventDefault();
const destination = e.currentTarget.href;
fetch(<?php echo json_encode(url('page/clickButton')); ?>+"/"+buttonId,{method:"POST",credentials:"same-origin"})
.finally(()=>{ window.location.href = destination; });
return false;
}

function sharePage(){
let url = window.location.href;
let text = "Olha essa promocao";
window.open("https://wa.me/?text="+encodeURIComponent(text+" "+url),"_blank","noopener");
}

const carouselElement = document.querySelector('#promoCarousel');
if(carouselElement){
const carousel = new bootstrap.Carousel(carouselElement,{interval:5000,ride:'carousel',touch:true,pause:false});
window.clickCarousel = function(e){
let width = e.target.clientWidth;
let clickX = e.offsetX;
if(clickX > width/2){carousel.next();}else{carousel.prev();}
}
let startX = 0;
carouselElement.addEventListener('touchstart', e=>{startX = e.touches[0].clientX;});
carouselElement.addEventListener('touchend', e=>{
let endX = e.changedTouches[0].clientX;
if(startX - endX > 50){carousel.next();}
if(endX - startX > 50){carousel.prev();}
});
}
</script>
</body>
</html>
