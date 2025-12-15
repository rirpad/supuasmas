<?php
include "header.php";
?>
<style>
.keyboard-box3 {
	position: relative;
	width: 200px;
	height: 150px;
	transform-style: preserve-3d;
	cursor: pointer;
	 
}
.keyboard-box3::before {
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

.keyboard-box3:hover::before {
 
	opacity: 0.2;
}

.keyboard-box3::after {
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

.keyboard-box3:hover::after {
	 
	opacity: 0.2;
}

.keyboard-name3 {
	position: absolute;
	top: 0;
	width: 100%;
	color: white;
	text-align: center;
	line-height:20px; 
	font-size: 20px;
	font-weight: bold;
	opacity: 0;
	transform: translate3d(0,0,50px);
	transition: 0.5s;
}

.keyboard-box3:hover .keyboard-name3 {
	top: 20px;
	opacity: 1;
}
.keyboard-img3 {
	position: absolute;
	top: 20%;
	left: 50%;
	transform: translate3d(-50%,-20%,80px);
	max-width: 100px;
	transition: 0.5s;
	z-index: 10;
}
.keyboard-box3:hover .keyboard-img3{
	transform: translate3d(-50%, 20%,200px) rotate(5deg) scale(1.5);
}
</style>
<main>
	<div class="container">

		<div  class="img2" id="spinner">	 
			<img  src="images/berakhlakgto.png" width="70%">	 
		</div>      
 
		<center>
			<div class="keyboard-box3 mt-3" style="z-index:1">
				<div class="keyboard-name3" style="text-shadow: 2px 2px 4px rgba(0,0,0,2);"><b>SURVEI<br>KEPUASAN MASYARAKAT</b></div>
				<div class="text-container">
					<div class="text-tooltip">
					<b>Boleh Klik atau Arahkan Camera Ponsel Ke QrCode</b>
					</div>
				<a href="https://docs.google.com/forms/d/e/1FAIpQLSdz4BgNDDo27iFx8aVgSUaZk112hIBFBuzQTAJukoQTLMfGCQ/formResponse" target="_blank">
				<img src="images/skmQr.png" class="img-shadow keyboard-img3" style="width:95px; border:3px solid #EE9B17; border-radius:8px;"></a>	 
				</div>  
			</div> 
			
		</center>
	
			 
		<div style="text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">	
		 <?php include "kuat.php";?>	
		</div>
		<div style="text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">
			<?php
			include "asnberakhlak.php";
			?>	
		</div>
		
	</div> 
</main>
<script type="text/javascript" src="js/vanilla-tilt.min.js"></script>
<script type="text/javascript">
	VanillaTilt.init(document.querySelectorAll(".keyboard-box3"), {
		max: 90,
		speed: 2000,
		scale: 1.1,
		glare: true,
	});
</script>
<?php
include "footer.php";
?>