<?php
/**
 * Template Name: Viaens International Authority
 *
 */
?>

<?php get_header('viaens'); ?>
<style>  
html {scroll-behavior: smooth;}
/*---------bannner sec -----*/
.hero-section { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/international_bg.webp"); background-size: cover; background-position: top center;}
.hero-section .btn-nobg { background: transparent; border: solid 1px #0085ff; box-shadow: none;}
h1.hero-title { font-weight: 300 !important;}	
.stat-num {line-height: 1; font-size: clamp(28px, 2.5vw, 38px); font-weight:500; }
.stat-label { font-size: 16px; color: #b3b3b3; margin-top: 7px;}	
p.banner_sub_head { font-size: clamp(20px, 2.2vw, 24px);  font-weight: 500;}
p.hero-subtitle {color: rgba(255, 255, 255, 0.9); font-weight: 300; font-size: clamp(16px, 1.8vw, 20px);}	
.banner-btn {margin: calc(1rem + 2vw) 0;}
.banner_numb:after { content: ""; position: absolute; right: 13px; height: 100%; width: 1px; background: #2c2c2c; top: 0;}
.banner_numb {position: relative; padding-right: 2rem;}	
.stat-item:last-child .banner_numb { padding-right: 0rem;}	
.stat-item:last-child .banner_numb:after {display:none;}
.banner_inner { margin-bottom: calc(0.8rem + 1vw);}	
	.d-hide {display:none;}
/*--- seo ---*/
.seo { background-image: linear-gradient(113deg, #cee9ff -2%, #96d6ee 95%);}
.seo_bg { border-radius: 20px; background-color: #fff;  padding: clamp(16px, 5vw, 50px) clamp(14px, 3vw, 45px);}
.seo_loca p { font-size: clamp(20px, 1rem + 0.8vw, 28px); line-height: 1.3; font-weight: 600; margin-top: calc(1.5rem + 0.3vw);  margin-bottom: calc(2rem + 0.3vw);}
	
/*---- benefit  section -- */
.benefit_icon {width: 40px; height: 40px;  border-radius: 6px; background-color: #018cff; display: flex; align-items: center;  justify-content: center; margin-bottom: calc(1rem + 0.3vw);}	
.benefit_card { border-radius: 20px; border: solid 0.7px rgba(255, 255, 255, 0.1);  background-color: rgba(255, 255, 255, 0.05);  height: 100%;  padding: calc(1rem + 0.5vw);}
.benefit_card h4 { font-size: clamp(20px, 2.2vw, 24px);}	

/*------- built ------*/
	
.built-wrapper {background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/built_CTA_bg.webp");    background-repeat: no-repeat;
    background-position: center; background-size: cover;  display: flex; align-items: center; padding: calc(2rem + 2vw) calc(1.4rem + 1vw);  color: #fff;  border-radius: 20px;    margin-top: calc(1rem + 3vw);  column-gap: 1rem;  justify-content: space-between;}		
.built_head h3 { font-weight: 500;}	
	
/*-------- campaign -------*/
section.section.campaign { padding-bottom: 0px;}	
.campaign-scroll-track, .campaign--mobile {background-image: linear-gradient(to bottom, #fff, #d6e3ee);}	
.campaign .circle-wrapper { width:1280px; height:1280px; border-radius:50%; border:1px solid #d8d8d8; position:relative; margin:20px auto;  }
.ring { position:absolute; inset:0; transform:rotate(var(--rotation, 0deg)); transform-origin:center; transition:transform 650ms cubic-bezier(0.2, 0.8, 0.2, 1); z-index:1; }
.step { position:absolute; top:50%; left:50%; width:120px; height:120px; transform:translate(-50%, -50%) rotate(var(--angle)) translateY(calc(-1 * var(--radius, 250px))); }
.step-inner { width:135px; text-align:center; position:relative; transform:rotate(calc(-1 * var(--rotation, 0deg))); transition:transform 650ms cubic-bezier(0.2, 0.8, 0.2, 1); }
.num { width:50px; height:50px; border-radius:999px; border:1px solid #bfc6d6; background:#fff; color:#2f3a4a; display:inline-flex; align-items:center; justify-content:center; font-size:20px; font-weight:700; margin:0 auto; }
.label { margin-top:8px; font-size:15px; line-height:1.15; color:rgba(0, 0, 0, 1); max-width:90px; margin-left:auto; margin-right:auto; }
.step.active .num { background:rgba(1, 140, 255, 1); border-color:rgba(1, 140, 255, 1); color:#fff; box-shadow:0 10px 22px rgba(13, 110, 253, 0.25); }
.step.active .label { color:#1f2a3a; font-weight:700; visibility:hidden; }
.step-indicator { position:absolute; left:50%; top:52px; width:2px; height:calc(var(--radius, 250px) - 530px); background:rgba(1, 140, 255, 1); transform:translateX(-50%); opacity:0; transition:opacity 200ms ease; }
.step-indicator::after { content:""; position:absolute; left:50%; bottom:-6px; width:12px; height:12px; background:rgba(1, 140, 255, 1); transform:translateX(-50%) rotate(45deg); border-radius:2px; }
.step.active .step-indicator { opacity:1; }
.center-content { position:absolute; left:50%; top:22%; transform:translate(-50%, -50%); z-index:2; width:520px; text-align:center; }
.center-content p { margin:8px 0 0; color:rgba(0, 0, 0, 1); font-size:18px; line-height:1.5; }
.audit-card { margin:22px auto 0; width:300px;  position:relative; overflow:hidden; }
.audit-row { position:absolute; inset:16px 16px auto 16px; display:grid; grid-template-columns:repeat(3, 1fr); gap:10px; }
.thumb { height:90px; border-radius:6px; border:1px solid #eef0f6; background:linear-gradient(#f9fafc, #f3f6ff); position:relative; }
.thumb-img { width:100%; height:100%; object-fit:cover; border-radius:6px; display:none; }
.thumb-label { position:absolute; left:10px; right:10px; bottom:12px; font-size:11px; color:#4b5563; text-align:left; }
.magnifier { position:absolute; left:50%; top:62px; width:44px; height:44px; transform:translateX(-10px) rotate(-12deg); border-radius:50%; border:3px solid rgba(40, 70, 160, 0.25); }
.magnifier::after { content:""; position:absolute; right:-10px; bottom:-10px; width:22px; height:5px; background:rgba(40, 70, 160, 0.25); transform:rotate(45deg); border-radius:3px; }
.arrow { position:absolute; top:28%; transform:translateY(-50%); width:50px; height:50px; border-radius:999px; border:1px solid #d8d8d8; background:rgba(255, 255, 255, 0.9); cursor:pointer; z-index:3; font-size:18px; display:grid; place-items:center; user-select:none; }
.audit-card img { max-width: 100%; height: 145px;}
.step.active .step-inner { transform: rotate(0deg);}
div#ring {--radius: 708px !important;}
.circle-hidden { height: 640px; overflow: hidden; padding-top: 100px;}
	
.campaign .center-content h3 { margin: 0; letter-spacing: 0.1px; color: rgba(0, 0, 0, 1); font-weight: 600;  font-size: clamp(24px, calc(1.5rem + 1vw), 44px) !important;}
.step-inner {transform: rotate(-3deg);}
.step.active .num {margin-top: 16px;}
.arrow-right { right: 12%;}
.arrow-left { left: 12%;}
.campaign_slide.mobile-screen {display:none;}
.c_content { text-align: center;}
.c_img img {display: inline-block !important; height: 170px;}
.c_content {text-align: center; margin-bottom: 70px;  margin-top: 20px;}
.c_content h2 { margin-top: 40px; font-size: 30px;}
.c_content p {font-size:16px;}
.campaign_slide .slick-prev { left: 49%; transform: translateX(-60px) !important;}
.campaign_slide .slick-prev:before {background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left.svg") !important; content: "";
    height: 66px; width: 66px; display: inline-block; background-size: cover !important;}
    .campaign_slide .slick-next:before {background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right.svg") !important; content: "";
    height: 66px; width: 66px; display: inline-block; background-size: cover !important;}
.campaign_slide .slick-next { left: 51%; transform: translateX(10px) !important;}
.campaign_slide .slick-prev, .campaign_slide .slick-next { top: auto; bottom: 100px; transform: none;}
.campaign_slide { padding-bottom:90px;}	
	
/*------- who it ------*/
	
.who_icon img {border-radius: 10px; width: 100%;}
.who_icon {margin-bottom: calc(1rem + 0.3vw);}	
.who_card { border-radius: 20px; border: solid 0.7px #e0edf8; background-color: #f3faff; padding: clamp(12px, 0.3rem + 0.6vw, 20px); height:100%;}
.who_card h4 { font-size: clamp(20px, 2.2vw, 24px);}
/*----- Trusted band slider ---*/
.result_common { overflow: hidden;}	
section.section.result {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/speaker.webp") !important;  background-size: cover !important;
    background-position: bottom center !important; padding-bottom: calc(3.6rem + 3vw);}
.card-dark {backdrop-filter: blur(58px); background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 48px;}
.car-img img {border-radius: 79px;}	
.game-inner .d-flex.justify-content-between.my-3 {gap: 16px;}
.result .carousel-item h4, .result .slide-item  h4 {margin-bottom: 0.5rem; margin-top: 1.3rem; font-size: clamp(18px, calc(1rem + 0.6vw), 24px) !important;}
.game-inner strong {font-size: clamp(20px, calc(1rem + 0.6vw), 38px) !important; font-family: 'Satoshi-Black';}
.game-inner small {font-size: 1rem;}
.control-arrow {position: relative; text-align: center;  margin-top: 4rem;}
.control-arrow .carousel-control-next, .control-arrow .carousel-control-prev { position: static; width: 57px;  height: 57px; border: 1px solid #fff;
    border-radius: 50%; line-height: 67px; text-align: center; margin: 0 0.5rem; opacity: 9;}
.control-arrow button { display: inline;  width: auto;}
.control-arrow .carousel-control-next-icon, .control-arrow .carousel-control-prev-icon { width: 1.5rem;  height: 1.5rem;}
.car-img { margin-bottom: 0.6rem;  margin-top: 1.6rem;}
.result .client_reten * {color: #fff !important;}
.stat-num span.plus { font-size: clamp(18px, calc(1rem + 0.6vw), 30px); vertical-align: top; margin-left: 0.4rem;}
.stars {color: #F7871B; font-size: 16px; letter-spacing: 2px;  margin-bottom: 0px;}
.profile { display: flex; align-items: center; gap: 12px;  margin-top: 5px; border-top: 1px dashed rgba(192, 205, 216, 1);  padding-top: 15px;}
.profile img { width: 45px; height: 45px;border-radius: 50%; object-fit: cover; }
.business-growth {background: #ffffff; border-radius: 12px; padding: 16px; margin-top: 15px; display: flex; justify-content: space-between; align-items: flex-end;  box-shadow: -1px 5px 7px #ccc;}
.growth-value {font-size: clamp(18px, calc(1rem + 0.6vw), 46px) !important; font-weight: 600; font-family: 'Satoshi-Black';}
.case-study-slider .slide-item { margin: 0 14px;}
.case-study-slider .slick-list { margin: 0 -14px;}
.client_reten { margin-top: 7rem;}
.case-study-slider { position: relative;  padding-bottom: 60px; /* space for arrows */}
.view_case {position: relative;}
.move-btn .btn-common-primary {position: absolute; pointer-events: auto; white-space: nowrap; width: max-content;  height: auto; flex-shrink: 0;  padding: 14px 25px;  text-decoration: none;
   top: 50%; left: 50%; transform: translate(-50%, -50%); opacity:0;}
	.card-dark:hover .move-btn .btn-common-primary {opacity:1;}
.card-dark {  position: relative;}
.card-dark:hover .car-img img {opacity:0.4;}
.result .stat-label {  color: rgba(255, 255, 255, 0.8) !important;}		
/* Position arrows container */
.case-study-slider .slick-prev,
.case-study-slider .slick-next { top: auto;  bottom: 0; transform: none;}
/* Center both arrows */
.case-study-slider .slick-prev { left: 49%; transform: translateX(-60px);}

.case-study-slider .slick-next {left: 51%; transform: translateX(10px);}

.result .slick-next:before {background:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right-arrow.svg") !important;     content: "";
    height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}
.result .slick-prev:before {background:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left-arrow.svg") !important;     content: "";
    height: 66px;width: 66px; display: inline-block; background-size: cover !important;}
	

		
/*--- guarantee--*/
.do-card { padding: calc(1.3rem + 0.5vw); border-radius: 10px;  border: solid 1px rgba(0, 0, 0, 0.1);  background-color: #fff;}
.do-card p { font-weight: 600; text-transform: capitalize;}	
/*--- testimonial card --*/
.testimonial-card {  border: none;   border-radius: 16px;   padding: 24px;   height: 100%;   box-shadow: 0 6px 14px rgba(0,0,0,0.06);  }
.box-slide {margin-bottom: 30px  !important;  margin-top: 30px;}
.testimonial-card p.mt-3 {font-size: 1rem; color: #000;  font-weight: 500;}
.testimonial-card span.text-success.fw-bold {color: rgba(96, 204, 31, 1) !important; font-size: 18px;  font-family: 'Satoshi-Black';}
.triangle {display: inline-block;  width: 0;  height: 0; margin-right: 0px; border-left: 6px solid transparent; border-right: 6px solid transparent;
    border-bottom: 10px solid #60CC1F; position: relative; top: -1px;}
.testimonial-card { display: flex; flex-direction: column; height: 100%;}
.testimonial-card p.mt-3 { flex: 1;}
.testimonial-card.bg-light {background: rgba(242, 249, 255, 1) !important;}
.testimonial-slider .testimonial-card {margin: 0 10px;}
.testimonial-slider .slick-track { display: flex !important;}
.testimonial-slider .slick-slide {display: flex !important; height: auto !important;}
.testimonial-slider .slick-slide > div { display: flex; width: 100%;}
.testimonial-slider .slick-list {margin: 0 -10px;}
.testimonial-slider .slick-prev {left: 49%; transform: translateX(-60px) !important;}
.testimonial-slider .slick-next {left: 51%;transform: translateX(10px) !important;}
.testimonial-slider .slick-prev, .testimonial-slider .slick-next {top: auto; bottom: 0; transform: none;}
.testimonial-slider .slick-prev:before {
    background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block; background-size: cover !important;}
.testimonial-slider .slick-next:before {
    background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right.svg") !important; content: ""; height: 66px; width: 66px; display: inline-block; background-size: cover !important;}
.testimonial-slider { padding-bottom: 50px; margin-bottom:20px;}
.bg-yellow {background: rgba(250, 253, 236, 1);}
.bg-cryon {background: rgba(222, 255, 253, 1);}
.ourclient .control-arrow .carousel-control-next, .ourclient .control-arrow .carousel-control-prev {    
    border: 1px solid rgba(0, 0, 0, 1);}
.ourclient .carousel-control-prev-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0'/%3e%3c/svg%3e");
}		
.ourclient .carousel-control-next-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M4.646 1.646a.5.5 0 0 0 0 .708L10.293 8l-5.647 5.646a.5.5 0 0 0 .708.708l6-6a.5.5 0 0 0 0-.708l-6-6a.5.5 0 0 0-.708 0'/%3e%3c/svg%3e");
}
.ourclient .carousel-item {padding: 22px 0;}
.ourclient .control-arrow { margin-top: 3rem;}	
/*--- Blog ---*/
.blog .card.h-100.shadow-sm {border: 0.78px solid rgba(255, 255, 255, 1); background: rgba(242, 249, 255, 1); box-shadow: 0px 3.91px 11.72px 0px rgba(0, 0, 0, 0.1);
    padding: 10px; border-radius: 12px;}
.blog span.badge.badge-custom.text-white {background: rgba(1, 140, 255, 1); font-size: 12px; font-weight: 500;  border-radius: 6.21px;}
.blog span.card-meta { font-size: 12px; font-weight: 500;}
.blog span.card-meta img { position: relative;  top: -2px;}
.blog h5.card-title {font-size: clamp(18px, calc(1rem + 0.6vw), 24px); line-height: 1.3;}
.blog p.card-text {font-size: clamp(16px, calc(1rem + 0.6vw), 18px);}
.blog .card-body {display: flex; flex-direction: column;}
.blog .card-text { flex-grow: 1;}
.learn-more:hover .transition-all {margin-left:0px; }
a.learn-more {font-size: 18px; font-weight: 600;  text-decoration: none;}
.blog .card-img-top { height: 245px; border-radius: 12px;  object-fit: cover;}
.slick-post-slider .slick-prev {left: 49%; transform: translateX(-60px) !important;}
.slick-post-slider .slick-next {left: 51%;  transform: translateX(10px) !important;}
.slick-post-slider .slick-next:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}
	.slick-post-slider .slick-prev:before {  background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}
.slick-post-slider .slick-prev, .slick-post-slider .slick-next {top: auto;  bottom: -45px;  transform: none;}	

	
.speaker_loud { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/numberbg.webp") !important;   background-size: cover !important;
    background-position: bottom center !important;   }	
.publisher_card {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/edtorial_bg.webp");  background-size: cover !important;
    background-position: bottom center !important; height:100%; border-radius: 40px;  padding: calc(1.4rem + 1vw);}	
.country_card {  border-radius: 11.1px;  box-shadow: 5.5px 5.5px 5.5px 0 rgba(0, 0, 0, 0.1); background-color: #fff;    padding: calc(0.1rem + 0.5vw);
    display: flex;  align-items: center; column-gap: 1rem;  border: solid 1.4px #c2d2e2;  background-image: linear-gradient(to right, #d7dfe5, #fff);}
	
.country_flag { width: 51px; height: 51px;  display: flex;  align-items: center;  justify-content: center;}	
.country_card p {font-size: clamp(16px, 0.9vw, 18px);  margin-bottom: 0; font-weight: 600;  width: calc(100% - 51px);}	
h4.additional { font-weight: 600; margin-top: calc(1rem + 1.5vw); font-size: clamp(20px, calc(18px + 0.45vw), 26px);}
p.country_subhead { font-size: clamp(20px, calc(1.125rem + 0.4vw), 24px); color:#161616; font-weight:500;}	
	
/*----Service Type ---- */
.services_card {border-radius: 20px; box-shadow: 8px 7px 0 0 rgba(0, 0, 0, 0.08); border: solid 1px #dce7f1;  background-color: #fff; height: 100%;  padding: calc(0.7rem + 1vw);}
.services_card h4 {font-weight: 600; font-size: clamp(20px, calc(1rem + 0.6vw), 24px);}	
.services_card p { font-size: clamp(16px, calc(1rem + 0.5vw), 22px);}
.services_img { margin-bottom: calc(0.6rem + 1vw);}	
	
/*----Brand  ---- */
.brand_agency {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/brandbg.webp") !important;  background-size: cover !important;
    background-position: bottom center !important; padding-bottom:calc(5rem + 4vw);}	
.brand_details { height: 100%;}	
.brand_details h4 { font-size: clamp(20px, calc(1.40rem + 0.09vw), 24px); font-weight: bold;}
.brand_details p { font-weight: 300; color: rgba(255, 255, 255, 0.9);}	
.brand-slider .slide-item { margin: 0 14px;}
.brand-slider  .slick-list { margin: 0 -14px;}	
.brand-slider .slide-item {  height: 100%;}
	.brand-slider .slide-item:hover .brand_card {border-top: 1px solid #018cff;}
.brand_card {  display: flex; flex-direction: column; border-top: 1px solid #1a1a1a; padding-top: 20px; }

.brand_details {  flex: 1;}
.brand_agency .slick-track {  display: flex !important;}
.brand_agency .slick-slide { height: inherit !important;}
.brand_agency .slick-slide > div { height: 100%;}	
.brand_details { margin-bottom: calc(1rem + 1vw);}	
.brand_agency .slick-slide img {width:100%; border-radius:20px;}
.brand-slider .slick-prev {right: 150px; transform: translateX(20px);    left: inherit;}
.brand-slider .slick-next {  right: 50px;  transform: translateX(10px);  left: inherit;}
.brand-slider .slick-prev:before, .brand-slider .slick-next:before {  height: 64px;  width: 64px;}
.brand-slider .slick-next:before {    background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right-arrow.svg") !important;
		content: "";  height: 66px;  width: 66px;  display: inline-block;  background-size: cover !important;}
.brand-slider .slick-prev:before {    background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left-arrow.svg") !important;
		content: "";  height: 66px;  width: 66px;  display: inline-block;  background-size: cover !important;}
.brand-slider .slick-prev, .brand-slider .slick-next { top: auto; bottom: -60px; transform: none;}	
/*----gurantee ---- */
.gurantee {background-image: linear-gradient(113deg, #fff -3%, rgba(1, 140, 255, 0.2) 100%);}	
/* ── FAQ ── */
section.faq-section {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/faqbg.webp") !important;  background-size: cover !important;
    background-position: center center !important;}
.faq-item {border: 1px solid rgba(0,0,0,.1);  border-radius: 10px;  margin-bottom: 20px; overflow: hidden;  border: 1px solid rgba(245, 245, 245, 0.1);
    background: rgba(255, 255, 255, 0.1); padding:18px 22px 18px; cursor:pointer;}

.faq-answer {display: none; font-size: clamp(16px, calc(1rem + 0.6vw), 20px); line-height: 1.6; padding-top: 10px; font-weight:300;}
.faq-item.open .faq-answer {  color:rgba(255,255,255,0.8);}
.faq-item.open .faq-icon {transform:rotate(45deg);}
.faq-icon {font-size: 37px; transition: transform .25s; line-height: 1;  color: rgba(255, 255, 255, 1); font-weight:200;}
.faq-sidebar-card {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/faq_bg.webp") !important;  background-size: 100% 100% !important;
    background-position: top center !important; border-radius:14px; padding:38px;}
.faq-avatar-group {display:flex; gap:-6px;}
.faq-avatar {width:44px; height:44px; border-radius:50%; background:var(--purple); border:2px solid #fff; display:flex; align-items:center; justify-content:center; font-size:16px; font-weight:700; color:#fff;}
.faq-question {font-size: clamp(18px, calc(1rem + 0.6vw), 24px); font-weight: 600; display: flex;justify-content: space-between; align-items: center;}
.cta-avatar img {height: 120px; border-radius: 50%;}
.faq-sidebar-card h5 {font-size: clamp(25px, 2.2vw, 40px); margin-top: 9.5rem;}
.faq-sidebar-card  a.btn-common { font-size: 18px;}
.authority_gap	{background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/authority_gap.webp"); background-size: 100% 100%; background-position: top right;  background-repeat: no-repeat;}	
.ready span { background:#fff; box-shadow: 0px 4.91px 9.81px 0px rgba(20, 27, 52, 0.04);  border-radius: 24px;  padding: 9px 18px;
    font-size: 18px; font-weight: 500; margin-bottom: 5px;  display: inline-block;  margin-top: 6px;}

/* ── why_matter ── */
.why_matter { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/multiple_market.webp") !important;  background-size: cover !important;
    background-position: top center !important;}
/* ── why_matter ── */
    /*- Responsive css */    
	@media (min-width: 1024px) {
		.campaign-scroll-track { height: calc(5 * 100vh); position: relative; } 
		.campaign-scroll-track > .section.campaign {position: sticky;top: 89px;z-index: 2;	}
		.campaign-scroll-track .circle-hidden {height: 640px;overflow: hidden;padding-top: 100px;}
		.campaign .arrow { display: none !important; }
		.campaign--mobile { display: none; }
		
		h4.additional { width: 85%;}		
		
		}
   
		@media (min-width:992px){
			    .position_sticky {  position: sticky;    top: 100px;    }
			.seo_left {padding-right: calc(1.5rem + 1vw);}
		}
		
	@media (min-width:768px){
			.built_head {width: calc(100% - 650px);
		}

		}

	
	 @media (min-width:1400px) and (max-width:1900px){
		 
         .arrow {top: 40%;}
        .campaign .circle-wrapper { width: 960px; height: 960px;}
        div#ring { --radius: 548px !important;}
        .step-indicator {height: calc(var(--radius, 250px) - 430px);}
        .center-content {  top: 30%;}
}
	@media (min-width:1024px) and (max-width:1399px){
		
   		 .arrow {top: 40%;}
        .campaign .circle-wrapper { width: 750px; height: 750px;}
        div#ring { --radius: 422px !important;}
        .center-content {  top: 36%;}
        .step-indicator { height: calc(var(--radius, 250px) - 350px);}

}
	@media (min-width:1400px){
	 .game-inner {padding-top: 1rem;  padding-bottom: 1rem;}
        .game-inner p.small { font-size: clamp(18px, calc(1rem + 0.6vw), 20px) !important; margin-bottom:10px; display:inline-block;}
        .game-inner strong {font-size:38px !important;}
        .game-inner .car-img { margin-top: 2rem; margin-bottom:0px;}
		
	}
	@media (min-width:1800px){
		.game-inner { width: 90%;}
	}
	
		@media (max-width:1200px){
    		.banner_inner { margin-top: calc(0.6rem + 2vw);}

		}
		   @media (max-width:1400px){
		   .game-inner small {font-size: 14px;}
}
		@media (max-width:992px){
			.blog { padding-bottom: 7rem;}
			.stats_num_box { padding-right: calc(1rem + 1vw); text-align: center; padding-left: calc(1rem + 1vw); height: 100%; display: flex; flex-direction: column; align-items: center;
    justify-content: center; margin:0px;}			
		.process-slider-wrap { width: 100%;}
		.country_cover { margin-top: 30px;}
		.publisher_card { padding: calc(2rem + 1vw);}
		h4.additional.text-primary { margin-bottom: 0;}	

		}
 
	@media (max-width:1024px){
		.d-hide {display:flex;}
		.m-hide {display:none;}
	 .campaign-scroll-track.hide-screen {display:none;}
	    .campaign_slide.mobile-screen {  display: block;    }
		body .campaign.campaign--mobile { padding-bottom: calc(1rem + 1vw);    }
		 .game-inner small { font-size: 12px;}
		
		.move-btn .btn-common-primary { position: static;  transform: inherit;  opacity:1; }
		div#move-btn { margin-top: 40px; margin-bottom: 20px;}

	}
      @media (max-width:980px){
	 .slick-slide img { display: inline-block !important; }
	
	div#move-btn a {display: block !important; position: static !important; transition: inherit !important;}
	}
      @media (max-width:767px){
		  .banner-btn a { width: 100%; text-align: center; margin: 10px 0; }
		  .stats_num_box { border-right: none; border-bottom: 1.18px solid #2c2c2c; padding-bottom: 15px; padding-top: 15px; padding-right: 0; padding-left: 0; }
		  .hero-section .stat-item {   margin-right: 2% !important;   margin-left: 2% !important;   width: 46%;    }
		  .banner_stats { margin-top: 10px;}
		  .banner-btn { margin-top: 5px;}
		  .banner_numb { border-bottom: 1px solid #2c2c2c;    padding-bottom: 15px;  }
		  .banner_numb:after {display:none;}
		  
		  .built-wrapper { flex-wrap: wrap;  row-gap: 1.5rem;    padding: calc(1.5rem + 1vw) calc(1.5rem + 1vw); }
		  
		    .campaign_slide { padding-bottom: 60px;}
            .campaign_slide .slick-prev, .campaign_slide .slick-next { bottom: 72px;}
            .c_content h2 {  margin-top: 25px;}
            .c_content h2 { font-size: 24px;}
		  
		  .game-inner .d-flex.justify-content-between.my-3 { gap: 30px;}
			.game-inner small {font-size: 14px;line-height: 1.3; min-height: 30px;  display: inline-block;}
		  
		  div#move-btn a { text-align: center; margin:0px;}
		  div#move-btn { text-align: center; display: block;}
		  div#move-btn a { margin-top: 15px !important;  display: inline-block !important;}
		  .car-img {margin-top: 10px; }
		  
		  .brand-slider .slick-prev {  transform: translateX(-65px); }
		  .brand_agency { padding-bottom: calc(7rem + 4vw);}
		  
		  .testimonial-slider { padding-bottom: 30px;}		  
		  .result .stat-item{border-right:none;}
		  .result .stat-item {border-bottom: 1px solid #626262;}
		  
		  .brand_details h4 {font-size:18px;}
		  .services_card h4 {font-size:18px;}
		  .services_card p {font-size:16px;}
		  
		  .built_head h3 {font-size: 22px; margin-bottom: 0;}
		  
		  .faq-sidebar-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/mobile-fq.webp") !important;}
		   .faq-sidebar-card  a.btn-common { font-size: 14px;}
		  .faq-sidebar-card h5 { margin-top: 5.5rem; }
		  .faq-answer {font-size:14px !important;}
		  .faq-question { font-size: 16px; } 
		   .faq-space {margin-top:20px;}
		   .faq-section .section__head { margin-bottom: 1rem;}            
		  .faq-question {font-size: 16px;}
		  .faq-answer {font-size:14px !important;}
		  .faq-sidebar-card {padding: calc(1.5rem + 1vw);}
		  .faq-icon { font-size: 26px;}
		  
		  .slick-next:before, .slick-prev:before {  height: 50px !important; width: 50px !important;}
		  .slick-next { left: 50% !important;}
		  .slick-prev { left: 50% !important;}
		  
		  .result_common  p.mb-2.text-primary { margin-top: 0;}

        }
	
	

</style>

<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->
<section class="section hero-section text-white">
    <div class="container container--narrow">
        <div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
            <div class="col-12 col-lg-6 ">
                <div class="banner_inner  ">
                    <h1 class="hero-title mb-lg-3"> <span class="text-primary"><b>International Authority Campaigns</b></span> - Build Multi-<br> Market SEO Authority</h1>
					<p class="banner_sub_head">Scale DR Growth Across Europe, LATAM & High-CPC Markets</p>				
                    <p class="hero-subtitle mb-0">viaENS delivers geo-targeted campaigns through SEO-Focused Digital PR & Authority Building, helping brands scale visibility across multiple markets.</p>
                        <div class="d-inline-block banner-btn">
                            <div class="d-md-flex justify-content-center gap-4 ">
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary ">
                                    <span> Get Geo Campaign Plan</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
                                <a href="#process" class="btn-common btn--lg btn-common-primary btn-nobg m-hide">
                                    <span>See How It Works</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
								 <a href="#process1" class="btn-common btn--lg btn-common-primary btn-nobg d-hide">
                                    <span>See How It Works</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
                            </div>
                    </div>
                </div>
				<div class="d-inline-block banner_rank w-100">					
						 <div class="row g-0 wow animate__ animate__fadeIn  g-4" data-wow-duration="1s" data-wow-delay="0.2s" style="visibility: visible; animation-duration: 1s; animation-delay: 0.2s; animation-name: fadeIn;">  
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">2,500 +</div>
									<div class="stat-label">Publishers</div>								
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">20 +</div>
									<div class="stat-label">Markets</div>								
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">50M+</div>
								<div class="stat-label">Audience Reach</div>							
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">100+ </div>
									<div class="stat-label">Industries Served</div>							
								</div>

							</div>
						</div>
					</div>				 
            </div>
        </div>
    </div>

</section>

<!-- ═══════════════════════════════════════════════════════
    Internation SEO
════════════════════════════════════════════════════════ -->
<section class="section seo ">
     <div class="container container--narrow">
		 	<div class="seo_bg">
            	 <div class="align-items-center  row g-4 wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
					<div class="col-12 col-lg-7 ">
						<div class="seo_left">
							<div class="section__head mb-0">
								<h2>Why International SEO Needs Localized Link Building</h2>
								<p class="section-subtitle mb-0 mt-3">Most link building focuses on US and UK markets—where competition is saturated and authority is harder to build. Non-English markets offer faster growth, lower competition, and scalable visibility across Europe, LATAM, and emerging regions.</p>						

							</div>
							<div class="seo_loca">
									<p><span class="text-primary">Localized link building is a key international SEO strategy that helps build backlinks in regional markets and improve search visibility.</span></p>
									<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary ">
											<span> Get Geo Campaign Plan</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
														</span>
										</a>
							</div>
					 </div>

					</div>
					 <div class="col-12 col-lg-5 ">
						<div class="seo_need">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/international.webp" alt="International SEO">

						</div>	
					</div>
		 	</div>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
    Placement
════════════════════════════════════════════════════════ -->
<section class="section benefit text-white dark-bg">
     <div class="container container--narrow">
             <div class="row wow animate__animated animate__fadeIn align-items-center"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-md-8 mx-auto text-center">
                    <div class="section__head">
                        <h2>Benefits (What You Can Expect)</h2>
                    </div>	
                </div>
		 	</div>
		 	
		 	<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                <div class="col">
                    <div class="benefit_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="benefit_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/benft1.webp" alt="icon">
						</div>
						<h4>Global Organic Reach</h4>
						<p>Helps your website rank across multiple countries by improving international search visibility.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="benefit_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="benefit_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/benft2.webp" alt="icon">
						</div>
						<h4>Beyond US & UK SEO</h4>
						<p>Reduces reliance on saturated US/UK SERPs and unlocks faster growth in global markets.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="benefit_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="benefit_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/benft3.webp" alt="icon">
						</div>
						<h4>Non-English Market Authority</h4>
						<p>Builds stronger domain authority in low-competition international and regional search ecosystems.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="benefit_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
                       <div class="benefit_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/benft4.webp" alt="icon">
						</div>
						<h4>Global Brand Exposure</h4>
						<p>Increases brand presence across international publishers, blogs, and editorial platforms.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="benefit_card wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="benefit_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/benft5.webp" alt="icon">
						</div>
						<h4>Multi-Market Traffic Growth</h4>
						<p>Drives consistent organic traffic from different regions by targeting localized search intent.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="benefit_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="benefit_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/benft6.webp" alt="icon">
						</div>
						<h4>Scalable SEO System</h4>
						<p>Enables a structured international SEO and link-building system for long-term global growth.</p>
                    </div>	
                </div>
				
		 	</div>
		 
		 <div class="row">
			<div class="col-12">
				<div class="built-wrapper">
					<div class="built_head">
						<h3>Built for high-CPC and regulated industries expanding across multiple regions.</h3>					
					</div>					
					
					<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
						<span>Explore Publisher Opportunities</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
					
				</div>
				
			</div>
			
		</div>
		 	
	</div>
</section>


<!-- ═══════════════════════════════════════════════════════
     Our Campaign
════════════════════════════════════════════════════════ -->
<div class="campaign-scroll-track hide-screen" id="process">
    <section class="section campaign">
            <div class="container container--narrow">

        <!-- Heading -->
        <div class="row justify-content-center mb-3 mb-lg-4 wow animate__ animate__fadeIn animated" data-wow-duration="1s" data-wow-delay="0.2s">
            <div class="col-12">
                <div class="text-center section__head mb-2">
                    
                    <h2>A Simple System to Build AI-Recognized <br>Brand Authority</h2>
                </div>
            </div>
        </div>

        <div class="circle-hidden">
            <div class="circle-wrapper">

                <!-- Rotating Circle -->
                <div class="ring" id="ring" style="--rotation: 0deg; --radius: 250px;">

                    <div class="step active" data-i="0" style="--angle: 0deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">1</div>
                            <div class="label">Authoritative Placement</div>
                        </div>
                    </div>

                    <div class="step" data-i="1" style="--angle: 72deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">2</div>
                            <div class="label">Contextual Brand Integration</div>
                        </div>
                    </div>

                    <div class="step" data-i="2" style="--angle: 144deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">3</div>
                            <div class="label">SEO-Safe Link Building</div>
                        </div>
                    </div>

                    <div class="step" data-i="3" style="--angle: 216deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">4</div>
                            <div class="label">Search Visibility Growth</div>
                        </div>
                    </div>

                    <div class="step" data-i="4" style="--angle: 288deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">5</div>
                            <div class="label">AI Recognition Signals</div>
                        </div>
                    </div>

                </div>

                <!-- Center Content -->
                <div class="center-content">
                    <h3 id="title">Authoritative Placement</h3>
                    <p id="desc">We place your brand in high-authority listicles, comparisons, reviews, and editorial articles across trusted websites.</p>

                    <div class="audit-card">
                        <img id="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/a1.webp" alt="Step Image">
                    </div>
                </div>

                <!-- Arrows -->
                <button class="arrow arrow-left" id="prevBtn" aria-label="Previous">&#8592;</button>
                <button class="arrow arrow-right" id="nextBtn" aria-label="Next">&#8594;</button>

            </div>
        </div>

            </div>
    </section>
</div>

<section class="section campaign campaign--mobile" id="process1">
    <div class="container container--narrow">
        <div class="">
            <div class="row justify-content-center mb-3 mb-lg-4 wow animate__ animate__fadeIn animated" data-wow-duration="1s" data-wow-delay="0.2s">
                <div class="col-12">
                    <div class="text-center section__head mb-2">
                        <h2>A Simple System to Build AI-Recognized Brand Authority</h2>
                    </div>
                </div>
            </div>
        </div>
		 <!-- Mobile Slider -->
        <!-- Mobile Slider -->
        <div class="campaign_slide mobile-screen">

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step1.webp" alt="Authority Audit">
                    </div>
                    <h2>Authority Audit</h2>
                    <p>Placements come from direct outreach to real publications.</p>
                </div>
            </div>

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step2.webp" alt="Strategic Roadmap">
                    </div>
                    <h2>Strategic Roadmap</h2>
                    <p>We plan link velocity and publisher selection. Outreach starts after your approval.</p>
                </div>
            </div>

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step3.webp" alt="Outreach & Placements">
                    </div>
                    <h2>Outreach & Placements</h2>
                    <p>Our team manages every publisher's communication directly.</p>
                </div>
            </div>

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step4.webp" alt="Authority Scaling">
                    </div>
                    <h2>Authority Scaling</h2>
                    <p>Every placement is QA-verified before it enters your campaign report.</p>
                </div>
            </div>

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step5.webp" alt="Reporting & Optimisation">
                    </div>
                    <h2>Reporting & Optimisation</h2>
                    <p>A live campaign dashboard tracks every high-authority backlink in real time.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     RESULT OUR HANDS
════════════════════════════════════════════════════════ -->
<section class="section speaker_loud">
    <div class="container container--narrow">

                    <div class="row g-lg-5 align-items-stretch wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-12 col-lg-6">
							<div class="publisher_card text-white">
								<!-- Heading -->
								<div class="mb-4 mb-lg-5  section__head">
								<h2 class="fw-bold ">
									Editorial Publishers <br>Across <span class="text-primary">40+ Countries</span>
								</h2>
								<p>viaENS helps brands build geo-targeted editorial authority across multiple countries—driving rankings and visibility in every key market.We focus on US, UK, EU, APAC, and LATAM regions, ensuring consistent authority expansion in both competitive and emerging SEO markets.</p>	
								</div>								
							</div>                            
                        </div>
						 <div class="col-12 col-lg-6">
							 <div class="country_cover">
								<p class="we_cover mb-2 fw-medium">
									<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon_a.webp" alt="Icon" class="star_icon">
									Countries We Cover
								</p>
								 <p class="country_subhead">We run editorial campaigns across major global SEO markets, including:</p>
								 <div class="row row-cols-2 row-cols-md-3 g-4">

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/america.webp" alt="United States" class="img-fluid">
											</div>
											<p>United States</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/uk.webp" alt="United Kingdom" class="img-fluid">
											</div>
											<p>United Kingdom</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/germany.webp" alt="Germany" class="img-fluid">
											</div>
											<p>Germany</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/france.webp" alt="France" class="img-fluid">
											</div>
											<p>France</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/spain.webp" alt="Spain" class="img-fluid">
											</div>
											<p>Spain</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/italy.webp" alt="Italy" class="img-fluid">
											</div>
											<p>Italy</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/netherland.webp" alt="Netherlands" class="img-fluid">
											</div>
											<p>Netherlands</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/portugal.webp" alt="Portugal" class="img-fluid">
											</div>
											<p>Portugal</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/maxico.webp" alt="Mexico" class="img-fluid">
											</div>
											<p>Mexico</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/brazil.webp" alt="Brazil" class="img-fluid">
											</div>
											<p>Brazil</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/argentina.webp" alt="Argentina" class="img-fluid">
											</div>
											<p>Argentina</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/uae.webp" alt="UAE" class="img-fluid">
											</div>
											<p>UAE</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/singapore.webp" alt="Singapore" class="img-fluid">
											</div>
											<p>Singapore</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/australia.webp" alt="Australia" class="img-fluid">
											</div>
											<p>Australia</p>
										</div>
									</div>

									<div class="col">
										<div class="country_card">
											<div class="country_flag">
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/canada.webp" alt="Canada" class="img-fluid">
											</div>
											<p>Canada</p>
										</div>
									</div>

								</div>
								 <h4 class="additional text-primary" >(plus additional European and APAC markets via our publisher network)
								 </h4>
							 </div>
						</div>
                    </div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Brand Agency
════════════════════════════════════════════════════════ -->
<section class="section brand_agency text-white">
    <div class="container container--narrow">
                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-7">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-5  section__head">
                            <h2 class="fw-bold ">
                                For Brands and Agencies Competing Across Borders
                            </h2>
                        
                            </div>
                        </div>
                    </div>
					<div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
						<div class="col-12">
							<div class="brand-slider">
                        		<div class="slide-item">
									<div class="brand_card">
										<div class="brand_details">
											<h4>Global iGaming & regulated operators</h4>
											<p>Casino, sportsbook, and affiliate platforms expanding across UK, EU, AU, and US regulated markets.</p>
										</div>
										<div class="brand_img">
											<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/global_igaming.webp" alt="Global iGaming" class="img-fluid w-100">
										</div>
									</div>
								</div>
								<!-- slide item --->
								
								<div class="slide-item">
									<div class="brand_card">
											<div class="brand_details">
											<h4>International fintech & trading platforms</h4>
										<p>Brokers, crypto exchanges, and investment services targeting high-CPC search environments across multiple financial jurisdictions.</p>
										</div>
										
										<div class="brand_img">
											<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/inter.webp" alt="International fintech & trading platforms" class="img-fluid w-100">
										</div>
									</div>
								</div>
								<!-- slide item --->
								<div class="slide-item">
									<div class="brand_card">
										<div class="brand_details">
											<h4>Global SaaS & technology brands</h4>
										<p>High-growth software companies scaling organic visibility and E-E-A-T across English and non-English search markets.</p>
										</div>
										
										<div class="brand_img">
											<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/saas.webp" alt="Global SaaS & technology brands" class="img-fluid w-100">
										</div>
									</div>
								</div>
								<!-- slide item --->
								<div class="slide-item">
									<div class="brand_card">
										<div class="brand_details">
											<h4>Cross-border D2C and lifestyle brands</h4>
										<p>Consumer brands requiring geo-specific editorial placements on publications trusted by local audiences.</p>
										</div>
										
										<div class="brand_img">
											<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/cross_border.webp" alt="Cross-border D2C" class="img-fluid w-100">
										</div>
									</div>
								</div>
								<!-- slide item --->
								<div class="slide-item">
									<div class="brand_card">
										<div class="brand_details">
											<h4>Agencies managing international SEO</h4>
										<p>White-label multi-market link acquisition delivered under their brand.</p>
										</div>										
										<div class="brand_img">
											<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency_managing.webp" alt="Agencies managing" class="img-fluid w-100">
										</div>
									</div>
								</div>
								<!-- slide item --->
								
								
								
							</div>							
						</div>						
					</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Service Type
════════════════════════════════════════════════════════ -->
<section class="section service_type">
    <div class="container container--narrow">

                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-12">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-5  section__head">
                            <h2 class="fw-bold ">
                                Types of Services - What We Deliver
                            </h2>
                        
                            </div>
                        </div>
                    </div>
					<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
							<div class="col">
								<div class="services_card">
									<div class="services_img">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/service_1.webp" alt="Service Image" class="img-fluid w-100">
									</div>
									<h4>Geo-targeted editorial links</h4>
									<p>Across US, UK, EU, AU, and global markets.</p>
								</div>
						  </div>
							<div class="col">
								<div class="services_card">
									<div class="services_img">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/service_2.webp" alt="Service Image" class="img-fluid w-100">
									</div>
									<h4>Country-specific publisher</h4>
									<p>shortlists, reviewed and approved before outreach</p>
								</div>
						  </div>
							<div class="col">
								<div class="services_card">
									<div class="services_img">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/service_3.webp" alt="Service Image" class="img-fluid w-100">
									</div>
									<h4>Localised content angles</h4>
									<p>tailored to each region’s audience and editorial standards</p>
								</div>
						  </div>
							<div class="col">
								<div class="services_card">
									<div class="services_img">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/service_4.webp" alt="Service Image" class="img-fluid w-100">
									</div>
									<h4>Multi-language outreach</h4>
									<p>across 15+ markets in Europe, APAC, and LATAM</p>
								</div>
						  </div>
							<div class="col">
								<div class="services_card">
									<div class="services_img">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/service_5.webp" alt="Service Image" class="img-fluid w-100">
									</div>
									<h4>High-authority placements</h4>
									<p>on real editorial publications (no marketplaces, no PBNs)</p>
								</div>
						  </div>
							<div class="col">
								<div class="services_card">
									<div class="services_img">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/service_6.webp" alt="Service Image" class="img-fluid w-100">
									</div>
									<h4>Consolidated performance</h4>
									<p>reporting tracking DR, rankings, and placements</p>
								</div>
						  </div>
						<div class="col">
								<div class="services_card">
									<div class="services_img">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/service_7.webp" alt="Service Image" class="img-fluid w-100">
									</div>
									<h4>White-label delivery</h4>
									<p>for agencies and international SEO teams</p>
								</div>
						  </div>
						<div class="col">
								<div class="services_card">
									<div class="services_img">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/service_8.webp" alt="Service Image" class="img-fluid w-100">
									</div>
									<h4>Six-month placement protection</h4>
									<p>with replacements or credits</p>
								</div>
						  </div>
						
					</div>
		
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     RESULT OUR HANDS
════════════════════════════════════════════════════════ -->
<section class="section result result_common">
    <div class="container container--narrow">

                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-12">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-5 text-white section__head">
                            <h2 class="fw-bold ">
                                Numbers That <span class="text-primary">Speak Louder </span>Than Any Claim
                            </h2>
                        
                            </div>
                        </div>
                    </div>

                    
                   <div class="case-study-slider">

                        <div class="slide-item text-white">
                            <div class="card-dark p-4 h-100 " id="card-dark">
                                <div class="gaming-img">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/gaming.webp" alt="Igaming">
                                </div>
                                <div class="game-inner">
                                    <h4>iGaming · United Kingdom</h4>
                                    <p class="small text-white">Recovering Organic Visibility After Algorithm Volatility</p>

                                    <div class="d-flex justify-content-between my-3">
                                        <div><strong>+90%</strong><div><small>Traffic Growth</small></div></div>
                                        <div><strong>1:27</strong><div><small>Keywords</small></div></div>
                                        <div class="hide-mobile"><strong>41 → 56</strong><div><small>DR Movement</small></div></div>
                                    </div>
                                </div>
                                
								<div class="view_case">
										<div class="car-img">
											<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/gam.webp" class="w-100 mt-3" alt="Igaming">
										</div>
										<div class="move-btn" id="move-btn">
											<a href="#contact" class="btn--lg btn-common-primary ">
													View case study

											</a>
										 </div>
								</div>
                                 
                            </div>
                           
                        </div>

                        <div class="slide-item text-white">
                            <div class="card-dark p-4 h-100 " id="card-dark">
                                <div class="gaming-img">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/financial.webp" alt="Financial">
                                </div>
                                <div class="game-inner">
                                    <h4>Financial Services · Europe</h4>
                                    <p class="small text-white">Closing a 22-Point DR Gap Against Tier-1 Brokers</p>

                                    <div class="d-flex justify-content-between my-3">
                                        <div><strong>+18 DR</strong><div><small>Domain Rating</small></div></div>
                                        <div><strong>+163%</strong><div><small>Visibility</small></div></div>
                                        <div class="hide-mobile"><strong>10:34</strong><div><small>Top Keywords</small></div></div>
                                    </div>
                                </div>
								
								<div class="view_case">
										<div class="car-img">
                                    		<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/ban.webp" class="w-100 mt-3" alt="Banking">
										</div>
										<div class="move-btn" id="move-btn">
											<a href="#contact" class="btn--lg btn-common-primary ">
													View case study

											</a>
										</div>
								</div>
                                

                                
                                 
                            </div>
                        </div>

                        <div class="slide-item text-white">
                            <div class="card-dark p-4 h-100 " id="card-dark">
                                <div class="gaming-img">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/cyber.webp" alt="Cyber Icon">
                                </div>
                                <div class="game-inner">
                                    <h4>VPN & Cybersecurity · Global</h4>
                                    <p class="small text-white">Scaling Editorial Authority Across 11 Competitive Markets</p>

                                    <div class="d-flex justify-content-between my-3">
                                        <div><strong>3.8×</strong><div><small>Organic Traffic Growth</small></div></div>
                                        <div><strong>3: 7 / 11</strong><div><small>Markets Entered Top</small></div></div>
                                       <div class="hide-mobile"><strong>120</strong><div><small>Placements Secured</small></div></div>
                                    </div>
                                </div>
								<div class="view_case">
										<div class="car-img">
                                  		  <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/cyber-global.webp" class="w-100 mt-3" alt="Cyber">
										</div>
										<div class="move-btn" id="move-btn">
											<a href="#contact" class="btn--lg btn-common-primary ">
													View case study

											</a>
										 </div>
								</div>
                                 

                                
                                
                            </div>
                        </div>

                    </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════
     Our Client
════════════════════════════════════════════════════════ -->

<section class="section ourclient">
  <div class="container container--narrow">
            <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-lg-12">
                    <!-- Heading -->
                    <div class="mb-4 section__head">                   
                            <h2 class="fw-bold text-center">Trusted by Brands in Competitive & Regulated Markets </h2>
                    </div>
                </div>
            </div>

            <div class="testimonial-slider">

                <!-- Card 1 -->
                <div class="box-slide">
                    <div class="testimonial-card bg-light">
                            <div class="stars">★★★★★</div>
                            <p class="mt-3"> We worked with two link building agencies before viaENS. Both marked up publisher rates and delivered sites we would never have approved. With viaENS, we see every publisher invoice, approve every placement, and the authority quality is materially stronger. Complete cost transparency and placements that actually move ranking metrics. This is how editorial link acquisition should operate.
                                </p>

                            <div class="profile">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/marqus.webp" class="headshot-img">
                                <div>
                                    <strong>Marcus R. | Head of SEO</strong><br>
                                    <small>Online Casino Operator, United Kingdom</small>
                                </div>
                            </div>

                            <div class="business-growth mt-3">
                                <div>
                                    <div class="growth-value">25.67%</div>
                                    <small>Business Growth</small>
                                </div>
                                <span class="text-success fw-bold"><i class="triangle"></i> +68%</span>
                            </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="box-slide ">
                  <div class="testimonial-card bg-yellow">
                        <div class="stars">★★★★★</div>
                        <p class="mt-3"> Our agency manages multiple betting and CBD clients. Most vendors either decline these industries or rely on PBN networks. viaENS delivers structured, scalable link acquisition under our brand, meets deadlines consistently, and maintains complete confidentiality. Reliable white-label delivery in regulated niches, exactly what we needed. </p>

                        <div class="profile">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/jade.webp" class="headshot-img">
                            <div>
                                <strong>Jade L. | Director</strong><br>
                                <small>Boutique SEO Agency</small>
                            </div>
                        </div>

                        <div class="business-growth mt-3">
                            <div>
                                <div class="growth-value">42.56%</div>
                                <small>Business Growth</small>
                            </div>
                            <span class="text-success fw-bold"><i class="triangle"></i> +68%</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="box-slide ">
                    <div class="testimonial-card bg-cryon">

                        <div class="stars">★★★★★</div>
                        <p class="mt-3"> The six-month placement protection is not just a selling point, they actually enforce it. We had two links removed in month four and both were replaced within ten days, no negotiation required. That level of accountability is rare in this industry. </p>

                        <div class="profile">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/sam.webp" class="headshot-img">
                            <div>
                                <strong>Sam T. | SEO Manager</strong><br>
                                <small>Online Casino Operator, UK</small>
                            </div>
                        </div>

                        <div class="business-growth mt-3">
                            <div>
                                <div class="growth-value">25.67%</div>
                                <small>Business Growth</small>
                            </div>
                            <span class="text-success fw-bold"> <i class="triangle"></i>+68%</span>
                        </div>
                    </div>
                </div>
                <!-- Duplicate / add more cards as needed -->
                  <!-- Card 1 -->
                <div class="box-slide">
                    <div class="testimonial-card bg-light">
                            <div class="stars">★★★★★</div>
                            <p class="mt-3"> We worked with two link building agencies before viaENS. Both marked up publisher rates and delivered sites we would never have approved. With viaENS, we see every publisher invoice, approve every placement, and the authority quality is materially stronger. Complete cost transparency and placements that actually move ranking metrics. This is how editorial link acquisition should operate.
                                </p>

                            <div class="profile">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/marqus.webp" class="headshot-img">
                                <div>
                                    <strong>Marcus R. | Head of SEO</strong><br>
                                    <small>Online Casino Operator, United Kingdom</small>
                                </div>
                            </div>

                            <div class="business-growth mt-3">
                                <div>
                                    <div class="growth-value">25.67%</div>
                                    <small>Business Growth</small>
                                </div>
                                <span class="text-success fw-bold"><i class="triangle"></i> +68%</span>
                            </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="box-slide ">
                  <div class="testimonial-card bg-yellow">
                        <div class="stars">★★★★★</div>
                        <p class="mt-3"> Our agency manages multiple betting and CBD clients. Most vendors either decline these industries or rely on PBN networks. viaENS delivers structured, scalable link acquisition under our brand, meets deadlines consistently, and maintains complete confidentiality. Reliable white-label delivery in regulated niches, exactly what we needed. </p>

                        <div class="profile">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/jade.webp" class="headshot-img">
                            <div>
                                <strong>Jade L. | Director</strong><br>
                                <small>Boutique SEO Agency</small>
                            </div>
                        </div>

                        <div class="business-growth mt-3">
                            <div>
                                <div class="growth-value">42.56%</div>
                                <small>Business Growth</small>
                            </div>
                            <span class="text-success fw-bold"><i class="triangle"></i> +68%</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="box-slide ">
                    <div class="testimonial-card bg-cryon">

                        <div class="stars">★★★★★</div>
                        <p class="mt-3"> The six-month placement protection is not just a selling point, they actually enforce it. We had two links removed in month four and both were replaced within ten days, no negotiation required. That level of accountability is rare in this industry. </p>

                        <div class="profile">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/sam.webp" class="headshot-img">
                            <div>
                                <strong>Sam T. | SEO Manager</strong><br>
                                <small>Online Casino Operator, UK</small>
                            </div>
                        </div>

                        <div class="business-growth mt-3">
                            <div>
                                <div class="growth-value">25.67%</div>
                                <small>Business Growth</small>
                            </div>
                            <span class="text-success fw-bold"> <i class="triangle"></i>+68%</span>
                        </div>
                    </div>
                </div>
                <!-- Duplicate / add more cards as needed -->
            </div>


  </div>
</section>
<!-- ═══════════════════════════════════════════════════════
     Guarntee
════════════════════════════════════════════════════════ -->

<section class="section gurantee pb-md-0">
    <div class="container container--narrow">
		<div class="row wow text-center animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12">
				<div class="section__head">
					<h2>Our Guarantee</h2>
				</div>
			</div>
		</div>
		<div class=" wow  animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			
			<div class="row g-4 align-items-center ">
				<!-- Center Image -->
				<div class="col-12 col-lg-6 text-center d-block d-md-none">
					<img 
						src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/donot_pay.webp"
						alt="Do Not Pay A Penny Until"
						class="img-fluid">
				</div>

				<!-- Left Card -->
				<div class="col-12 col-lg-3">
					<div class="do-card  h-100 mb-4">
						<div class="do_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tick_icon.webp"	alt="icon" class="img-fluid mb-3"	>							
						</div>					

						<p class="mb-0">
							<span class="text-primary">Six-Month Placement Protection</span> -  If a live editorial link is removed, it is replaced or credited
						</p>
					</div>
					<div class="do-card  h-100">
						<div class="do_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tick_icon.webp"	alt="icon" class="img-fluid mb-3"	>							
						</div>

						<p class="mb-0">
							<span class="text-primary">Full Transparency</span>  - Original publisher invoices shared directly, zero markup
						</p>
					</div>
				</div>

				<!-- Center Image -->
				<div class="col-12 col-lg-6 text-center d-none d-md-block">
					<img 
						src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/donot_pay.webp"
						alt="Do Not Pay A Penny Until"
						class="img-fluid">
				</div>

				<!-- Right Cards -->
				<div class="col-12 col-lg-3">

					<div class="do-card mb-4">
						<div class="do_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tick_icon.webp"	alt="icon" class="img-fluid mb-3"	>							
						</div>

						<p class="mb-0">
							<span class="text-primary">Pay Only for Live Results</span>  - No upfront placement risk, you only pay for verified live coverage
						</p>
					</div>

					<div class="do-card ">
						<div class="do_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tick_icon.webp"	alt="icon" class="img-fluid mb-3"	>							
						</div>

						<p class="mb-0">
							<span class="text-primary">Re-Approval Process</span>  - Every placement is approved before outreach begins
						</p>
					</div>

				</div>

			</div>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Our Client
════════════════════════════════════════════════════════ -->



<!-- ═══════════════════════════════════════════════════════
     Blog
════════════════════════════════════════════════════════ -->

<section class="section blog">
    <div class="container container--narrow">
                    <div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="mb-3 mb-lg-8 col-lg-8 col-12">
                            <!-- Heading -->
                            <div class="section__head mb-2 ">
                                 <p class=" mb-2 text-primary"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon "> Resources</p>
                                <h2 class="fw-bold mb-lg-3">
                                Resources
                                </h2>  
                                <p>viaENS maintains relationships with 500+ vetted publishers across 20+ markets across tech, finance, gambling, cybersecurity, and global media and many more with 50M+ Combined Monthly Audience Reach</p>
                                                
                            </div>
                        </div>                       
                    </div>
                    
                    <div class="d-none d-lg-block">				
		
                    
                    <div class="row g-4 ">

				<?php
				$args = array(
					'post_type'      => 'post',
					'posts_per_page' => 3,
					'post_status'    => 'publish'
				);

				$query = new WP_Query($args);

				if ($query->have_posts()) :

					while ($query->have_posts()) : $query->the_post();
				?>

					<div class="col-md-12 col-lg-4">

						<div class="card h-100 shadow-sm">

							<!-- Featured Image -->
							<?php if ( has_post_thumbnail() ) : ?>

								<a href="<?php the_permalink(); ?>">

									<?php the_post_thumbnail(
										'large',
										array(
											'class' => 'card-img-top',
											'alt'   => get_the_title()
										)
									); ?>

								</a>

							<?php else : ?>

								<img 
									src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/default.webp" 
									class="card-img-top" 
									alt="<?php the_title_attribute(); ?>"
								>

							<?php endif; ?>


							<div class="card-body d-flex flex-column">

								<!-- Category + Date -->
								<div class="d-flex align-items-center gap-2 mb-3">

									<?php
									$categories = get_the_category();

									if ( !empty($categories) ) :
									?>

										<span class="badge badge-custom text-white">
											<?php echo esc_html($categories[0]->name); ?>
										</span>

									<?php endif; ?>

									<span class="card-meta">

										<img 
											src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/calender.svg" 
											class="calender_icon" 
											alt="Calendar"
										>

										<?php echo get_the_date('F d, Y'); ?>

									</span>

								</div>


								<!-- Title -->
								<h5 class="card-title fw-medium">

									<a 
										href="<?php the_permalink(); ?>" 
										class="text-decoration-none text-dark"
									>
										<?php the_title(); ?>
									</a>

								</h5>


								<!-- Excerpt -->
								<p class="card-text">

									<?php
									echo wp_trim_words(
										get_the_excerpt(),
										18,
										'...'
									);
									?>

								</p>


								<!-- Read More -->
								<a href="<?php the_permalink(); ?>" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>								

							</div>

						</div>

					</div>

				<?php
					endwhile;

					wp_reset_postdata();

				endif;
				?>

					</div>
				</div>		
				<!-- desktop version -->
				<div class="d-block d-lg-none">
						<div class="row g-4 ">
				<div class="slick-post-slider">

					<?php
					$args = array(
						'post_type'      => 'post',
						'posts_per_page' => 3,
						'post_status'    => 'publish'
					);

					$query = new WP_Query($args);

					if ($query->have_posts()) :

						while ($query->have_posts()) : $query->the_post();
					?>

						<div class="px-2">

							<div class="card h-100 shadow-sm">

								<!-- Featured Image -->
								<?php if (has_post_thumbnail()) : ?>
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail('large', [
											'class' => 'card-img-top',
											'alt'   => get_the_title()
										]); ?>
									</a>
								<?php else : ?>
									<img 
										src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/default.webp" 
										class="card-img-top" 
										alt="<?php the_title_attribute(); ?>"
									>
								<?php endif; ?>


								<div class="card-body d-flex flex-column">

									<div class="d-flex align-items-center gap-2 mb-3">

										<?php
										$categories = get_the_category();
										if (!empty($categories)) :
										?>
											<span class="badge badge-custom text-white">
												<?php echo esc_html($categories[0]->name); ?>
											</span>
										<?php endif; ?>

										<span class="card-meta">
											<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/calender.svg" class="calender_icon" alt="Calendar">
											<?php echo get_the_date('F d, Y'); ?>
										</span>

									</div>

									<h5 class="card-title fw-medium">
										<a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
											<?php the_title(); ?>
										</a>
									</h5>

									<p class="card-text">
										<?php echo wp_trim_words(get_the_excerpt(), 18, '...'); ?>
									</p>

									<a href="<?php the_permalink(); ?>" class="learn-more text-primary mt-auto d-inline-flex align-items-center">
										Learn More
										<svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
											<g fill="#018cff">
												<path fill-rule="evenodd" clip-rule="evenodd"
													d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"/>
											</g>
										</svg>
									</a>

								</div>

							</div>

						</div>

					<?php
						endwhile;

						wp_reset_postdata();

					endif;
					?>

				</div>
			</div>
					
				</div>
    </div>
</section>
<!-- ═══════════════════════════════════════════════════════
     FAQ
════════════════════════════════════════════════════════ -->
<section class="section faq-section text-white">
    <div class="container container--narrow">
    <div class="row g-0 g-md-5 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
      <div class="col-md-6 col-xxl-4">
		  <div class="position_sticky">
			<p class=" mb-2 text-primary fw-medium"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon "> FAQs</p>
			  <div class="section__head">
				   <h2>Frequently Asked Questions</h2>
			  </div>

			<div class="faq-sidebar-card mt-4 d-none d-md-block">

			  <h5 >Have More<br>
	Questions ?</h5>
			  <p class="mb-lg-4" >If you have any questions just book 15-minutes call with us.</p>
			   <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2">
											<span>Book a Strategy Call</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
			</div>
		</div>
      </div>
      <div class="col-md-6 col-xxl-8 faq-space">
        <div class="faq-item open">
          <div class="faq-question" onclick="toggleFaq(this)">
          What are international authority campaigns in SEO?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">International authority campaigns are multi-market editorial link building strategies that improve domain authority, rankings, and visibility across multiple countries simultaneously.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            How are international campaigns different from standard link building?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Standard link building targets a single market, while international campaigns coordinate outreach, publishers, and content across multiple regions for faster, compounded authority growth.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            How do international campaigns improve rankings in multiple countries?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">By securing geo-targeted editorial links and localized content, campaigns build authority signals in each region, helping your site rank across different country-specific search results.
</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Do I approve publishers before placements go live?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. All publisher shortlists are shared and approved before outreach begins, ensuring full control over placement quality and relevance.
</div>
        </div> 
		  
		  <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           When do I pay for editorial placements?


            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">You only pay after links are live and verified. There are no upfront fees, ensuring a low-risk engagement model.</div>
        </div>
		  
		   <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           What happens if a link is removed?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">All placements are protected for six months. Removed links are replaced or credited to maintain campaign performance.</div>
        </div>
		  
		   <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
          Which countries and markets do you cover?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Campaigns cover US, UK, EU, AU, APAC, and LATAM regions, depending on your target markets and expansion strategy.</div>
        </div>
		  
		  
		   <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
          Is this service suitable for regulated industries?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. Campaigns are designed for high-CPC and regulated industries such as iGaming, finance, crypto, VPN, and SaaS.</div>
        </div>
		  
		   <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
          How long does it take to see results from international link building?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Initial placements typically go live within a few weeks, while authority and ranking improvements build progressively over the campaign period.</div>
        </div>

		 <div class="faq-sidebar-card mt-4 d-block d-md-none">
          
          <h5 >Have More<br>
Questions ?</h5>
          <p class="mb-lg-4" >If you have any questions just book 15-minutes call with us.</p>
           <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2">
										<span>Book a Strategy Call</span>
										<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										</span>
			</a>
        </div>

      </div>
    </div>
  </div>
</section>
<!-- ═══════════════════════════════════════════════════════
     Why Matter
════════════════════════════════════════════════════════ -->
<section class="section why_matter ">
	<div class="container container--narrow">
		<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12">
				<div class="text-center build_box">
					<div class="row">
						<div class="col-12 col-xl-12 col-xxl-8 mx-auto ">
							<div class="section__head  mb-4 mb-lg-5">
								<h2>Ready to Scale Authority Across <br><span class="text-primary">Multiple Markets?</span></h2>
								<p class="mt-4 mb-1">In regulated and high-CPC industries, link stability and publisher trust directly impact rankings, compliance, and long-term ROI. Our system is built to eliminate risk while maximizing authority gain.</p>
							</div>
							
							<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2 mx-auto mt-lg-1">
											<span>Get a Free International Authority Audit</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
						</div>
					</div>
				</div>
			</div>
		</div>


	</div>
</section>




<?php get_footer('viaens'); ?>

<!-- testimonial slider -->

<!-- circle slider -->
<script>
jQuery(document).ready(function ($) {

    const wpThemeUrl = "https://codebrewdev.wpengine.com/wp-content/themes/Avada-Child-Theme";

    const steps = [
        {
            title: "Authoritative Placement",
            desc: "We place your brand in high-authority listicles, comparisons, reviews, and editorial articles across trusted websites.",
            image: `${wpThemeUrl}/viaens/ai1.webp`
        },
        {
            title: "Contextual Brand Integration",
            desc: "Your brand is naturally included within editorial content, clearly explaining what you offer and who it is best suited for.",
            image: `${wpThemeUrl}/viaens/ai2.webp`
        },
        {
            title: "SEO-Safe Link Building",
            desc: "Each placement includes safe do-follow links, branded anchor text, and controlled link velocity for sustainable SEO growth.",
            image: `${wpThemeUrl}/viaens/ai3.webp`
        },
        {
            title: "Search Visibility Growth",
            desc: "Your brand gains increased visibility across search engines as placements strengthen keyword relevance and topical authority.",
            image: `${wpThemeUrl}/viaens/ai4.webp`
        },
        {
            title: "AI Recognition Signals",
            desc: "Consistent mentions help AI systems and search engines identify your brand as a credible and trusted recommendation source.",
            image: `${wpThemeUrl}/viaens/ai5.webp`
        }
    ];

    let current = 0;
    const angleStep = 360 / steps.length;
    const DESKTOP_BP = 1025;
    let scrollTicking = false;

    function isDesktop() {
        return window.matchMedia("(min-width: " + DESKTOP_BP + "px)").matches;
    }

    function setCurrent(i) {
        const next = Math.max(0, Math.min(steps.length - 1, i));
        if (next === current) return;
        current = next;

        $("#ring").css("--rotation", `${-current * angleStep}deg`);
        $(".step").removeClass("active");
        $('.step[data-i="' + current + '"]').addClass("active");
        $("#title").text(steps[current].title);
        $("#desc").text(steps[current].desc);
        $("#mainImg").attr("src", steps[current].image);
    }

    function setCurrentImmediate(i) {
        current = Math.max(0, Math.min(steps.length - 1, i));
        $("#ring").css("--rotation", `${-current * angleStep}deg`);
        $(".step").removeClass("active");
        $('.step[data-i="' + current + '"]').addClass("active");
        $("#title").text(steps[current].title);
        $("#desc").text(steps[current].desc);
        $("#mainImg").attr("src", steps[current].image);
    }

    function updateFromScroll() {
        if (!isDesktop()) return;

        const track = document.querySelector(".campaign-scroll-track");
        if (!track) return;

        const scrollable = track.offsetHeight - window.innerHeight;
        if (scrollable <= 0) return;

        const scrolled = Math.max(0, -track.getBoundingClientRect().top);
        const progress = Math.min(1, scrolled / scrollable);
        const stepIndex = Math.min(
            steps.length - 1,
            Math.floor(progress * steps.length)
        );

        setCurrent(stepIndex);
    }

    function onScroll() {
        if (!scrollTicking) {
            scrollTicking = true;
            requestAnimationFrame(function () {
                updateFromScroll();
                scrollTicking = false;
            });
        }
    }

    setCurrentImmediate(0);

    if (isDesktop()) {
        window.addEventListener("scroll", onScroll, { passive: true });
        updateFromScroll();
    }

    window.addEventListener("resize", function () {
        if (isDesktop()) {
            updateFromScroll();
        } else {
            setCurrentImmediate(0);
        }
    });

});
</script>


<!-- case study slider -->
<script>
jQuery(document).ready(function($) {
    $('.case-study-slider').slick({
        slidesToShow: 2,
        slidesToScroll: 1,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 2500,   // time between slides
        speed: 600, // transition speed
        infinite: false,            // loop
        pauseOnHover: true,

        responsive: [
            {
                breakpoint: 980,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});
</script>
<script>
jQuery(document).ready(function($) {
    $('.testimonial-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 2500,
        speed: 600, // transition speed
        pauseOnHover: true,

        responsive: [
            {
                breakpoint: 992, // iPad
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 768, // Mobile
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});
</script>
<!-- campaign slider -->
<script>
	jQuery(document).ready(function ($) {
    $('.slick-post-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: true,
        dots: false,
        infinite: true,
        responsive: [
           
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});
</script>

<!-- campaign slider -->

<script>
    jQuery(document).ready(function ($) {
    $('.campaign_slide').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        infinite: true,
        speed: 500,
        autoplay: true,

    });
});
</script>

<!-- Brand  slider -->
<script>
	jQuery(document).ready(function ($) {
    $('.brand-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: true,
        dots: false,
        infinite: true,
        responsive: [
           
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});
</script>