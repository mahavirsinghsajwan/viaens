<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Viaens – Custom AI Development Company</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
	
	<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

	<!-- Animation CSS -->
	
 
    <style type="text/css">
      
        
        /* ----------- [ ROOT ] ========= */
		:root {
			--blue: #018cff;
			--dark-bg: #00040c;
			--card-bg: #ffffff;
			--dark-text: #00040c;
			--text-grey: rgba(109, 109, 109, 1);

		}

		* { box-sizing: border-box; }


		@font-face {
			 font-family: 'Satoshi-Black';
			src: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/satoshi/Satoshi.woff2') format('woff2'),
				url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/satoshi/Satoshi.woff') format('woff');
			font-weight: normal;
			font-style: normal;

		}
		
		
		
		body {background: #fff;color: var(--dark-text);  font-family: Inter; font-size: 16px; font-weight:400;}
		p {font-weight:400;}	
		.blue-background {background:var(--blue);}
		.text-grey {color:var(--text-grey);}
		
	/* ----------- [ TYPOGRAPHI ] ========= */
	h1 {font-size:calc(1.61rem + 1.5vw);}
	h2 {font-size:calc(1.61rem + 1vw);}
	h3 {font-size:calc(1.3rem + 0.6vw);}
	h4 {font-size:calc(1.275rem + 0.3vw);}
	h5 {font-size:1.25rem;}
	h6 {font-size:1rem;}
	/* ----------- [ BUTTON ] ========= */

	.text-white-70 { color: #ffffff95;}
		.section__head {  margin-bottom: calc(2rem + 2vw);}
		.btn-common {animation:button 1s cubic-bezier(.33,0,.25,1);border-radius:7px; height:43px; line-height:43px; font-size:1rem; padding:0 14px; font-weight:500; cursor:pointer; display:flex; align-items:center; justify-content:space-between; transition:all 0.3s; width:fit-content; gap:10px; position:relative; overflow:hidden;}
		.btn-common::before {-webkit-animation:shine 1.5s ease-in-out infinite; animation:shine 1.5s ease-in-out infinite;}
		.btn-common::before {content:""; position:absolute; top:0; width:100%; height:100%; background:linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.5), transparent);}

		@-webkit-keyframes shine {
			0% {left:-100%;}
			100% {left:100%;}
		}

		@keyframes shine {
			0% {left:-100%;}
			100% {left:100%;}
		}

		.btn-common:hover .button-icon-container .fill-btn-hover-content {margin-left:0 !important;}

		

		@keyframes button {
			0% {transform:translateY(3.125rem); opacity:0}
			39.1% {transform:translateY(2.625rem)}
			52.2% {opacity:0}
			87% {opacity:1}
			to {transform:translateY(0); opacity:1}
		}
		.btn-common:hover .button-icon-container .fill-btn-hover-content {
    margin-left: 0 !important;
}
		.shrink-0 {
    flex-shrink: 0;
}
		
		.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(.33,0,.25,1);
    transition-duration: .5s;
    margin-left: -2rem;
    margin-right: 0;
}

		.btn-common span {z-index:1;}
		.button-icon-container {padding:4px 9px; width:1.5rem;}
		.button-icon-container {padding:4px 0px; transition-timing-function:cubic-bezier(.33,0,.25,1); transition-duration:.5s; transition-property:all; border-radius:.375rem; overflow:hidden; gap:.75rem; display:flex; justify-content:flex-start;}

	.fw-normal {font-weight: normal;}
	body {color:var(--color-black);}
	html {font-size:1rem;}
	a {text-decoration: none;}
	.partnership-independent-cta {display:none;}
	body .fade.show {opacity:1;}
	h1, h2, h3, h4, h5, p {margin-top:0;}
	ol, ul {margin:0; padding:0; list-style:none;}
	body .modal-backdrop.show {opacity:0.5 !important;}
	.line {border-color:#979797;}
	.color-black {color:#000 !important;}
	.color-white {color:#fff !important;}
	.text-primary {color:var(--blue) !important;}
	.dark-bg {background:var(--dark-bg) !important;}
	
	br {display:none;}
	b, strong {font-weight:600;}
	.mob-block {display:none;}
	.mb-sm-0 {margin-bottom:0 !important;}
	.p-0 {padding:0 !important;}
	.pb-0 {padding-bottom:0 !important;}
	.pt-0 {padding-top:0 !important;}
	.mb-0 {margin-bottom:0 !important;}
	.mr-2 {margin-right:0.5rem;}

		header {background:#00040c;   border-bottom: solid 1px #071021;}
		header nav .nav-link {font-size:16px; color:#fff; font-weight:500;}
		header nav li.nav-item {margin:0 0.5rem;}
		.section__head h2 {font-weight:700; margin-top:0; margin-bottom:0.625rem; color:inherit;}
		.btn-common-primary {background:var(--color-primary); color:#fff; box-shadow: inset 0 4px 4px 0 rgba(232, 244, 255, 0.3); border:solid 1px #0085ff; background-color:#0085ff; border-radius:999px;}
		.btn-common-primary:hover {background:#0085ffe0;}
		br {display:none;}
		.section {padding:calc(2.6rem + 2vw) 0;}
		.header_btn span { font-size: 18px;}
		#mainHeader{ position: fixed; top: 0; left: 0;  width: 100%;  z-index: 99;  background: transparent;  transition:  background 0.4s ease,  box-shadow 0.4s ease,
    padding 0.4s ease,  transform 0.4s ease;  will-change: transform; background:#00040c;}
	#mainHeader img{ transition: all 0.4s ease;}
	#mainHeader.sticky-active{  background: #00040c; box-shadow: 0 8px 20px rgba(0,0,0,0.12); border-bottom: solid 1px #071021;}
	ul.dropdown-menu { padding: 0;}	
	.dropdown-item { padding-top: 10px; padding-bottom: 10px;}
	ul.dropdown-menu li a:hover { background: #018cff; color: #fff;}
	.dropdown-menu.show {overflow:hidden;}
		img.logo { height: 48px;}
		p.mb-2.text-primary {font-size: 18px;}
		.why-card:hover {opacity: 0.8;}

		h1, h2, h3, h4, h5, h6 {font-weight: 600;}
	/* common css --*/
html.lenis, html.lenis body { height: auto;}
.lenis.lenis-smooth {scroll-behavior: auto !important;}
.lenis.lenis-smooth [data-lenis-prevent] {overscroll-behavior: contain;}		
		
.btn-nobg:hover {background:#0085ff !important; box-shadow: inset 0 4px 4px 0 rgba(232, 244, 255, 0.3);}
.card.service-card { border-radius: 20px !important;}
		
.result_common { overflow: hidden;}

/* industry card hover css --*/
.icon_arrows { position: absolute; width: 40px; height: 40px; overflow: hidden; top: 0; right: 0; }
.icon_arrows .arrow_icon { position: absolute; transition: transform 0.4s ease, opacity 0.4s ease; }
.icon_arrows .without_hover { transform: translate(0, 0); opacity: 1; }
.icon_arrows .hover_icon { transform: translate(-100%, 100%); opacity: 0; }
.why-card:hover .without_hover { transform: translate(100%, -100%); opacity: 0; }
.why-card:hover .hover_icon { transform: translate(0, 0); opacity: 1; }	

.stars {color: #f7871b !important;}
.stars svg {font-size: 12px;}

.hero-section { padding-top:clamp(135px, 4vw, 90px);}

		@media (min-width:1100px) and (max-width:1450px){
		.faq-sidebar-card h5 {   margin-top: 5.5rem;}
		.your_card { padding: 2rem !important;}
		.your_head {  column-gap: 14px !important;}
		.result_your .your_head h3 {
    font-size: 30px !important;
}
.your_card p {margin-bottom: 0px;}
	
}
		@media(min-width:991px){			
			.mob-block {display: none;}
			.desk-block {display: block;}
		}
		@media(min-width:992px){	
				.position_sticky {position: sticky;	top: 100px;}
			.container { max-width: 96%;}
		}
		
		@media(min-width:1200px){
			.sticky-active img.logo {height: 40px;}
			br {display: block;}
			
			.btn-common.btn--lg{font-size: 18px;padding: 14px 25px;height: 56px;}
			br{display: block;}

		}

		@media(min-width:1400px){
			header nav .nav-link { font-size: 16px;}
			
		}
		
		@media(min-width:1900px){
			.container--narrow {  max-width: 1600px;}
		}
		@media(min-width:1500px){
			section p {font-size: 20px;}
		 }

		@media(max-width:1440px){
			.logo-pill { width: 210px;}

			.section__head p {font-size: 16px;}
			body .why-card h4 { font-size: 20px !important;}

			body .brands .item, body .trans_model .why-card p, body .box p, body .feature-text, body .blog p.card-text, body .faq-answer, body .service-card p, body .list_sec p, body .step-bg p, body .guarantee .feature-text, body .testimonial-card p {font-size: 16px !important;}
		
		}		
		@media(max-width:1300px){
			img.logo { height: 34px;}
			header nav .nav-link { font-size: 14px;}
			    .sticky-active img.logo {   height: 22px;    }
			    header nav .nav-link {   font-size: 13px;  }
		}
		
		@media(max-width:991px){
			.section__head h2{font-size:35px}
			.section__head p {font-size: 16px;margin-top: 15px;}
			.mob-block {display: block;}
			.desk-block {display: none;}
			.container { max-width: 100%;}
			ul.navbar-nav {padding-top: 20px;}
			.result_your .your_head h3 { font-size: 22px !important;}
		}
		
		@media(max-width:767px){		
			.hero-section { padding-top: clamp(110px, 4vw, 90px);}
			
			body .why-card h4 { font-size: 16px !important;}
			 .container {max-width: 100%;}        
			.btn-common-primary {padding: 10px 14px; font-size: 15px;} 
			  h2 {font-size: 23px;}
			button:focus:not(:focus-visible) {box-shadow: none;}
		    .navbar-toggler:focus {box-shadow: none;}
			.header_btn {display: none !important;}
			img.logo { height: 25px;}
			.faq-sidebar-card { padding: 20px;}
			 .section__head h2 { font-size: 27px;    }
			.wow { animation: none !important; visibility: visible !important; transform: none !important;  }
			
			/*----industry card  ---*/
			body .why-icon { width: 35px; height: 35px;}
			body .why-card h4 { margin-top: 1.2rem !important; line-height: 1.4;}
			body .icon_arrows {  width: 30px; height: 30px;}
			
			.result_common .hide-mobile { display: none;}
			body .result_common .justify-content-between {justify-content: center !important;}
			.result_common .card-dark { text-align: center;}
			.result_common .section__head { text-align: center;}

			body .do_icon { width: 40px;}		
			

			
		}
		





    </style>
	
<!-- script for smooth scrolling page -->	
<script src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/js/lenis.min.js"></script>
<script>
const lenis = new Lenis({
  duration: 2,
  smoothWheel: true,
  smoothTouch: true,
  touchMultiplier: 2,
});

function raf(time) {
  lenis.raf(time);
  requestAnimationFrame(raf);
}

requestAnimationFrame(raf);
</script>

	</head>
	<body>
		<!-- =============== HEADER =============== -->
			<header id="mainHeader">
					<nav class="navbar navbar-expand-lg navbar-dark  py-3 sticky-top">
						<div class="container container--narrow">

						<!-- Logo -->
						<a class="navbar-brand fw-bold" href="https://codebrewdev.wpengine.com/viaens">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/logo.webp" alt="Logo" class="logo">
						</a>

						<!-- Mobile Toggle -->
						<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
							<span class="navbar-toggler-icon"></span>
						</button>

						<!-- Menu -->
						<div class="collapse navbar-collapse justify-content-end" id="mainNav">
							<ul class="navbar-nav align-items-lg-center gap-xl-4">

							<li class="nav-item">
								<a class="nav-link" href="https://codebrewdev.wpengine.com/viaens-brands/">For Brands</a>
							</li>

							<li class="nav-item">
								<a class="nav-link" href="https://codebrewdev.wpengine.com/viaens-agency/">For Agencies</a>
							</li>
							

							
													

							<!-- Dropdown -->
							<li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
								Services
								</a>
								<ul class="dropdown-menu">
									<li><a class="dropdown-item" href="https://codebrewdev.wpengine.com/viaens-editorial/">Guest Posts</a></li>	
								<li><a class="dropdown-item" href="https://codebrewdev.wpengine.com/viaens-niche-edits/">Niche Edits</a></li>
									<li><a class="dropdown-item" href="https://codebrewdev.wpengine.com/viaens-premium-media/">Premium Media Placements</a></li>
									<li><a class="dropdown-item" href="https://codebrewdev.wpengine.com/viaens-international-authority/">International Authority Campaigns</a></li>
									<li><a class="dropdown-item" href="https://codebrewdev.wpengine.com/viaens-brand-mentions-authority-signals/">Brand Mentions</a></li>
									<li><a class="dropdown-item" href="https://codebrewdev.wpengine.com/viaens-content-writing/">Content Writing</a></li>
								
									
								
								
								
								</ul>
							</li>
								<li class="nav-item">
								<a class="nav-link" href="https://codebrewdev.wpengine.com/viaens-ai-seo/">AI Seo</a>
							</li>
								
							<li class="nav-item"><a class="nav-link" href="https://codebrewdev.wpengine.com/viaens-how-we-work/">How We Work</a></li>
							<li class="nav-item"><a class="nav-link" href="https://codebrewdev.wpengine.com/viaens-about-us">About Us</a></li>	

<!-- 							<li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle" href="https://codebrewdev.wpengine.com/viaens-about-us/" role="button" data-bs-toggle="dropdown">About Us</a>
								<ul class="dropdown-menu">
									<li><a class="dropdown-item" href="https://codebrewdev.wpengine.com/viaens-about-us/">About Viaens</a></li>	
									<li><a class="dropdown-item" href="https://codebrewdev.wpengine.com/viaens-how-we-work/">How We Work</a></li>								
								</ul>
							</li> -->

							</ul>
								<div class="d-flex header_btn ms-5">
									<!-- <button class="btn-common btn--lg btn-common-primary ">
										<span>Get in touch</span>
										<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										</span>
									</button> -->

									<a class="btn-common btn--lg btn-common-primary " href="https://codebrewdev.wpengine.com/viaens-contact-us/">
										<span>Get in touch</span>
										<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										</span>
</a>
								</div>
								
						</div>

						</div>
					</nav>
			</header>
		<script>
const header = document.getElementById("mainHeader");

window.addEventListener("scroll", () => {
    
    if (window.scrollY > 50) {
        header.classList.add("sticky-active");
    } else {
        header.classList.remove("sticky-active");
    }

});
</script>



