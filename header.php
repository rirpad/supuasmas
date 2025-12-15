<!doctype html>

<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>BKHITGTO</title>
<link rel="icon" type="image/png" href="images/icon.png"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/navrir7.css?v=1.0">
<script src="js/navrir.js?v=1.0" defer></script>
<link rel="stylesheet" href="css/tooltip.css"/>
<style>
.keyboard-box {
	position: relative;
	background-color: #D8A782;
	border-radius: 50%;
	width: 50px;
	height: 50px;
	transform-style: preserve-3d;
	cursor: pointer;
	 
}
.keyboard-box::before {
	content:'';
	position: absolute;
	color: #fff;
	font-size: 6em;
	font-weight: bold;
	font-style: italic;
	top: 30px;
	left: 50%;
	transform: translate(-50%,0);
	opacity: 0;
	transition: 0.5s;
}

.keyboard-box:hover::before {
 
	opacity: 0.2;
}

.keyboard-box::after {
	content:'';
	position: absolute;
	color: #fff;
	font-size: 4.3em;
	font-weight: bold;
	font-style: italic;
	top: 350px;
	left: 50%;
	transform: translate(-50%,0);
	opacity: 0;
	transition: 0.5s;
}

.keyboard-box:hover::after {
	 
	opacity: 0.2;
}

.keyboard-name {
	position: absolute;
	top: 0;
	width: 100%;
	color: #624107;
	text-align: center;
	line-height:18px; 
	font-size: 20px;
	font-weight: bold;
	opacity: 0;
	transform: translate3d(0,0,50px);
	transition: 0.5s;
}

.keyboard-box:hover .keyboard-name {
	top: 20px;
	opacity: 1;
}
 
 
.keyboard-img {
	position: absolute;
	top: 20%;
	left: 50%;
	transform: translate3d(-50%,-20%,80px);
	max-width: 50px;
	transition: 0.5s;
	z-index: 10;
}
.keyboard-box:hover .keyboard-img{
	transform: translate3d(-50%, 20%,100px) rotate(5deg) scale(1.5);
}
</style>

<style>
.keyboard-box2 {
	position: relative;
	background-color: #D8A782;
	border-radius: 50%;
	width: 30px;
	height: 30px;
	transform-style: preserve-3d;
	cursor: pointer;
	 
}
.keyboard-box2::before {
	content:'';
	position: absolute;
	color: #fff;
	font-size: 6em;
	font-weight: bold;
	font-style: italic;
	top: 30px;
	left: 50%;
	transform: translate(-50%,0);
	opacity: 0;
	transition: 0.5s;
}

.keyboard-box2:hover::before {
 
	opacity: 0.2;
}

.keyboard-box2::after {
	content:'';
	position: absolute;
	color: #fff;
	font-size: 4.3em;
	font-weight: bold;
	font-style: italic;
	top: 350px;
	left: 50%;
	transform: translate(-50%,0);
	opacity: 0;
	transition: 0.5s;
}

.keyboard-box2:hover::after {
	 
	opacity: 0.2;
}

.keyboard-name2 {
	position: absolute;
	top: 0;
	width: 100%;
	color: #624107;
	text-align: center;
	line-height:10px; 
	font-size: 10px;
	font-weight: bold;
	opacity: 0;
	transform: translate3d(0,0,50px);
	transition: 0.5s;
}

.keyboard-box2:hover .keyboard-name2 {
	top: 20px;
	opacity: 1;
}
 
.keyboard-img2 {
	position: absolute;
	top: 20%;
	left: 50%;
	transform: translate3d(-50%,-20%,80px);
	max-width: 50px;
	transition: 0.5s;
	z-index: 10;
	
}
.keyboard-box2:hover .keyboard-img2{
	transform: translate3d(-50%, 20%,100px) rotate(5deg) scale(1.5);
}
</style>

</head>
<body>
 
<header class="header">
    <center>
        <div class="keyboard-box">
            <div class="keyboard-name"><b>BADAN KARANTINA INDONESIA</b></div>
            <img src="images/icon.png" alt="logo" class="keyboard-img">
        </div>
    </center> 
    &nbsp;&nbsp; 
    <h4>APP. SURVEI KEPUASAN MASYARAKAT</h4>
    <span class="tagline">BKHITGTO</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <div class="nav-toggle">&#9776;</div>
</header>

<nav id="topnav">

  <!-- TOMBOL X UNTUK MENUTUP -->
  <div class="nav-close">✕</div>

  <ul> 	
    <center>
      <div class="keyboard-box2">
        <div class="keyboard-name2"><b>BADAN <br>KARANTINA <br>INDONESIA</b></div>
        <img src="images/icon.png" alt="logo" class="keyboard-img2" width="30px">
      </div>
    </center>

    <li align="center">
      <a href="https://docs.google.com/forms/d/e/1FAIpQLSdz4BgNDDo27iFx8aVgSUaZk112hIBFBuzQTAJukoQTLMfGCQ/formResponse" 
         target="_blank" class="hover-merah">
         Survei Kepuasan Masyarakat BKHIT Gorontalo
      </a>
    </li>

  </ul>
</nav>


<div class="spacer"></div>

<!-- Awal Tilt -->
<script type="text/javascript" src="js/vanilla-tilt.min.js"></script>
<script type="text/javascript">
	VanillaTilt.init(document.querySelectorAll(".keyboard-box"), {
		max: 90,
		speed: 2000,
		scale: 1.1,
		glare: true,
	});
</script>
<script type="text/javascript">
	VanillaTilt.init(document.querySelectorAll(".keyboard-box2"), {
		max: 90,
		speed: 2000,
		scale: 1.1,
		glare: true,
	});
</script>
<!-- Akhir Tilt -->
<script>
// tombol X
document.querySelector('.nav-close').addEventListener('click', function(){
    document.getElementById('topnav').classList.remove('active');
    document.body.classList.remove('menu-open');
});

</script>