<?php
/**
 * Template Name: Viaens Page 
 *
 */
?>

<?php get_header('viaens'); ?>
<style>
    /* ── HERO ── */
    section.hero-section { background-color: #00040c; background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/herobg.webp");   background-size: cover;
    background-position: bottom right;}
    .banner_inner h1.hero-title { font-weight: 600;}
/* ── counter ── */
.stat-num {  color: var(--dark-text) !important;  line-height: 1;  font-weight: 900; font-size: clamp(30px, 5vw, 60px); font-family: 'Satoshi-Black';} 
 .stat-label {font-size: 16px; color: var(--dark-text) !important;  margin-top: 7px; font-weight:600;}
.stat-item:last-child {  border-right: none;}
.stat-item { text-align: center; border-right: 1px solid #d7e4ff;}	
.counter .row {border-bottom: 1px solid #d7e4ff; padding-bottom: 20px;}

/* ── TRUSTED BY ── */
.trusted-section {background:#000; padding:28px 0; overflow:hidden;text-align: center;}
.trusted-label {text-align:center; font-size:13px; color:rgba(255,255,255,.4); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:20px;}
.logo-scroll-track {display:flex; gap:0; animation:scrollLogos 50s linear infinite; width:max-content;}
.logo-scroll-track:hover {
    animation-play-state: paused;
}
@keyframes scrollLogos {
    from {transform:translateX(0);}
    to {transform:translateX(-50%);}
}
.logo-scroll-track.reverse-track {display:flex; gap:0; animation:scrollLogosreverse 50s linear infinite; width:max-content;}
.logo-scroll-track.reverse-track:hover {
    animation-play-state: paused;
}
@keyframes scrollLogosreverse {
    from {transform:translateX(-50%);}
    to {transform:translateX(0);}
}
.logo-pill { width: 275px; margin-right: 12px; letter-spacing: .5px; display: flex; flex-direction: column; justify-content: center; align-items: center;
gap: 8px; padding: 17px 37px 17px; border-radius: 500px;box-shadow: 0 4px 4px 0 rgba(190, 190, 190, 0.25);  border: solid 1px #f5f5f5;  background-color: #fff;   margin-top: 10px; margin-bottom: 10px;}

/* ── Brand ── */
.brand h3 {font-size: clamp(20px, 1.2rem + 1.8vw, 48px); font-weight: 600;}
.brand h3.text-success { color: #7bf1a4 !important;}
.brand .box {  padding: 3rem 2rem; background: linear-gradient(56.34deg, #000000 -0.16%, rgba(0, 0, 0, 0.2) 93.85%);}	
.brand  a.btn-common { font-size: 18px;}  
/* .dedicated-principal {display:flex; gap:0; animation:dedicatedboxes 28s linear infinite; width:max-content;} */
.dedicated-principal:hover { animation-play-state: paused;}
/* @keyframes dedicatedboxes {from {transform:translateX(0);}  to {transform:translateX(-50%);}} */
.focused .g-4.align-items-stretch {display: flex;  gap: 20px;}
.focused h5 {font-size:clamp(18px, calc(1rem + 0.6vw), 28px) !important}
.focused p.text-primary.fw-semibold.mb-2 img {position: relative; top: -1px;}
.brand {overflow-x: hidden;}
.brand {background-image:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/brand_bg.webp") !important; background-size: cover !important; background-position: bottom center !important;}
.brand-box.box {background-image:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/card-left.webp") !important; background-size: 100% 100% !important; background-position: center center !important;}	
.agency-box.box {background-image:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right-img.webp") !important;     background-size: 100% 100% !important;
    background-position: center center !important;}
.feature-card h6.fw-bold { font-size: clamp(18px, calc(1rem + 0.6vw), 24px) !important; font-weight: 600 !important; color:#000; margin-top:20px;}
.feature-card p.small { font-size: clamp(16px, calc(14px + 0.14vw), 18px) !important;}
.feature-card { padding: 20px 24px 25px 26px; border-radius: 20px; border: solid 1px #dce7f1; background-color: #f2f9ff; }
img.star_icon {position: relative; top: -2px; margin-right: 4px;}
.focused .icon-box {background: #018CFF; width: 40px; height: 40px; display: inline-flex; justify-content: center;  align-items: center;    border-radius: 4px;}
.feature_card {height:100%;}
.box p {font-size:18px; color:#dbdbdb; font-weight:300;}
.agencyfont { font-size: clamp(18px, 1rem + 0.6vw, 28px) !important;}
.box p.flex-grow-1 {margin-bottom: 30px;}
.brand .box .icon { height: 120px; width: 120px;}	
/*-----service we offcer  --*/	
img.star_icon.white-star { filter: brightness(0) invert(1);}	
.service-card { border-radius: 20px;}
.service-card h5 { font-size: clamp(18px, calc(1rem + 0.6vw), 24px) !important; margin-top: 2rem;  margin-bottom: 0.8rem; color:#171717; font-weight:600;}
.services-card p.text-muted {color: #737373;}
a.learn-more {font-size: 18px; font-weight: 600; text-decoration: none;}
.learn-more:hover .transition-all {margin-left:0px; }
.service .accordion-header button { background-color: #fff !important; font-weight: bold; box-shadow:none; font-size: 16px;}
.accordion {margin-top: 10px;}	
/*-----campaign circle section  --*/
section.section.campaign {background: linear-gradient(180deg, rgba(255, 255, 255, 0.55) 0%, rgba(214, 227, 238, 0.55) 100%); padding-bottom:0px;}
.campaign .circle-wrapper { width:1280px; height:1280px; border-radius:50%; border:1px solid #d8d8d8; position:relative; margin:20px auto;  }
.ring { position:absolute; inset:0; transform:rotate(var(--rotation, 0deg)); transform-origin:center; transition:transform 650ms cubic-bezier(0.2, 0.8, 0.2, 1); z-index:1; }
.step { position:absolute; top:50%; left:50%; width:120px; height:120px; transform:translate(-50%, -50%) rotate(var(--angle)) translateY(calc(-1 * var(--radius, 250px))); }
.step-inner { width:120px; text-align:center; position:relative; transform:rotate(calc(-1 * var(--rotation, 0deg))); transition:transform 650ms cubic-bezier(0.2, 0.8, 0.2, 1); }
.num { width:50px; height:50px; border-radius:999px; border:1px solid #bfc6d6; background:#fff; color:#2f3a4a; display:inline-flex; align-items:center; justify-content:center; font-size:20px; font-weight:700; margin:0 auto; }
.label { margin-top:8px; font-size:15px; line-height:1.15; color:rgba(0, 0, 0, 1); max-width:90px; margin-left:auto; margin-right:auto; }
.step.active .num { background:rgba(1, 140, 255, 1); border-color:rgba(1, 140, 255, 1); color:#fff; box-shadow:0 10px 22px rgba(13, 110, 253, 0.25); }
.step.active .label { color:#1f2a3a; font-weight:700; visibility:hidden; }
.step-indicator { position:absolute; left:50%; top:52px; width:2px; height:calc(var(--radius, 250px) - 530px); background:rgba(1, 140, 255, 1); transform:translateX(-50%); opacity:0; transition:opacity 200ms ease; }
.step-indicator::after { content:""; position:absolute; left:50%; bottom:-6px; width:12px; height:12px; background:rgba(1, 140, 255, 1); transform:translateX(-50%) rotate(45deg); border-radius:2px; }
.step.active .step-indicator { opacity:1; }
.center-content { position:absolute; left:50%; top:22%; transform:translate(-50%, -50%); z-index:2; width:520px; text-align:center; }
.center-content p { margin:8px 0 0; color:rgba(0, 0, 0, 1); font-size:20px; line-height:1.5; }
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
	
/*--- updated  ----*/	
.campaign-heading-mobile { display: none; }

/*--- result  ----*/
	
section.section.result {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/speaker.webp") !important;  background-size: cover !important;
    background-position: bottom center !important; padding-bottom: calc(4rem + 2vw);}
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
.profile { display: flex; align-items: center; gap: 12px;  margin-top: 5px; border-top: 1px dashed rgba(192, 205, 216, 1);  padding-top: 15px;}
.profile img { width: 45px; height: 45px;border-radius: 50%; object-fit: cover; }
.business-growth {background: #ffffff; border-radius: 12px; padding: 16px; margin-top: 15px; display: flex; justify-content: space-between; align-items: flex-end;  box-shadow: -1px 5px 7px #ccc;}
.growth-value {font-size: clamp(18px, calc(1rem + 0.6vw), 46px) !important; font-weight: 600; font-family: 'Satoshi-Black';}	
/*--- Our Digital--*/		
.section_publishing { padding-top: 1rem;}
.stack {border: 1.18px solid rgba(245, 245, 245, 1); border-radius: 15px; text-align: center;  padding: 1.2em 0.5em;}
/*--- seeindustry--*/		
section.see_industry {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/serve.webp") !important;  background-size: cover !important;
    background-position: center center !important; }
.why-card {position:relative; margin-bottom: 0; border: 1px solid rgba(255, 255, 255, 0.1);  background: rgba(255, 255, 255, 0.05);  border-radius: 12px;  padding: 1.5rem;}	
.why-card h4 { font-size: clamp(16px, calc(1rem + 0.6vw), 24px) !important; margin-top: 2rem;  font-weight: 600; margin-bottom:0px;}
img.img-fluid.arrow_icon { position: absolute; right: 20px;top: 20px;}
/*--------guarantee -- */
.guarantee .feature-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/frame-bg.webp") !important; background-size: 100% 100% !important; background-position: top center !important; padding: 2rem; border: none; background-color: transparent; background-repeat:no-repeat;}
.feature-title { font-size: clamp(18px, calc(1rem + 0.6vw), 20px);  padding-top: 1rem;  padding-bottom: 0.6rem;}
.feature-text {font-weight: 300 !important; font-size: clamp(16px, calc(1rem + 0.6vw), 18px) ; color: #dbdbdb;}
section.guarantee { padding-bottom: 0 !important; overflow:hidden;}
.guarantee .feature-title { font-weight: 600;}
/*----ai seo ---*/
.ai_seco { background: #DFECF7;}	
.aiseo	{border-radius:32px;}
.ai_seo_content{ padding:calc(1.5rem + 1vw);}
.ai_seo_content a.btn-common {margin-top: 2rem;}	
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
.blog .card-img-top { height: 245px; border-radius: 12px;  object-fit: cover;}
.slick-post-slider .slick-prev {left: 49%; transform: translateX(-60px) !important;}
.slick-post-slider .slick-next {left: 51%;  transform: translateX(10px) !important;}
.slick-post-slider .slick-next:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}
	.slick-post-slider .slick-prev:before {  background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}
.slick-post-slider .slick-prev, .slick-post-slider .slick-next {top: auto;  bottom: -45px;  transform: none;}	
/* ── FAQ ── */
section.faq-section {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/faqbg.webp") !important;  background-size: cover !important;
    background-position: center center !important;}
.faq-item {border: 1px solid rgba(0,0,0,.1);  border-radius: 10px;  margin-bottom: 20px; overflow: hidden;  border: 1px solid rgba(245, 245, 245, 0.1);
    background: rgba(255, 255, 255, 0.1); padding:18px 22px 18px; cursor:pointer;}

.faq-answer {display: none; font-size: clamp(16px, calc(1rem + 0.6vw), 20px); line-height: 1.6; padding-top: 10px;}
.faq-item.open .faq-answer { font-weight:300; color:rgba(255,255,255,0.8);}
.faq-item.open .faq-icon {transform:rotate(45deg);}
.faq-icon {font-size: 37px; transition: transform .25s; line-height: 1;  color: rgba(255, 255, 255, 1);}
.faq-sidebar-card {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/faq_bg.webp") !important;  background-size: 100% 100% !important;
    background-position: top center !important; border-radius:14px; padding:38px;}
.faq-avatar-group {display:flex; gap:-6px;}
.faq-avatar {width:44px; height:44px; border-radius:50%; background:var(--purple); border:2px solid #fff; display:flex; align-items:center; justify-content:center; font-size:16px; font-weight:700; color:#fff;}
.faq-question {font-size: clamp(18px, calc(1rem + 0.6vw), 24px); font-weight: 600; display: flex;justify-content: space-between; align-items: center;}
.cta-avatar img {height: 120px; border-radius: 50%;}
.faq-sidebar-card h5 {font-size: clamp(25px, 2.2vw, 40px); margin-top: 9.5rem;}
.faq-sidebar-card  a.btn-common { font-size: 18px;}
.build	{background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/union_bg.webp"); background-position: top center; background-repeat: no-repeat; }
.ready span { background: rgba(1, 140, 255, 0.1); box-shadow: 0px 4.91px 9.81px 0px rgba(20, 27, 52, 0.04);  border-radius: 24px;  padding: 9px 18px;
    font-size: 18px; font-weight: 500; margin-bottom: 5px;  display: inline-block;  margin-top: 6px;}

    /*- common css */
    img{ max-width: 100%;}
    a.btn-common {text-decoration: none;}

    /*- Responsive css */    

    @media (min-width:767px) and (max-width:850px){
         .banner_inner  h1 { font-size: calc(1.475rem + 1vw);}

    }
    @media (min-width:992px){
        .faq-sidebar-card {
            position: sticky; top: 93px;   }
    }
    @media (min-width:980px){
        .counter { padding-top: 8rem !important;}
    }
	

		@media (min-width: 1024px) {
			.hero-section { padding-top: clamp(105px, 4vw, 90px);}
.campaign-scroll-track { height: calc(5 * 100vh); position: relative; } 
			.campaign-scroll-track > .section.campaign {
				position: sticky;
				top: 56px;
				z-index: 2;
			}
			.campaign-scroll-track .circle-hidden {
				height: 640px;
				overflow: hidden;
				padding-top: 100px;
			}
			.campaign .arrow { display: none !important; }
			.campaign--mobile { display: none; }
		}
    @media (min-width:1200px){
    
        .banner_inner { padding-right: 3rem;}
    }
    @media (min-width:1400px){
        .banner_inner h1.hero-title { font-size: clamp(32px, calc(2.1rem + 1.5vw), 62px) !important;}
        
        .case-study-slider .card-dark {padding: 2.5em !important;}
        .game-inner {padding-top: 1rem;  padding-bottom: 1rem;}
        .game-inner p.small { font-size: clamp(18px, calc(1rem + 0.6vw), 20px) !important; margin-bottom:10px; display:inline-block;}
        .game-inner strong {font-size:38px !important;}
        .game-inner .car-img { margin-top: 2rem; margin-bottom:0px;}
    }
	@media (min-width:1800px){
		.game-inner { width: 90%;}
	}
    @media (min-width:1400px) and (max-width:1900px){
        .why-card h4 {font-size: 21px !important; }        
         .arrow {top: 40%;}
        .campaign .circle-wrapper { width: 960px; height: 960px;}
        div#ring { --radius: 548px !important;}
        .step-indicator {height: calc(var(--radius, 250px) - 430px);}
        .center-content {  top: 30%;}
}

 @media (min-width:1024px) and (max-width:1399px){
    .why-card h4 {font-size: 21px !important; min-height: 55px;}
    .arrow {top: 40%;}
        .campaign .circle-wrapper { width: 750px; height: 750px;}
        div#ring { --radius: 422px !important;}
        .center-content {  top: 36%;}
        .step-indicator { height: calc(var(--radius, 250px) - 350px);}

}
       @media (max-width:1400px){
		   .game-inner small {font-size: 14px;}
}
       @media (max-width:1024px){
        .circle-hidden.hide-screen {display: none;}
        .campaign_slide.mobile-screen {display:block;}
		 div#move-btn { margin-top: 40px; margin-bottom: 20px;}
		 .move-btn .btn-common-primary { position: static;  transform: inherit;  opacity:1; }
		 .game-inner small { font-size: 12px;}
		 .view_case { text-align: center;}
		.brand .box .icon { height: 80px; width: 80px;}
		   
		 .campaign-scroll-track.hide-screen {display:none;}
		 body .campaign.campaign--mobile { padding-bottom: calc(1rem + 1vw);} 


       }

@media (max-width:992px){

		.blog { padding-bottom: 7rem;}
	.guarantee .feature-card {
    background-image: none !important;
        border: 1px solid #018cff;
        border-radius: 15px;}
		section.guarantee { padding-bottom: 3.6rem !important;}
	
	}
    @media (max-width:980px){

        .why-card { margin-bottom: 0rem;}
.case-study-slider .justify-content-between {gap: 30px; justify-content: flex-start !important;  }
.slick-slide img {display:inline-block !important;}
div#move-btn a {display: block !important; position: static !important; transition: inherit !important;}
		
    }
        
        @media (max-width:767px){
			.banner_inner {text-align: center;}
			.banner_btn { text-align: center; display: inline-block;}
			
			.game-inner .d-flex.justify-content-between.my-3 { gap: 30px;}
			.box p {font-size:14px;}
			.counter { padding-top: 20px !important; padding-bottom: 20px !important;}
			.client_reten { margin-top: 5rem;}
			.why-card { margin-bottom: 0rem;}   
        .container{ max-width: 95%;}     
        .brand  a.btn-common { font-size: 14px;}
        .brand .box { padding: 1.3rem;}
		.brand .box .icon {height: 50px; width: 50px;}	
        .logo-pill {padding: 13px 25px 13px; width:176px;}
        .stat-label { font-size: 13px;}
        .container {max-width: 100%;}
        .stat-item { border-bottom: 1px solid #d7e4ff; margin-right: 2% !important;  margin-left: 2% !important;  width: 46%;  }
        .stat-item:nth-child(2), .stat-item:last-child { border-right: none; }
       .feature-box { text-align: center;} 
       .btn-common-primary {padding: 10px 14px; font-size: 15px;}
       
			    section.guarantee .feature-text {font-size: 16px !important;  }
            
            div#move-btn a { text-align: center; margin:0px;}
            .car-img { margin-top: 10px;}
           
           
            .feature-box span {font-size: 16px !important;}
            .box-slide { margin-top: 20px;}
           
            .btn-common {font-size: 14px;}
            h2 {font-size: 23px;}           
            .slick-next { left: 50% !important;}
            .slick-prev { left: 50% !important;}
            
            .campaign_slide { padding-bottom: 60px;}
            .campaign_slide .slick-prev, .campaign_slide .slick-next { bottom: 72px;}
            .c_content h2 {  margin-top: 25px;}
            .c_content h2 { font-size: 24px;}
			.why-card h4 { font-size: 16px !important;}
			div#move-btn { text-align: center; display: block;}
			div#move-btn a { margin-top: 15px !important;  display: inline-block !important;}
			section.hero-section {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/banner-bg.webp");  background-size: contain; background-position: bottom right; background-repeat:no-repeat;}
			
			.testimonial-slider { padding-bottom: 30px;}
			.mobile_scroll p.small.mb-0 {display: none;}			
			.service-box { margin-top: 15px;}
			a.learn-more { font-size: 16px;}
			
			.counter .row {border-bottom:none;}
		   .focused .mobile_scroll .icon-box { width: 30px; height: 30px;    padding: 6px;}
			.mobile_scroll .feature-card { padding: 12px; border-radius: 10px; display: flex !important; align-items: center; flex-direction: inherit !important; gap: 10px;}
			 .mobile_scroll .feature-card h6.fw-bold { margin-top: 0; margin-bottom:0px; width: calc(100% - 36px);}
			.stat-item { text-align: center; border-right: 1px solid rgba(255, 255, 255, 0.3); }			
			.result .stat-item{border-right:none;}
			.result .stat-item {border-bottom: 1px solid #626262;}
			.service  .section__head p {margin-top:0px; }
			
			.faq-sidebar-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/mobile-fq.webp") !important;}
			.faq-sidebar-card h5 { margin-top: 5.5rem; }
			.faq-sidebar-card {padding: calc(1.5rem + 1vw);}
			.faq-space {margin-top:20px;}
			 .faq-sidebar-card  a.btn-common { font-size: 14px;}
			 .faq-answer {font-size:14px !important;}
			.faq-question {font-size: 16px;}
			.faq-icon { font-size: 26px;}
			 .faq-section .section__head { margin-bottom: 1rem;}
			
			 .slick-next:before, .slick-prev:before {  height: 50px !important; width: 50px !important;}
			 .game-inner small {font-size: 14px;line-height: 1.3; min-height: 30px;  display: inline-block;}
			
			.result_common  p.mb-2.text-primary { margin-top: 0;}
			
			    
			
			
        }
	@media (max-width:576px){
		section.guarantee { padding-bottom: 3.5rem !important;}
		.guarantee .feature-card {border-radius: 10px !important; background-image: none !important; background-color: #000; background: var(--dark-bg); border:1px solid #018cff; padding:1.5rem;}

	}

</style>


<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->


<section class="hero-section">
    <div class="container container--narrow">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="banner_inner text-white pt-4 pt-lg-0 wow animate__animated animate__fadeInLeft"  data-wow-duration="1s"  data-wow-delay="0.10s">
                    <h1 class="hero-title">
                        Acquire High-Authority Mentions
                        <span class="accent text-primary">That Drive Rankings & Revenue</span>
                    </h1>
                    <p class="hero-subtitle mt-4 mb-4 mb-lg-5">
                        viaENS is an <strong>SEO-focused Digital PR and Authority Link Building partner</strong> helping brands secure <strong>high-authority editorial backlinks</strong> in regulated and high-competition industries
                    </p>
                  
				<div class="banner_btn">
                   <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary ">
										<span>Get a Free Authority Audit</span>
										<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										</span>
									</a>
				</div>
                </div>
            </div>
            <div class="col-md-6">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/hero-section-img.webp"  alt="Banner Image" class="wow animate__animated animate__fadeInRight"  data-wow-duration="1s"  data-wow-delay="0.20s">
            </div>
        </div>
    </div>
	
</section>

<!-- ═══════════════════════════════════════════════════════
     Counter
════════════════════════════════════════════════════════ -->

<section class="py-5 text-center counter ">
   <div class="container container--narrow">
        <div class="row g-0 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
            <div class="col-6 col-md-3 stat-item py-4">
                <div class="stat-num">20,000<span class="plus">+</span></div>
                <div class="stat-label">Links Secured</div>
            </div>
			<div class="col-6 col-md-3 stat-item py-4">
                <div class="stat-num">30<span class="plus">+</span></div>
                <div class="stat-label">Industries Served</div>
            </div>
            <div class="col-6 col-md-3 stat-item py-4">
                <div class="stat-num">50K<span class="plus">+</span></div>
                <div class="stat-label">Links secured since 2014</div>
            </div>
            
            <div class="col-6 col-md-3 stat-item py-4">
                <div class="stat-num">2.5K<span class="plus">+</span></div>
                <div class="stat-label">Clients Served</div>
            </div>
        </div>
  </div>
</section>
<!-- ═══════════════════════════════════════════════════════
     Trusted
════════════════════════════════════════════════════════ -->

<section class="py-lg-5  text-center trusted ">
     <div class="container container--narrow">
             <div class="row g-0 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">

            <div class="col-12">
                <div class="hero-badge mb-lg-5 mb-3 section__head"><h2>We Are The Trusted Choice Of <br>
                    <span class="accent text-primary">Leading Brands</span> in Regulated Market</h2>
                </div>	
            </div>
       </div>
    </div>

	<div style="overflow:hidden;">
		<div class="logo-scroll-track">
			<!-- Set 1 -->
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bet.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/draft.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bet365.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/holding.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/poker.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/hill.webp" class="img-fluid" alt="Logo"></div>			
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bookies.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/fortis.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/rotowire.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/stellar.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/increv.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/ggbet.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/ocere.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/eneba.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/eldorado.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/privateinternet.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/cyberghost.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/fatjoe.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/omnia.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/depositphoto.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/visaprint.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pjmar.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/acceleron.webp" class="img-fluid" alt="Logo"></div>
           

            <!-- Set 2 -->
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bet.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/draft.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bet365.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/holding.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/poker.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/hill.webp" class="img-fluid" alt="Logo"></div>			
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bookies.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/fortis.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/rotowire.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/stellar.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/increv.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/ggbet.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/ocere.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/eneba.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/eldorado.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/privateinternet.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/cyberghost.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/fatjoe.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/omnia.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/depositphoto.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/visaprint.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pjmar.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/acceleron.webp" class="img-fluid" alt="Logo"></div>
            
			
			
		</div>


        <div class="logo-scroll-track reverse-track pb-4">
			<!-- Set 1 -->
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/stake.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/leo.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/uni.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/caesar.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/fanduel.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bet1.webp" class="img-fluid" alt="Logo"></div>			
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/skycoach.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tradingview.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/gameboost.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/kenso.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/linkjuice.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/casinos.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/reputation.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bazcom.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/uprankd.webp" class="img-fluid" alt="Logo"></div>	
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/alliance.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/uprankd.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/betus.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/ceta.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/b2broker.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/kape.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/gammastack.webp" class="img-fluid" alt="Logo"></div>			
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/express.webp" class="img-fluid" alt="Logo"></div>
			
        

            <!-- Set 2 -->
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/stake.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/leo.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/uni.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/caesar.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/fanduel.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bet1.webp" class="img-fluid" alt="Logo"></div>			
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/skycoach.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tradingview.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/gameboost.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/kenso.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/linkjuice.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/casinos.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/reputation.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/bazcom.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/uprankd.webp" class="img-fluid" alt="Logo"></div>	
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/alliance.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/uprankd.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/betus.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/ceta.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/b2broker.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/kape.webp" class="img-fluid" alt="Logo"></div>
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/gammastack.webp" class="img-fluid" alt="Logo"></div>			
			<div class="logo-pill"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/express.webp" class="img-fluid" alt="Logo"></div>
          
			
			
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Built for Brands
════════════════════════════════════════════════════════ -->

<section class="section  text-white dark-bg brand">
  <div class="container container--narrow">
     <div class="row g-0 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
        <div class="col-lg-12">
            <!-- Heading -->
            <div class="mb-5 section__head">
            <p class="text-primary mb-2 fw-medium"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon"> Who We Serve</p>
            <h2 class="fw-bold">
                <span class="text-primary">Built for Brands</span> That Compete & Agencies That Deliver
            </h2>
            <p class="">
                viaENS supports <strong>brands scaling growth</strong> and <strong>agencies managing SEO for multiple clients.</strong>
            </p>
            </div>
        </div>
    </div>

    <!-- Cards -->
    <div class="row g-5 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">

      <!-- Card 1 -->
        <div class="col-lg-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.16s">
        <div class="brand-box box d-flex flex-column w-100">
          <!-- Icon -->
          <div class="mb-4">
            <div class="icon">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/brand.webp" class="img-fluid" alt="Brands">
            </div>
          </div>

          <h3 class="text-primary">For Brands</h3>
          <p class="fw-medium agencyfont">Your Dedicated Digital PR & Link Building Partner</p>

          <p class=" flex-grow-1">
           viaENS works as your extended SEO team, helping brands to enhance organic visibility by securing high-authority editorial backlinks with complete transparency.
          </p>

          <a href="https://codebrewdev.wpengine.com/viaens-brands/" class="btn-common btn--lg btn-common-primary ">
                <span>Explore More</span>
                <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                </span>
        </a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-lg-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
        <div class="agency-box box d-flex flex-column w-100">

          <!-- Icon -->
          <div class="mb-4">
             <div class="icon">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency.webp" class="img-fluid" alt="Brands">
            </div>
          </div>

          <h3 class="text-success">For Agencies</h3>
          <p class="fw-medium agencyfont">White-Label Enterprise Link Building Partner</p>

          <p class=" flex-grow-1">
            viaENS delivers <strong>white-label editorial link acquisition</strong> to scale link building for clients
            without building the infrastructure internally.
          </p>

          <a href="https://codebrewdev.wpengine.com/viaens-agency/" class="btn-common btn--lg btn-common-primary ">
                <span>Explore More</span>
            <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
            </span>
        </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Focused Digital
════════════════════════════════════════════════════════ -->
<section class="section focused">
    <div class="container container--narrow">

            
                <div class="row align-items-center wow animate__animated animate__fadeIn" data-wow-duration="1s"  data-wow-delay="0.2s">
            
            <!-- LEFT IMAGE -->
                    <div class="col-lg-6 position-relative mb-4 mb-lg-0">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/seo_img.webp" alt="Team">
                    
                    </div>

                    <!-- RIGHT CONTENT -->
                    <div class="col-lg-6">
                    <p class="text-primary fw-medium mb-2"> <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon"> About ViaENS</p>
					<div class="section__head  mb-3">
							<h2 class="fw-bold">
								<span class="text-primary"> An SEO</span> - Focused Digital PR Link Acquisition Agency
							</h2>
					</div>
                    <p >viaENS helps brands and agencies  win rankings in <strong>industries where traditional link building fails.</strong> We specialize in <strong>regulated and high-CPC industries.</strong> Our campaigns focus on one goal- Securing high-authority editorial backlinks that move rankings.
                    </p>
                    </div>

        </div>
    </div>
         <div class="container container--narrow">
                <div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                    <div class="col-lg-12">
                        <h5 class="fw-bold mb-4 mt-2 mt-lg-5">We Operate On Five Dedicated Principals</h5>
                    </div>
                </div>
        

                <div style="overflow:hidden;">

                <!-- FEATURES -->
                        <div class="dedicated-principal " >
                            
                            <div class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-3 mobile_scroll">                             


                                    <!-- repeat 1 -->
									<div class="col">
										<div class="d-flex mb-2 feature_card" >
                                        <div class="feature-card h-100 w-100 d-flex flex-column">
                                            <div class="icon-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/principal1.webp" alt="Icon">  </div>
                                            <h6 class="fw-bold">Accountability</h6>
                                            <p class="small mb-0">
                                                Every campaign starts with a competitive SEO authority audit.
                                            </p>
                                        </div>
                                    </div>
										
									</div>
                                    
								<div class="col">
									<div class=" d-flex mb-2 feature_card">
                                        <div class="feature-card h-100 w-100 d-flex flex-column">
                                           
											<div class="icon-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/principal2.webp" alt="Icon"> </div>
                                            <h6 class="fw-bold">Empathy</h6>
                                            <p class="small mb-0">
                                                Placements come from direct outreach to real publications, not marketplaces.
                                            </p>
                                        </div>
                                    </div>
										
									</div>

                                    
								<div class="col">
									<div class=" d-flex mb-2 feature_card">
                                        <div class="feature-card h-100 w-100 d-flex flex-column">
                                             <div class="icon-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/principal3.webp" alt="Icon"> </div>
                                            <h6 class="fw-bold">Relationship</h6>
                                            <p class="small mb-0">
                                               No PBNs. No link farms. Only trusted editorial publishers.
                                            </p>
                                        </div>
                                    </div>
										
									</div>

                                    
								<div class="col">
									<div class=" d-flex mb-2 feature_card">
                                        <div class="feature-card h-100 w-100 d-flex flex-column">
                                            <div class="icon-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/principal4.webp" alt="Icon"> </div>
                                            <h6 class="fw-bold">Transparency</h6>
                                            <p class="small mb-0">
                                                You see original publisher invoices with zero hidden markup
                                            </p>
                                        </div>
                                    </div>
										
									</div>

                                    
									<div class="col col-12">
										<div class=" d-flex mb-2 feature_card">
											<div class="feature-card h-100 w-100 d-flex flex-column">
												<div class="icon-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pri_5.svg" alt="Icon"> </div>
												<h6 class="fw-bold">ROI</h6>
												<p class="small mb-0">
													Link velocity is built for stable, long-term ranking growth.
												</p>
											</div>
										</div>
										
									</div>
                                     

                                    <!-- repeat end here -->
                                </div> 
                          
                            

                        </div>
			</div>
		 </div>

</section>

<!-- ═══════════════════════════════════════════════════════
     Services We Offer 
════════════════════════════════════════════════════════ -->
<section class="section service blue-background">
    <div class="container container--narrow">

                     <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-12">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-5 text-white section__head">
                            <p class=" mb-2 fw-medium"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon white-star"> Services We Offer</p>
                            <h2 class="fw-bold ">
                                Editorial Link Acquisition In Regulated Markets
                            </h2>
                        
                            </div>
                        </div>
                    </div>
				<div class="d-none d-sm-block">
                     <div class="row g-4 align-items-stretch wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <!-- Card 1 -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s1.webp" alt="Service" class="service-img"></div>
                                <h5>Editorial Link Building</h5>
                                <p class="text-muted flex-grow-1">Secure high-authority editorial backlinks from trusted publications with real traffic and strong topical relevance.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-editorial/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s2.webp" alt="Service" class="service-img"></div>
                                <h5>Premium Media Placements</h5>
                                <p class="text-muted flex-grow-1">Earn press coverage and editorial backlinks through targeted outreach to industry publications and media platforms.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-premium-media/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s3.webp" alt="Service" class="service-img"></div>
                                <h5>Brand Mentions/Authority Signals</h5>
                                <p class="text-muted flex-grow-1">Place contextual backlinks in existing high-ranking content for faster authority transfer.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-brand-mentions-authority-signals/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s4.webp" alt="Service" class="service-img"></div>
                                <h5>International Authority Campaigns</h5>
                                <p class="text-muted flex-grow-1">Secure high-authority editorial backlinks from trusted publications with real traffic and strong topical relevance.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-international-authority/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Niche.webp" alt="Service" class="service-img"></div>
                                <h5>Niche Edits</h5>
                                <p class="text-muted flex-grow-1">AI-powered SEO systems that enhance content strategy, keyword targeting, and authority building for scalable organic growth.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-niche-edits/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 6 -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s6.webp" alt="Service" class="service-img"></div>
                                <h5>Content Writing</h5>
                                <p class="text-muted flex-grow-1">Place contextual backlinks in existing high-ranking content for faster authority transfer.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-content-writing/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                    </div>
			</div>
			<!-- mobile version -->
		<div class="d-block d-sm-none mt-3">
					<div class="row g-4 align-items-stretch wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
										<!-- Card 1 -->

										<div class="accordion" id="accordionExample">
												<div class="accordion-item">
													<h2 class="accordion-header" id="headingOne">
													<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
														Editorial Link Building
													</button>
													</h2>
													<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
													<div class="accordion-body">
														
														<p class="text-muted flex-grow-1">Secure high-authority editorial backlinks from trusted publications with real traffic and strong topical relevance.</p>
														<a href="https://codebrewdev.wpengine.com/viaens-editorial/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
															<div class="button-icon-container arrow-white">
																<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
																<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
															</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s1.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div>
											
											
												<div class="accordion-item">
													<h2 class="accordion-header" id="headingTwo">
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
														Premium Media Placements
													</button>
													</h2>
													<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
													<div class="accordion-body">
														
														<p class="text-muted flex-grow-1">Earn press coverage and editorial backlinks through targeted outreach to industry publications and media platforms.</p>
												<a href="https://codebrewdev.wpengine.com/viaens-premium-media/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
													<div class="button-icon-container arrow-white">
														<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
														<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
													</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s2.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div>  
											
											
												<!-- Card 3 -->

												<div class="accordion-item">
													<h2 class="accordion-header" id="headingThree">
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
														Brand Mentions/Authority Signals
													</button>
													</h2>
													<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													   
														<p class="text-muted flex-grow-1">Place contextual backlinks in existing high-ranking content for faster authority transfer.</p>
												<a href="https://codebrewdev.wpengine.com/viaens-brand-mentions-authority-signals/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
													<div class="button-icon-container arrow-white">
														<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
														<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
													</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s3.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div> 
												<!-- Card 4 -->

												<div class="accordion-item">
													<h2 class="accordion-header" id="headingFour">
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
														International Authority Campaigns
													</button>
													</h2>
													<div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													   
													   <p class="text-muted flex-grow-1">Secure high-authority editorial backlinks from trusted publications with real traffic and strong topical relevance.</p>
												<a href="https://codebrewdev.wpengine.com/viaens-international-authority/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
													<div class="button-icon-container arrow-white">
														<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
														<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
													</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s4.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div>  
											<!-- Card 5 -->

												<div class="accordion-item">
													<h2 class="accordion-header" id="headingFive">
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
														Niche Edits
													</button>
													</h2>
													<div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													   
													   <p class="text-muted flex-grow-1">AI-powered SEO systems that enhance content strategy, keyword targeting, and authority building for scalable organic growth.</p>
												<a href="https://codebrewdev.wpengine.com/viaens-niche-edits/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
													<div class="button-icon-container arrow-white">
														<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
														<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
													</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Niche.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div> 
											
											<!-- Card 6 -->
												<div class="accordion-item">
													<h2 class="accordion-header" id="headingSix">
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
														Content Writing
													</button>
													</h2>
													<div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													  
													   <p class="text-muted flex-grow-1">Place contextual backlinks in existing high-ranking content for faster authority transfer.</p>
												<a href="https://codebrewdev.wpengine.com/viaens-content-writing/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
													<div class="button-icon-container arrow-white">
														<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
														<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
													</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s6.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div>  


										</div>                    

					</div>
				</div>
    </div>
</section>
<!-- ═══════════════════════════════════════════════════════
     See Industries
════════════════════════════════════════════════════════ -->


<section class="section ai_seco text-white">
    <div class="container container--narrow">
				<div class="dark-bg aiseo">
                    <div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
						<div class="col-12 col-lg-5 " >
							<div class="ai_seo_card">
								<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/aiseo.webp" alt="Ai Seo">
							</div>
							
						</div>
						<div class="col-12 col-lg-7">
							<div class="ai_seo_content">
								<div class="section__head mb-4">
									<h2>Why Links Are Important for Your AI SEO</h2>
                            	</div>
								<p>Links remain one of the strongest authority signals in AI-driven search. High-quality backlinks act as editorial endorsements, helping search engines and AI models determine which content is credible, relevant, and worth ranking or citing.	</p>
									<p>They also accelerate discovery and indexing, strengthen topical authority, and improve your chances of appearing in AI-generated answers and summaries.</p>
									<p>In AI SEO, it’s not about volume—<strong>it’s about earning contextual links from trusted, relevant sources that reinforce your brand’s authority across the web.</strong></p>
									<a href="https://codebrewdev.wpengine.com/viaens-ai-seo/" class="btn-common btn--lg btn-common-primary ">
											<span>Explore AI SEO Services</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
									</a>
								
							</div>
							
						</div>
					</div>
			</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     See Industries
════════════════════════════════════════════════════════ -->


<section class="section see_industry">
    <div class="container container--narrow">
                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-7 col-12">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-3 text-white section__head">
                            <h2 class="fw-bold mb-lg-3">
                                See Industries <span class="text-primary">We Serve </span> </h2>  
                                <p>viaENS delivers editorial link building services across high-competition and regulated industries where authority, compliance, and trust are critical for SEO success.</p>                      
                            </div>
                        </div>
                    </div>

                    
                   <div class="row g-4 text-white mt-lg-5 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon1.svg" alt="icon"> </div>
                            <h4 class="flex-grow-1">iGaming & Sports Betting</h4>
								<div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                             

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.3s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon8.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Finance & Trading</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon7.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Crypto & Blockchain</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.5s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon6.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">VPN & Cybersecurity</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.6s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon5.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">CBD & Health</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.7s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon4.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">SaaS & Technology</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon3.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Dating — non-adult</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon2.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Healthcare & Lifestyle</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
					   <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.7s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/education.webp" alt="icon"></div>
                             <h4 class="flex-grow-1">Legal & Law Firms</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/education2.webp" alt="icon"></div>
                             <h4 class="flex-grow-1">Education & E-Learning</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.9s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/real_estate.webp" alt="icon"></div>
                             <h4 class="flex-grow-1">Real Estate & Mortgage</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
					    <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.9s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/travel.webp" alt="icon"></div>
                             <h4 class="flex-grow-1">Travel & Lifestyle</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">								
								</div>
                            </div>
                        </div>
                    </div>

    </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Our Campaign
════════════════════════════════════════════════════════ -->
<div class="campaign-scroll-track hide-screen">
    <section class="section campaign">
            <div class="container container--narrow">

        <!-- Heading -->
        <div class="row justify-content-center mb-3 mb-lg-4 wow animate__ animate__fadeIn animated" data-wow-duration="1s" data-wow-delay="0.2s">
            <div class="col-12">
                <div class="text-center section__head mb-2">
                    <p class="text-primary mb-2 fw-medium">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon">
                        Our Campaign Framework
                    </p>
                    <h2>From <span class="accent text-primary">Discovery to Live Links.</span> Every Step Documented.</h2>
                    <p>We follow a stage-gated process built for performance-driven SEO leaders who measure outcomes, not activity.</p>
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
                            <div class="label">Discovery & Brief</div>
                        </div>
                    </div>

                    <div class="step" data-i="1" style="--angle: 72deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">2</div>
                            <div class="label">Backlinks Audit</div>
                        </div>
                    </div>

                    <div class="step" data-i="2" style="--angle: 144deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">3</div>
                            <div class="label">Publisher Shortlisting</div>
                        </div>
                    </div>

                    <div class="step" data-i="3" style="--angle: 216deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">4</div>
                            <div class="label">Outreach & Placement</div>
                        </div>
                    </div>

                    <div class="step" data-i="4" style="--angle: 288deg;">
                        <div class="step-inner">
                            <div class="step-indicator"></div>
                            <div class="num">5</div>
                            <div class="label">Reporting & Quality Assurance</div>
                        </div>
                    </div>

                </div>

                <!-- Center Content -->
                <div class="center-content">
                    <h3 id="title">Discovery & Brief</h3>
                    <p id="desc">We learn your brand, goals, budgets and requirements upfront.</p>

                    <div class="audit-card">
                        <img id="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step1.webp" alt="Step Image">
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

<section class="section campaign campaign--mobile">
    <div class="container container--narrow">
        <div class="">
            <div class="row justify-content-center mb-3 mb-lg-4 wow animate__ animate__fadeIn animated" data-wow-duration="1s" data-wow-delay="0.2s">
                <div class="col-12">
                    <div class="text-center section__head mb-2">
                        <p class="text-primary mb-2 fw-medium">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon">
                            Our Campaign Framework
                        </p>
                        <h2>From <span class="accent text-primary">Discovery to Live Links.</span> Every Step Documented.</h2>
                        <p>We follow a stage-gated process built for performance-driven SEO leaders who measure outcomes, not activity.</p>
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
                    <h2>Discovery & Brief</h2>
                    <p>We learn your brand, goals, budgets and requirements upfront.</p>
                </div>
            </div>

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step2.webp" alt="Strategic Roadmap">
                    </div>
                    <h2>Backlinks Audit</h2>
                    <p>We analyze your and your competitors' backlinks and find the gaps ranking them higher.</p>
                </div>
            </div>

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step3.webp" alt="Outreach & Placements">
                    </div>
                    <h2>Publisher Shortlisting</h2>
                    <p>We handpick relevant publishers and send them over for your approval.</p>
                </div>
            </div>

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step4.webp" alt="Authority Scaling">
                    </div>
                    <h2>Outreach & Placement</h2>
                    <p>Our team of experts manages the pitching, follow-ups, and placement end-to-end.</p>
                </div>
            </div>

            <div class="slide-item">
                <div class="c_content">
                    <div class="c_img">
                        <img class="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step5.webp" alt="Reporting & Optimisation">
                    </div>
                    <h2>Reporting & Quality Assurance</h2>
                    <p>Every link is verified, indexed, and reported with complete transparency.</p>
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
                            <p class=" mb-2 text-primary fw-medium"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon "> Results Our Hold Ourselves To</p>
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


<!--                     <div class="row g-0 client_reten wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-6 col-md-3 stat-item py-4">
                            <div class="stat-num">92<span class="plus">%</span></div>
                            <div class="stat-label">Client Retention</div>
                        </div>
                        <div class="col-6 col-md-3 stat-item py-4">
                            <div class="stat-num">78<span class="plus">%</span></div>
                            <div class="stat-label">Average Ranking Lift</div>
                        </div>
                        <div class="col-6 col-md-3 stat-item py-4">
                            <div class="stat-num">3.2<span class="plus">x</span></div>
                            <div class="stat-label">Traffic Growth in 6 Months</div>
                        </div>
                        <div class="col-6 col-md-3 stat-item py-4">
                            <div class="stat-num">4-8<span class="plus">Weeks</span></div>
                            <div class="stat-label">Average Placement Timeline</div>
                        </div>
                        </div> -->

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
                            <h2 class="fw-bold text-center">Here is What Our Clients Say About Us </h2>
                    </div>
                </div>
            </div>

            <div class="testimonial-slider">

                <!-- Card 1 -->
                <div class="box-slide">
                    <div class="testimonial-card bg-light">
                           <div class="stars">
								<i class="fas fa-star"></i>
								<i class="fas fa-star"></i>
								<i class="fas fa-star"></i>
								<i class="fas fa-star"></i>
								<i class="fas fa-star-half-alt"></i>
							</div>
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
                        <div class="stars">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
						</div>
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

                        <div class="stars">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
						</div>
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
                            <div class="stars">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
						</div>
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
                        <div class="stars">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
						</div>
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

                        <div class="stars">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
						</div>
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
     Publishing Partner
════════════════════════════════════════════════════════ -->

<section class="section section_publishing">
	<div class="container container--narrow">
		<div class="row justify-content-center mb-3 mb-lg-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12 col-xl-8">
                 
				<div class="text-center section__head mb-2">
                    <p class="text-primary mb-2 fw-medium"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon"> Our Digital Publishing Partners</p>
					<h2>The Publisher Network That Took Years to <br>
                    <span class="accent text-primary">Build- Yours From Day One</span></h2>
                    <p class=""> viaENS maintains relationships with 500+ vetted publishers across 20+ markets across tech, finance, gambling, cybersecurity, and global media and many more with 50M+ Combined Monthly Audience Reach</p>
				</div>
			</div>
		</div>
		<div class="row row-cols-3 row-cols-md-4 row-cols-lg-6 g-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/forbes.webp" alt="Forbes">
				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.3s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/usa.webp" alt="USA">
				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.4s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Business.webp" alt="Business Partner">
				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.5s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/guardian.webp" alt="Guardian">
				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.6s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/dailymail.webp" alt="Dail Mail">
				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.1s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/techradar.webp" alt="Techradar">
				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tom.webp" alt="Tom">
				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.3s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/wired.webp" alt="Wired">
				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.4s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tech.webp" alt="tech">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.5s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/invest.webp" alt="Invest">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.6s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/motley.webp" alt="Motley">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.1s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/finder.webp" alt="Finder">

				</div>
			</div>
			<!-- Row 3 -->
			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/coin.webp" alt="coin">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.3s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/benzinga.webp" alt="benzinga">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.4s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/casino.webp" alt="casino">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.5s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/gambling.webp" alt="gambling">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.6s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/odds.webp" alt="odds">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.7s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pokers.webp" alt="pokers">

				</div>
			</div>


			<!-- Row 4 -->
			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.18s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/gambling_inside.webp" alt="Gambling Inside">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.19s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/healthline.webp" alt="Healthline">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.20s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/medical_new.webp" alt="Medical News Today">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.21s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/leafly.webp" alt="Leafly">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.22s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/handelsblatt.webp" alt="Handelsblatt">

				</div>
			</div>

			<div class="col wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.23s">
					<div class="stack">
					<img class="img-fluid " src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/news.webp" alt="News">

				</div>
			</div>

		</div>

	</div>
</section>



<!-- ═══════════════════════════════════════════════════════
     Our Client
════════════════════════════════════════════════════════ -->


<section class="guarantee section dark-bg text-white">
    <div class="container container--narrow">
            <div class="row mb-2 mb-lg-5">
                <div class="col-12 col-lg-6 mx-auto  text-center section__head mb-0">
					<h2>Do Not Pay a Penny – <span class="text-primary">Our Guarantee</span></h2>
                    <p >
                    These are the structural rules that govern every campaign our Link Acquisition Agency runs, for every brand, without exception.</p>
                </div>
            </div>
              <div class="row g-4">

                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3  col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pay.svg" alt="icon"></div>
                    <div class="feature-title">1yr replacement </div>
                    <div class="feature-text">
                    Our service fee is raised only after your placement is confirmed live, indexed, and has cleared our full QA checklist—live URL, DR accuracy, anchor match, and traffic benchmarks. You do not pay for a link that does not exist or has not passed verification.

                    </div>
                </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/six.svg" alt="icon"></div>
                    <div class="feature-title">Pay only after live links</div>
                    <div class="feature-text">
                    Any placement removed within six months of going live is replaced at our cost or credited in full. This applies to every confirmed placement across every campaign.
                    </div>
                </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.6s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/zero.svg" alt="icon"></div>
                    <div class="feature-title">Complete transparency and Reporting</div>
                    <div class="feature-text">
                    You receive the original publisher invoice unmodified, exactly as we receive it. You pay the publisher directly at the negotiated rate. Our service fee is invoiced separately only after delivery is confirmed.

                    </div>
                </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/verfied.svg" alt="icon"></div>
                    <div class="feature-title">Guaranteed Indexed Articles</div>
                    <div class="feature-text">
                    Every placement is validated for indexation, authority metrics, anchor accuracy, and traffic benchmarks before it is reported or invoiced. No billing is initiated without complete verification.
                    </div>
                </div>
                </div>

            </div>
    </div>
</section>



<!-- ═══════════════════════════════════════════════════════
     Blog
════════════════════════════════════════════════════════ -->

<section class="section blog">
    <div class="container container--narrow">
                    <div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="mb-3 mb-lg-8 col-lg-8 col-12">
                            <!-- Heading -->
                            <div class=" section__head mb-2" >
                                 <p class=" mb-2 text-primary fw-medium"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon "> Resources</p>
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
				<!-- mobile version -->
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
            How do you ensure the quality of every editorial link placement?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Every publisher in our network passes a structured manual review before entering any campaign,  covering organic traffic volume, publishing frequency, editorial standards, topical relevance to your niche, indexation health, and site ownership integrity. Our QA team verifies every placement for live status, DR accuracy, anchor match, and indexation confirmation before it enters your campaign report. Nothing is reported as delivered until it passes that verification process in full.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Which industries and niches do you specialise in?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Our Link Acquisition practice was built specifically for regulated and high-competition verticals including  iGaming, sports betting, casino, trading and finance, VPN, CBD, vape, dating (non-adult), digital gaming marketplaces, healthcare, SaaS, tourism, and food and lifestyle brands.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            How long before we see measurable ranking results?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">First placements typically go live within 7 to 14 days for niches and geos with existing publisher relationships in our network. Measurable DR movement and ranking shifts are typically visible within 60 to 90 days of sustained editorial link acquisition , depending on your current DR, the competitive authority gap, and your campaign volume. Our team documents baseline metrics at campaign launch so progress is measured against evidence, not expectation.
</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Do you work with SEO firms and deliver under their brand?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes- white-label fulfillment for SEO firms managing regulated-niche client portfolios is one of our three primary service models. We deliver under your brand, match your reporting format and documentation standards, and maintain complete confidentiality at every stage. We will execute whatever NDAs are required. Your clients will not know we are involved. We have never contacted a white-label partner's client directly and will not do so under any circumstance.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Can we review and approve publishers before outreach begins?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Always. Publisher shortlists are shared with you for review and sign-off before our team initiates a single outreach contact. You approve every publisher on the list. Outreach does not begin until that approval is confirmed. No placement goes live without your prior review of the target publication. This applies to every campaign our team manages — not as an optional feature, but as a standard process.</div>
        </div>


        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            How does your pricing and billing model work?

            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">We share the original publisher invoice with you-  unmodified, exactly as received. You pay the publisher directly at the negotiated rate. We add no markup. Our service fee is a separate, standalone charge covering strategy, outreach, negotiations, QA, and reporting — invoiced only after your placements are confirmed live. You receive two distinct line items for every placement: the publisher's rate and our fee. No blended pricing. No hidden margins.</div>
        </div>

        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           What is your minimum engagement size?


            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">We work with brands at $500k+ ARR and SEO firms managing regulated-niche portfolios with a committed monthly link acquisition budget. Our model is engineered for structured, multi-month editorial link acquisition campaigns where strategy, velocity modelling, and geo-targeting compound over time to produce measurable authority gains. We are not the right partner for single link orders or short-term testing budgets ,  and we will confirm that directly before any commitment is made.</div>
        </div>

         <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           What makes viaENS structurally different from other vendors?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Four things distinguish our model at a structural level. First,  you pay publishers at cost with zero markup and see every original invoice. Second,  our service fee is invoiced only after confirmed live delivery, not on campaign start. Third,  every placement carries six-month protection with no negotiation required on replacement or credit. Fourth,  our publisher network was built specifically inside regulated industries through direct relationship outreach.</div>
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
     Ready to Build
════════════════════════════════════════════════════════ -->

<section class="section build">
	<div class="container container--narrow">
		<div class="row justify-content-center mb-3 mb-lg-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                  <div class="col-12">
                    <div class="text-center build_box">
                        <div class="row">
                                <div class=" col-xl-8 mx-auto">
                                            <p class="text-primary mb-2 ready fw-medium"><span><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon"> Ready to Build Authority That Compound</span></p>
                                            <h2>Tell Us About Your Campaign & We’ll Tell You What’s Possible</h2>
                                            <p class="m-4"> Qualified enquiries receive a preliminary publisher shortlist, a structured campaign <br>outline, and clear next steps within 24 business hours.</p>
                                            <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2 mx-auto mt-lg-1">
                                                                <span>Book a Strategy Call</span>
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
<!-- circle slider -->
<script>
jQuery(document).ready(function ($) {

    const wpThemeUrl = "https://codebrewdev.wpengine.com/wp-content/themes/Avada-Child-Theme";

    const steps = [
        {
            title: "Discovery & Brief",
            desc: "We learn your brand, goals, budgets and requirements upfront.",
            image: `${wpThemeUrl}/viaens/step1.webp`
        },
        {
            title: "Backlinks Audit",
            desc: "We analyze your and your competitors' backlinks and find the gaps ranking them higher.",
            image: `${wpThemeUrl}/viaens/step2.webp`
        },
        {
            title: "Publisher Shortlisting",
            desc: "We handpick relevant publishers and send them over for your approval.",
            image: `${wpThemeUrl}/viaens/step3.webp`
        },
        {
            title: "Outreach & Placement",
            desc: "Our team of experts manages the pitching, follow-ups, and placement end-to-end.",
            image: `${wpThemeUrl}/viaens/step4.webp`
        },
        {
            title: "Reporting & Quality Assurance",
            desc: "Every link is verified, indexed, and reported with complete transparency.",
            image: `${wpThemeUrl}/viaens/step5.webp`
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
<!-- testimonial slider -->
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
<!-- case study hover button-->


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
