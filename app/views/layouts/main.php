<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Painel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#FFFFFF;font-family:Arial;margin:0;color:#111111;}
.topbar{height:65px;background:#E84313;position:fixed;top:0;left:0;right:0;z-index:1100;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.15);}
.topbar img{max-height:36px;}
.menu-btn{position:absolute;left:20px;font-size:24px;cursor:pointer;color:#FFFFFF;display:none;}
.sidebar{width:230px;height:calc(100vh - 65px);position:fixed;background:#111111;top:65px;left:0;transition:0.3s;z-index:1000;padding-top:20px;}
.sidebar a,.sidebar .sidebar-btn{color:#FFFFFF;text-decoration:none;display:block;padding:14px 25px;font-size:15px;transition:0.2s;width:100%;text-align:left;background:none;border:none;}
.sidebar a:hover,.sidebar .sidebar-btn:hover{background:#E84313;}
.content{margin-left:230px;padding:30px;margin-top:65px;min-height:calc(100vh - 65px);background:#FFFFFF;transition:0.3s;}
.footer{text-align:center;padding:25px;color:#888888;font-size:14px;border-top:1px solid #eee;margin-top:40px;}
@media (max-width:768px){
.menu-btn{display:block;}
.sidebar{left:-230px;}
.sidebar.active{left:0;}
.content{margin-left:0;padding:20px;}
}
</style>
</head>
<body>
<div class="topbar">
<div class="menu-btn" onclick="toggleMenu()">|||</div>
<img src="<?php echo e(url('assets/logo.png')); ?>" alt="Logo">
</div>

<div class="sidebar" id="sidebar">
<a href="<?php echo e(url('dashboard')); ?>">Home</a>
<a href="<?php echo e(url('dashboard#create')); ?>">Criar Pagina</a>
<a href="<?php echo e(url('calendario')); ?>">Agendar tarefas</a>
<a href="<?php echo e(url('criar-poste')); ?>">Criar poste</a>
<form method="POST" action="<?php echo e(url('logout')); ?>" style="margin:0;">
<?php echo $this->csrfField(); ?>
<button type="submit" class="sidebar-btn">Sair</button>
</form>
</div>

<div class="content">
<div class="container-fluid">
<?php require $viewFile; ?>
</div>
<div class="footer">
(c) <?php echo date('Y'); ?> 7Envia
</div>
</div>

<script>
function toggleMenu(){
let sidebar=document.getElementById("sidebar");
sidebar.classList.toggle("active");
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
