<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>TRAXEM's INVENTORY</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

/* THEMES */

:root[data-theme="dark"]{
--bg:#020617;
--card:#0f172a;
--text:#ffffff;
--sub:#94a3b8;
--input:#020617;
--border:#1e293b;
}

:root[data-theme="light"]{
--bg:#f1f5f9;
--card:#ffffff;
--text:#0f172a;
--sub:#64748b;
--input:#f8fafc;
--border:#e2e8f0;
}

/* BODY */

body{
height:100vh;
background:var(--bg);
display:flex;
align-items:center;
justify-content:center;
color:var(--text);
overflow:hidden;
}

/* MAIN CONTAINER */

.container{
width:1100px;
height:650px;
display:flex;
border-radius:24px;
overflow:hidden;
box-shadow:0 40px 100px rgba(0,0,0,.6);
}

/* LEFT PANEL */

.left{
flex:1;
background:linear-gradient(135deg,#0891b2,#7c3aed);
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
color:white;
position:relative;
padding:40px;
}

.left h1{
font-size:38px;
font-weight:800;
margin-top:20px;
}

.left p{
margin-top:15px;
opacity:.8;
text-align:center;
}

/* INVENTORY ICON */

.logo-container{
position:relative;
display:flex;
justify-content:center;
align-items:center;
}

.logo{
font-size:70px;
z-index:2;
}

.ring{
position:absolute;
width:120px;
height:120px;
border-radius:50%;
border:2px dashed rgba(255,255,255,.5);
animation:spin 12s linear infinite;
}

.ring2{
position:absolute;
width:160px;
height:160px;
border-radius:50%;
border:2px dashed rgba(255,255,255,.3);
animation:spinReverse 18s linear infinite;
}

@keyframes spin{
to{transform:rotate(360deg);}
}

@keyframes spinReverse{
to{transform:rotate(-360deg);}
}

/* FLOATING ICONS */

.icon{
position:absolute;
font-size:28px;
animation:float 6s infinite ease-in-out;
}

.icon1{top:80px;left:70px;}
.icon2{bottom:100px;left:120px;}
.icon3{top:150px;right:80px;}
.icon4{bottom:120px;right:120px;}

@keyframes float{
0%,100%{transform:translateY(0);}
50%{transform:translateY(-20px);}
}

/* RIGHT PANEL */

.right{
flex:1;
background:var(--card);
padding:80px 70px;
position:relative;
}

/* THEME BUTTON */

.theme-btn{
position:absolute;
top:20px;
right:20px;
width:46px;
height:46px;
border-radius:12px;
border:1px solid var(--border);
background:var(--card);
cursor:pointer;
display:flex;
align-items:center;
justify-content:center;
font-size:20px;
}

/* LOGIN TITLE */

.title{
font-size:30px;
font-weight:800;
margin-bottom:10px;
}

.subtitle{
color:var(--sub);
margin-bottom:40px;
}

/* INPUTS */

.input-group{
position:relative;
margin-bottom:25px;
}

.input-group input{
width:100%;
padding:20px 60px;
font-size:18px;
border-radius:14px;
border:1px solid var(--border);
background:var(--input);
color:var(--text);
outline:none;
transition:.25s;
}

.input-group input:focus{
border-color:#06b6d4;
box-shadow:0 0 0 4px rgba(6,182,212,.15);
transform:scale(1.02);
}

.input-group label{
position:absolute;
left:60px;
top:50%;
transform:translateY(-50%);
color:var(--sub);
transition:.25s;
pointer-events:none;
}

.input-group input:focus + label,
.input-group input:valid + label{
top:-10px;
font-size:12px;
background:var(--card);
padding:0 6px;
color:#06b6d4;
}

/* ICON */

.icon-input{
position:absolute;
left:20px;
top:50%;
transform:translateY(-50%);
}

/* PASSWORD */

.toggle{
position:absolute;
right:20px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
}

/* BUTTON */

button{
width:100%;
padding:18px;
border-radius:14px;
border:none;
font-size:18px;
font-weight:700;
cursor:pointer;
background:linear-gradient(135deg,#0891b2,#7c3aed);
color:white;
margin-top:15px;
transition:.25s;
}

button:hover{
transform:translateY(-2px);
box-shadow:0 10px 35px rgba(6,182,212,.4);
}

</style>

</head>

<body>

<div class="container">

<!-- LEFT PANEL -->

<div class="left">

<div class="logo-container">
<div class="ring"></div>
<div class="ring2"></div>
<div class="logo">🏭</div>
</div>

<h1>TRAXEM's INVENTORY</h1>
<p>Smart Inventory Management System</p>

<div class="icon icon1">📦</div>
<div class="icon icon2">📊</div>
<div class="icon icon3">🚚</div>
<div class="icon icon4">🏷️</div>

</div>

<!-- RIGHT PANEL -->

<div class="right">

<button class="theme-btn" onclick="toggleTheme()" id="themeBtn">🌙</button>

<div class="title">Welcome Back</div>
<div class="subtitle">Login to continue</div>

<form method="POST" action="<?php echo e(route('login')); ?>">

<?php echo csrf_field(); ?>

<div class="input-group">
<span class="icon-input">✉️</span>
<input type="email" name="email" required>
<label>Email Address</label>
</div>

<div class="input-group">
<span class="icon-input">🔑</span>
<input type="password" name="password" id="password" required>
<label>Password</label>
<span class="toggle" onclick="togglePassword()">👁</span>
</div>

<button id="loginBtn">
<span id="btnText">Sign In →</span>
</button>

</form>

</div>

</div>

<script>

function togglePassword(){
const pass=document.getElementById("password")
pass.type=pass.type==="password"?"text":"password"
}

document.querySelector("form").addEventListener("submit",function(){
document.getElementById("btnText").innerHTML="Logging in..."
})

function toggleTheme(){
const root=document.documentElement
const current=root.getAttribute("data-theme")

if(current==="dark"){
root.setAttribute("data-theme","light")
document.getElementById("themeBtn").textContent="☀️"
}else{
root.setAttribute("data-theme","dark")
document.getElementById("themeBtn").textContent="🌙"
}
}

</script>

</body>
</html><?php /**PATH /Users/traxem_harze/Desktop/SIFAT/Projects/TRAXEM's Inventory/resources/views/auth/login.blade.php ENDPATH**/ ?>