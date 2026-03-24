<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#111111;
font-family:Arial;
overflow:hidden;
}


/* ANIMAÇÃO FOGUETE */

.rocket-container{
position:fixed;
top:0;
left:0;
width:100%;
height:100vh;
display:flex;
align-items:center;
justify-content:center;
z-index:10;
background:#111111;
}

.rocket{
width:200px;
animation:rocketLaunch 2.5s ease-in forwards;
}

@keyframes rocketLaunch{

0%{
transform:translateY(0);
opacity:1;
}

70%{
transform:translateY(-200px);
}

100%{
transform:translateY(-120vh);
opacity:0;
}

}


/* LOGIN APARECE */

.login-wrapper{
opacity:0;
transform:translateY(30px);
transition:1s;
}

.login-wrapper.show{
opacity:1;
transform:translateY(0);
}


/* CARD */

.login-card{
border-radius:14px;
overflow:hidden;
border:none;
}

/* HEADER */

.login-header{
background:#E84313;
padding:30px;
text-align:center;
}

.login-header img{
max-width:120px;
}

/* BODY */

.login-body{
padding:35px;
background:white;
}

.form-control{
padding:12px;
font-size:16px;
}

/* BOTÃO */

.btn-login{
background:#E84313;
border:none;
font-weight:bold;
padding:12px;
font-size:16px;
}

.btn-login:hover{
background:#C23A0F;
}


/* RESPONSIVO */

@media (max-width:576px){

.rocket{
width:150px;
}

.login-body{
padding:30px;
}

}

</style>

</head>

<body>


<!-- FOGUETE -->

<div class="rocket-container" id="rocketContainer">

<img src="<?php echo e(url('assets/foguete.png')); ?>" class="rocket">

</div>



<div class="container-fluid login-wrapper" id="loginWrapper">

<div class="row min-vh-100 align-items-center justify-content-center">

<div class="col-12 col-sm-10 col-md-6 col-lg-4">

<div class="card shadow-lg login-card">

<div class="login-header">

<img src="<?php echo e(url('assets/logo.png')); ?>">

</div>

<div class="login-body">

<h5 class="text-center mb-4">Acessar Painel</h5>

<form method="POST" action="<?php echo e(url('auth/authenticate')); ?>">

<?php echo $this->csrfField(); ?>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required autocomplete="email">
</div>

<div class="mb-3">
<label>Senha</label>
<input type="password" name="password" class="form-control" required autocomplete="current-password">
</div>

<button class="btn btn-login w-100 text-white">
Entrar
</button>

</form>

</div>

</div>

</div>

</div>

</div>



<script>

/* depois que foguete subir */

setTimeout(()=>{

document.getElementById("rocketContainer").style.display="none";

document.getElementById("loginWrapper").classList.add("show");

document.body.style.overflow="auto";

},2500);

</script>


</body>
</html>
