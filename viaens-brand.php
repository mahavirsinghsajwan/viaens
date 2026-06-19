<?php
/**
 * Template Name: Viaens Brand Page 
 *
 */
?>

<?php get_header('viaens'); ?>
<style>  

/*---- banner section ---*/
html { scroll-behavior: smooth;}	
.stat-item { text-align: center; border-right: 1.18px solid #2c2c2c;}
.stat-item:last-child {border-right: none;}
	.hide-d {display:none;}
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
.logo-pill {width: 275px; margin-right: 12px; letter-spacing: .5px; display: flex; flex-direction: column; justify-content: center; align-items: center;
gap: 8px; padding: 17px 37px 17px; border-radius: 500px;box-shadow: 0 4px 4px 0 rgba(190, 190, 190, 0.25);  border: solid 1px #f5f5f5;  background-color: #fff;   margin-top: 10px; margin-bottom: 10px;}

/*---------bannner sec -----*/
.hero-section {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/hero_sec.webp") !important; background-size: cover !important;
    background-position: bottom center !important;}
.stat-num { line-height: 1; font-weight: 900; font-size: clamp(22px, 5vw, 47px);  font-family: 'Satoshi-Black';}    
.stat-label { font-size: 16px; margin-top: 7px;  font-weight: 500; color: rgba(179, 179, 179, 1);}
.btn-nobg {background:transparent !important; box-shadow:none !important;}
h1.hero-title { font-size: clamp(30px, 2.5vw + 1rem, 62px);}

/*--- result  ----*/
section.section.result {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/speaker.webp") !important;  background-size: cover !important;
    background-position: bottom center !important;}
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
.result .slide-item h4 {font-weight:600;}	
.stat-num span.plus {  margin-left: 0.4rem;}
.client_reten {border-bottom: 1px solid #d7e4ff; padding-bottom: 20px; margin-bottom: 1rem;}
.stars {color: #F7871B; font-size: 16px; letter-spacing: 2px;  margin-bottom: 0px;}
.profile { display: flex; align-items: center; gap: 12px;  margin-top: 5px; border-top: 1px dashed rgba(192, 205, 216, 1);  padding-top: 15px;}
.profile img { width: 45px; height: 45px;border-radius: 50%; object-fit: cover; }
.business-growth {background: #ffffff; border-radius: 12px; padding: 16px; margin-top: 15px; display: flex; justify-content: space-between; align-items: flex-end;  box-shadow: -1px 5px 7px #ccc;}
.growth-value {font-size: clamp(18px, calc(1rem + 0.6vw), 46px) !important; font-weight: 600; font-family: 'Satoshi-Black';}
.case-study-slider .slide-item { margin: 0 14px;}
.case-study-slider .slick-list { margin: 0 -14px;}
.client_reten { margin-top: 5rem;}
.case-study-slider { position: relative;  padding-bottom: 60px; /* space for arrows */}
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
.view_case {position: relative;}	
.move-btn .btn-common-primary {position: absolute; pointer-events: auto; white-space: nowrap; width: max-content;  height: auto; flex-shrink: 0;  padding: 14px 25px;  text-decoration: none;
   top: 50%; left: 50%; transform: translate(-50%, -50%); opacity:0;}
	.card-dark:hover .move-btn .btn-common-primary {opacity:1;}
.card-dark {  position: relative;}  
.card-dark:hover .car-img img {opacity:0.4;}
.result .stat-label {  color: rgba(255, 255, 255, 0.8) !important;}		
section.section.result.speak_loud { padding-bottom: calc(3rem + 3vw);}
.speak_loud .case-study-slider .slick-prev {right: 150px;transform: translateX(20px);left: inherit;}
.speak_loud .case-study-slider .slick-next {right: 50px; transform: translateX(10px); left: inherit;}
.speak_loud .slick-prev:before, .speak_loud .slick-next:before { height: 64px; width: 64px;}
.speak_loud .case-study-slider { padding-bottom: 70px;}

/*-------editorial------------*/
section.section.editorial {background: #DFECF7;}	
.editorial  .why-card { border-radius: 12px; padding: 2rem; background-color: #fff; border: 1px solid rgba(233, 235, 241, 1); background-size: 33% !important;
    background-position: bottom right !important;  background-repeat: no-repeat;}
.why-icon { border: 1px solid rgba(233, 235, 241, 1); width: 48px; height: 48px; text-align: center; border-radius: 50%; display: flex; align-items: center; justify-content: center;}	
.editorial .why-card p {margin-bottom: 0;}
.editorial  .icon_tyre {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/tyre.webp") !important; }
.editorial  .icon_wave {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/wave.webp") !important; }
	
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
/*--- brandget --*/
.brand_get .accordion-header button { background-color: #fff !important; font-weight: bold; box-shadow:none; font-size: 16px;}
.brand_get .accordion {margin-top: 10px;}	
.brand_get a.learn-more { font-size: 16px;}	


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

/*--- seeindustry--*/		

.why-card {position:relative;  background: #fff;  border-radius: 12px;  padding: 1.5rem; border: 1px solid #0000001A}	
.why-card h4 { font-size: clamp(18px, calc(1rem + 0.6vw), 24px) ; margin-top: 2rem;  font-weight: 600;}
img.img-fluid.arrow_icon { position: absolute; right: 20px;top: 20px;}
.see_industry .why-icon {border: none;}	

/*-------how it work------------*/
.how-it-works-banner {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/work_bg.webp") !important; background-size: cover !important;
    background-position: center center !important; padding: 35px 40px 45px; position: relative;  overflow: hidden; }
.how-it-works-banner::before { content: '';  position: absolute;  inset: 0;  background: radial-gradient(ellipse at 50% 120%, rgba(30, 100, 220, 0.25) 0%, transparent 70%);
      pointer-events: none; }
.section-label {color: #fff; font-size: clamp(18px, 3vw, 24px); font-weight: 500; letter-spacing: 0.04em;  margin-bottom: 20px;} 
.steps-wrapper {display: flex; align-items: center;  justify-content: center;  gap: 30px;  flex-wrap: nowrap; }
 /* Step item */
.step-item{display:flex;align-items:center;gap:22px;white-space:nowrap;}
.step-icon{width:36px;height:36px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.step-icon svg{width:16px;height:16px;stroke:rgba(255,255,255,0.85);fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round;}
.step-label{color:#fff;font-size:clamp(18px,3vw,24px);font-weight:500;}
.step-connector{display:flex;align-items:center;gap:5px;padding:0 14px;flex-shrink:0;}
.dot{width:11px;height:11px;border-radius:50%;flex-shrink:0;}
.dot-blue{background:#4da6ff;}
.dot-purple{background:#c97fff;}
.connector-line{flex:1;height:1.5px;width:80px;background:repeating-linear-gradient(to right,rgba(255,255,255,0.3) 0px,rgba(255,255,255,0.3) 5px,transparent 5px,transparent 10px);}
.agency .card.service-card { border: 1px solid rgba(255, 255, 255, 0.1); background: #fff;  border-radius:20px;}
.agency h5 { margin-top: 1.5rem; font-size: clamp(18px, calc(1rem + 0.6vw), 24px) !important;  font-weight: 600;}
 

/* brand sec */
.card-custom { border-radius: 12px; padding: 24px 42px; height: 100%; }
.fit-card { background: rgba(255, 255, 255, 1); color: rgba(0, 0, 0, 1); }
.not-fit-card { background: rgba(255, 255, 255, 0.05); color: rgba(255, 255, 255, 1); border: 1px solid rgba(255, 255, 255, 0.1); }
.item { padding: 12px 0 15px; border-bottom: 1px dashed rgba(0, 0, 0, 0.1); font-size: clamp(16px, calc(1rem + 0.6vw), 18px) !important; font-weight: 400; position: relative; padding-left: 35px; margin-bottom: 16px; padding-right: 17%; }
.item:before { background-repeat: no-repeat !important; height: 28px; width: 36px; display: inline-block; content: ""; position: absolute; left: 0; top: 50%; transform: translateY(-50%); }
.not-fit-card .item { border-bottom: 1px dashed rgba(255, 255, 255, 0.1); }
.item:last-child { border-bottom: none; }
.card-custom h5 { font-size: clamp(20px, calc(1rem + 0.6vw), 24px) !important; margin-bottom: 1rem; margin-top: 1rem; }
.fit-card .item:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/fiticon.svg"); }
.not-fit-card .item:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/notfit_icon.svg"); }
.card-custom h5 img { padding-right: 10px; }
/*--------trans model -- */
section.trans_model { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/transparent.webp") !important; background-size: cover !important; background-position: center center !important; }
.trans_model .why-icon { border: 1px solid rgba(233, 235, 241, 1); width: 36px; height: 36px; line-height: 30px; }
.trans_model .why-card { border-radius: 30px; padding: 1.5rem; border: solid 1px #eff8ff; background: #fff; }
.trans_model .why-card h4 { margin-top: 1.2rem; font-size:clamp(22px, 2.2vw, 30px);}	
.trans_model .why-card p { font-size: 18px; color: rgba(0, 0, 0, 0.8);}	
/*--------guarantee -- */
.guarantee .feature-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/frame-bg.webp") !important; background-size: 100% 100% !important; background-position: top center !important; padding: 2rem;}
.feature-title { font-size: clamp(18px, calc(1rem + 0.6vw), 20px) !important;  padding-top: 1rem;  padding-bottom: 0.6rem;}
.feature-text {font-weight: 300 !important; font-size: clamp(16px, calc(1rem + 0.6vw), 18px) !important; color: #dbdbdb;}
section.guarantee { padding-bottom: 0 !important; overflow-x:hidden;}
.guarantee .feature-title { font-weight: 600;}	
/*----- industry ------*/
.see_industry {background: #DFF0FF;}
.see_industry .why-card { border: solid 1px rgba(0, 0, 0, 0.1);}	

/*--- Blog ---*/
section.section.blog {padding-top: 2rem;}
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
.authority_gap	{background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/authority_gap.webp"); background-size: 100% 100%; background-position: top right;  background-repeat: no-repeat;}	
.ready span { background:#fff; box-shadow: 0px 4.91px 9.81px 0px rgba(20, 27, 52, 0.04);  border-radius: 24px;  padding: 9px 18px;
    font-size: 18px; font-weight: 500; margin-bottom: 5px;  display: inline-block;  margin-top: 6px;}

    /*- common css */
    img{ max-width: 100%;}
    a.btn-common {text-decoration: none;}

    /*- Responsive css */    

    @media (min-width:767px) and (max-width:850px){
         .banner_inner  h1 { font-size: calc(1.475rem + 1vw);}

    }
    @media (min-width:992px){
		.transparent_sticky { position: sticky; top: 112px;}
        .faq-sidebar-card {
            position: sticky; top: 93px;   }
    }
    @media (min-width:980px){
        .counter { padding-top: 8rem !important;}
    }
   @media (min-width: 1024px) {
	.campaign-scroll-track { height: calc(5 * 100vh); position: relative; }
			.campaign-scroll-track > .section.campaign {
				position: sticky;
				top: 61px;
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
        
         .arrow {top: 40%;}
        .campaign .circle-wrapper { width: 960px; height: 960px;}
        div#ring { --radius: 548px !important;}
        .step-indicator {height: calc(var(--radius, 250px) - 430px);}
        .center-content {  top: 36%;}
}

 @media (min-width:1024px) and (max-width:1399px){
    .arrow {top: 40%;}
        .campaign .circle-wrapper { width: 750px; height: 750px;}
        div#ring { --radius: 422px !important;}
        .center-content {  top: 36%;}
        .step-indicator { height: calc(var(--radius, 250px) - 350px);}

}
       @media (max-width:1400px){
        .stack img { height: auto;}
        .step-label { font-size: 16px;}
        .step-icon {width: 25px; height: 25px;}
        .step-item { gap: 8px;}
        .steps-wrapper { gap: 2px;}
        .step-card h6 { font-size: 17px !important;}
        .step-card p { font-size: 15px;}        

}

       @media (max-width:1200px){
        .step-card p { font-size: 13px;    }

}
       @media (max-width:1024px){
		   .hide-d {display:flex;}
		   .hide-m {display:none;}
        .circle-hidden.hide-screen {display: none;}
        .campaign_slide.mobile-screen {display:block;}
		div#move-btn { margin-top: 40px; margin-bottom: 20px;}
		    .move-btn .btn-common-primary { position: static;  transform: inherit;  opacity:1; }
		   
		    .campaign-scroll-track.hide-screen {display:none;}
		 body .campaign.campaign--mobile { padding-bottom: calc(1rem + 1vw);} 


       }
    @media (max-width:992px){
        .step-card {height: inherit !important; min-height: 340px !important;}
		.blog { padding-bottom: 7rem;}
		 .guarantee .feature-card { background-image: none !important; border: 1px solid #018cff; border-radius: 15px; background:var(--dark-bg) !important; }
		 section.guarantee {padding-bottom: 3.6rem !important;    }

}
 
    @media (max-width:980px){
        .why-card { margin-bottom: 0rem;}
        section  {overflow-x:hidden;}
.case-study-slider .justify-content-between {gap: 30px; justify-content: flex-start !important;  }
.slick-slide img {display:inline-block !important;}
.container { max-width: 100%;}
.section--footer .social-icons { margin-top: 0rem !important;}
.copyright.mob {color: #6D6D6D; text-align: center; padding-bottom: 20px;}
div#move-btn a {display: block !important; position: static !important; transition: inherit !important;}
.steps-wrapper { display: block; text-align: center;}
.step-item {display: block; text-align: center; padding: 10px 0;} 
.step-icon { display: inline-block; }
.steps-wrapper .step-item:last-child {padding-bottom: 0;}
.step-icon img {height: 15px; position: relative;  top: -2px;}
div#move-btn a {display: block !important; position: static !important; transition: inherit !important;}
		
    }

      @media (max-width:767px){
		  .c_content h2 { font-size: 24px;}
		  .game-inner .d-flex.justify-content-between.my-3 { gap: 30px;}
		  .why-card h4 { font-size: 16px !important;}
			div#move-btn { text-align: center; display: block; margin:0px;}
			div#move-btn a { margin-top: 15px !important;  display: inline-block !important;}
		.why-card { margin-bottom: 0rem;}   
        .brand  a.btn-common { font-size: 14px;}
        .brand .box { padding: 1.3rem;}
        .logo-pill {padding: 13px 25px 13px; width: 176px;}
        .stat-label { font-size: 13px;}
        .container {max-width: 100%;}
        .stat-item { border-bottom: 1px solid #2c2c2c; padding-bottom: 15px;  }
        .stat-item:nth-child(2), .stat-item:last-child { border-right: none; }
       .stat-item:nth-child(3), .stat-item:last-child {  border-bottom: none; }
       .icon img { height: 53px;}
       .feature-box { text-align: center;}  
       .banner-btns {display: block !important;} 
       .banner-btns a { width: 100%; text-align: center; margin: 10px 0;}
       .btn-common-primary {padding: 10px 14px; font-size: 15px;}
       .item { padding-right: 0;}
       .section__head h2 {font-size: 28px; }
       a.learn-more, .agency .card.service-card { font-size: 14px;}
       .card-custom { padding: 1.5rem 1rem; }
       .card-custom .item { font-size: 16px !important;}
       .why-card p { margin-bottom: 0;}
       .why-card h4 {margin-bottom: 0;}
       .feature-text {font-size: 16px !important;}
     
		  div#move-btn a {  text-align: center;}
		  .car-img { margin-top: 10px;}
		  .game-inner small {font-size: 14px;line-height: 1.3; min-height: 30px;  display: inline-block;}
		    div#move-btn a { text-align: center; margin:0px;}
		  
		  .stack img {height: 64px; }
		  .feature-box span {font-size: 16px !important;}
		  .box-slide { margin-top: 20px;}
		 
		  .btn-common {font-size: 14px;}
		  h2 {font-size: 23px;}
		  .slick-next { left: 50% !important;}
		  .slick-prev { left: 50% !important;}
		  
		  .campaign_slide { padding-bottom: 60px;}
		  .campaign_slide .slick-prev, .campaign_slide .slick-next { bottom: 72px;}
		  .c_content h2 {  margin-top: 25px;}
		  .speak_loud .case-study-slider .slick-prev { transform: translateX(-50px);}
		  .step-card {min-height:inherit !important;}
		  .step-card p {font-size:1rem;}
		  .step-number {width: 30px; height: 30px;  font-size: 15px;}
		  section.how-it-works {padding-bottom:3rem !important;}
		  .ready span { font-size: 13px;}
		  img.star_icon { max-width: 100%; height: 9px; position: relative;  top: -1px;}
		  div#move-btn { text-align: center; display: block;}
		  div#move-btn a { margin-top: 15px !important;  display: inline-block !important;}
		 
		  .testimonial-slider { padding-bottom: 30px;}
		  .trans_model .why-card p {  font-size: 16px;  }
		  
		  .brand_get .service-box { margin-top: 15px;}
		  .brand_get a.learn-more { font-size: 16px;}
		  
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
		  .game-inner small {font-size: 14px;line-height: 1.3; min-height: 30px;  display: inline-block;}
		  .hero-section .stat-item {  border-right: none;   margin-right: 2% !important;   margin-left: 2% !important;   width: 46%;    }
		  .hero-section  .stat-item:nth-child(3), .hero-section  .stat-item:last-child { border-bottom: 1px solid #2c2c2c;    }
		  


        }
	
	@media (max-width:576px){
		.mob-accordion .why-icon { margin-bottom: 20px; margin-top: 10px; padding:8px;}
		.mob-accordion .accordion-button:not(.collapsed) {background: var(--blue); color:#fff;}
		.mob-accordion .accordion-button:not(.collapsed)::after { filter: brightness(0) invert(1);}
		.guarantee .feature-card {border-radius: 10px !important; background-image: none !important; background-color: #000; background: var(--dark-bg); border:1px solid #018cff; padding:1.5rem;}
		section.guarantee { padding-bottom: 3.5rem !important;}


	}

</style>

<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->
<section class="section hero-section dark-bg text-white" >
    <div class="container container--narrow">
        <div class="row align-items-center">
            <div class="col-12 col-lg-9 mx-auto pb-4">
                <div class="banner_inner  pt-0 text-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                    <h1 class="hero-title mb-lg-3">
                        Editorial Link Acquisition for Brands in Regulated Markets
                    </h1>
                    <p class="hero-subtitle mt-4 mb-4 mb-lg-5">We help brands generating $500k+ ARR secure high-authority editorial backlinks through fully transparent, pay-after-placement campaigns. No PBNs. No hidden markups. No upfront risk.</p>
                        <div class="mt-lg-4 d-inline-block">

                            <div class="banner-btns d-flex justify-content-center gap-4 ">

                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary ">
                                    <span> Request Free Authority Audit</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
                                <a href="#how_work" class="btn-common btn--lg btn-common-primary btn-nobg hide-m">
                                    <span>See How It Works</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
								 <a href="#how_work1" class="btn-common btn--lg btn-common-primary btn-nobg hide-d">
                                    <span>See How It Works</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
                            </div>
                    </div>
                </div>               
            </div>
            <div class="col-12 col-lg-8 mx-auto wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="mt-2 mt-lg-5 row g-0 wow animate__animated animate__fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
                        <div class="col-6 col-md-3 stat-item pt-4">
                            <div class="stat-num">10K<span class="plus">+</span></div>
                            <div class="stat-label">Links Secured</div>
                        </div>
                        <div class="col-6 col-md-3 stat-item pt-4">
                            <div class="stat-num">500<span class="plus">+</span></div>
                            <div class="stat-label">Campaigns Delivered</div>
                        </div>
                        <div class="col-6 col-md-3 stat-item pt-4">
                            <div class="stat-num">3.2<span class="plus">x</span></div>
                            <div class="stat-label">Avg Traffic Growth</div>
                        </div>
                        <div class="col-6 col-md-3 stat-item pt-4">
                            <div class="stat-num">92<span class="plus">%</span></div>
                            <div class="stat-label">Client Retention</div>
                        </div>
                </div>
            </div>

        </div>
    </div>

</section>

<!-- ═══════════════════════════════════════════════════════
     Trusted
════════════════════════════════════════════════════════ -->

<section class=" text-center trusted section ">
     <div class="container container--narrow">
             <div class="row g-0 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">

                <div class="col-12">
                    <div class="hero-badge mb-lg-4 mb-3 section__head">
                        <h2>Brands We’ve Helped Scale</h2>
                        <p class="mb-4"> Supporting authority growth across regulated and high-competition markets.</p>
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
     See editorial
════════════════════════════════════════════════════════ -->

<section class="section editorial">
    <div class="container container--narrow">
            <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-12">
                    <!-- Heading -->
                    <div class="mb-4 mb-lg-5 section__head">
                        <h2 class="fw-bold mb-lg-3">Why Editorial Link Acquisition Still Matters</h2>
                        <p >In competitive and regulated markets, authority is not optional—it directly impacts rankings, visibility, and revenue.</p>
                    </div>
                </div>
             </div>
				<div class="d-none d-sm-block">
					 <div class="row g-4 ">
						<div class="d-flex col-sm-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
							<div class="h-100 why-card icon_tyre">
								<div class="why-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/search.svg" alt="icon">
								</div>
								<h4>Search Rankings Still Depend on Authority</h4>
								 <p>In high-competition SERPs, backlinks remain a primary ranking signal influencing domain trust and keyword positioning.</p>
							</div>
						</div>

						 <div class="d-flex col-sm-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.3s">
							<div class="h-100 why-card icon_wave">
								<div class="why-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/content.svg" alt="icon">
								</div>
								<h4>Content Alone Does Not Compete</h4>
								 <p>Even strong content struggles to rank without authority signals from relevant, high-DR publications.</p>
							</div>
						</div>

						 <div class="d-flex col-sm-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
							<div class="h-100 why-card icon_wave">
								<div class="why-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/regulated.svg" alt="icon">
								</div>
								<h4>Regulated Markets Require Trusted Signals</h4>
								 <p>Industries like iGaming, finance, and crypto demand editorial validation from credible sources to build search visibility.</p>
							</div>
						</div>

						 <div class="d-flex col-sm-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.5s">
							<div class="h-100 why-card icon_tyre">
								<div class="why-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/controlled.svg" alt="icon">
								</div>
								<h4>Controlled Link Acquisition Drives Stability</h4>
								 <p>Structured campaigns reduce ranking volatility and protect long-term organic performance.</p>
							</div>
						</div>
					 </div>
			</div>
			<div class="d-block d-sm-none">
				<div class="row">
					<div class="col-12">
						<div class="accordion mob-accordion" id="accordionExample">
						  <div class="accordion-item">
							<h2 class="accordion-header">
							  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
								Search Rankings Still Depend on Authority
							  </button>
							</h2>
							<div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
							  <div class="accordion-body">
									<div class="why-icon">
										<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/search.svg" alt="icon">
									</div>
									 <p>In high-competition SERPs, backlinks remain a primary ranking signal influencing domain trust and keyword positioning.</p>
							  </div>
							</div>
						  </div>
						  <div class="accordion-item">
							<h2 class="accordion-header">
							  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
								Content Alone Does Not Compete
							  </button>
							</h2>
							<div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
							  <div class="accordion-body">
									<div class="why-icon">
										<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/content.svg" alt="icon">
									</div>
									 <p>Even strong content struggles to rank without authority signals from relevant, high-DR publications.</p>
							  </div>
							</div>
						  </div>
						  <div class="accordion-item">
							<h2 class="accordion-header">
							  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
								Regulated Markets Require Trusted Signals
							  </button>
							</h2>
							<div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
							  <div class="accordion-body">
									<div class="why-icon">
										<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/regulated.svg" alt="icon">
									</div>
									 <p>Industries like iGaming, finance, and crypto demand editorial validation from credible sources to build search visibility.</p>
							  </div>
							</div>
						  </div>
						<div class="accordion-item">
							<h2 class="accordion-header">
							  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
								Controlled Link Acquisition Drives Stability
							  </button>
							</h2>
							<div id="collapsefour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
							  <div class="accordion-body">
								  <div class="why-icon">
									  <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/controlled.svg" alt="icon">
								  </div>
								  <p>Structured campaigns reduce ranking volatility and protect long-term organic performance.</p>
							  </div>
							</div>
						  </div>	

						</div>

					</div>
				</div>
		</div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Brand Get
════════════════════════════════════════════════════════ -->
<section class="section brand_get blue-background text-white">
    <div class="container container--narrow">
                     <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-8 col-12">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-5 text-white section__head">                           
                            <h2 class="fw-bold mb-3">
								What Brands Get From Our Link <br><span class="">Acquisition Agency</span>
                            </h2>
                            <p class="strategic">Strategic editorial link acquisition services designed to build authority, improve rankings, and support scalable SEO growth in regulated markets.</p>                        
                            </div>
                        </div>
                    </div>
				<div class="d-none d-sm-block">
                     <div class="agency row g-4 align-items-stretch wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.8s">
                        <!-- Card 1 -->
                        <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency1.webp" alt="Service" class="service-img"></div>
                                <h5>Authority Link Building</h5>
                                <p class="text-muted flex-grow-1">Editorial placements on high-authority publications with real traffic, aligned to your domain profile, niche, and target markets.</p>
                               <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.3s">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency2.webp" alt="Service" class="service-img"></div>
                                <h5>Digital PR & Media Outreach</h5>
                                <p class="text-muted flex-grow-1">Direct outreach to relevant industry publications to secure coverage that strengthens both authority and brand visibility.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency3.webp" alt="Service" class="service-img"></div>
                                <h5>Niche Edits & Link Insertions</h5>
                                <p class="text-muted flex-grow-1">Backlinks placed within existing, already-ranking content to accelerate authority transfer and improve contextual relevance.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-niche-edits/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.5s">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency4.webp" alt="Service" class="service-img"></div>
                                <h5>Thought Leadership & Editorial Contributions</h5>
                                <p class="text-muted flex-grow-1">Executive bylines and expert-led content placements that enhance topical authority and strengthen search trust signals.</p>
                               <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.6s">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency5.webp" alt="Service" class="service-img"></div>
                                <h5>Geo-Targeted Authority Campaigns</h5>
                                <p class="text-muted flex-grow-1">Region-specific editorial placements across key markets including US, UK, EU, and APAC to support international SEO growth.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 6 -->
                        <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.7s">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency6.webp" alt="Service" class="service-img"></div>
                                <h5>SEO Authority Audits</h5>
                                <p class="text-muted flex-grow-1"><strong>Structured analysis of your backlink profile, competitive authority landscape, and ranking gaps to define a clear acquisition strategy.</strong></p>
                               <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                    </div>
				</div>
		
			<!-- mobile version -->
		<!-- mobile version -->
		<div class="d-block d-sm-none mt-3">
					<div class="row g-4 align-items-stretch wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
										<!-- Card 1 -->

										<div class="accordion" id="accordionExample3">
												<div class="accordion-item">
													<h2 class="accordion-header" id="headingOne">
													<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
														Authority Link Building
													</button>
													</h2>
													<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample3">
													<div class="accordion-body">
														
														<p class="text-muted flex-grow-1">Editorial placements on high-authority publications with real traffic, aligned to your domain profile, niche, and target markets.</p>
														<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency1.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div>



										<!-- Card 2 -->

												<div class="accordion-item">
													<h2 class="accordion-header" id="headingTwo">
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
														Digital PR & Media Outreach
													</button>
							
													</h2>
													<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample3">
													<div class="accordion-body">
														
														<p class="text-muted flex-grow-1">Direct outreach to relevant industry publications to secure coverage that strengthens both authority and brand visibility.</p>
												<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency2.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div>                        


										<!-- Card 3 -->

												<div class="accordion-item">
													<h2 class="accordion-header" id="headingThree">
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
														Niche Edits & Link Insertions
													</button>
													</h2>
													<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample3">
													<div class="accordion-body">
													   
														<p class="text-muted flex-grow-1">Backlinks placed within existing, already-ranking content to accelerate authority transfer and improve contextual relevance.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-niche-edits/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
														 <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency3.webp" alt="Service" class="service-img"></div>

													</div>
													</div>
												</div>                        


										<!-- Card 4 -->
																					

												<div class="accordion-item">
													<h2 class="accordion-header" id="headingFour">
														
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
														Thought Leadership & Editorial Contributions
													</button>
													</h2>
													<div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample3">
													<div class="accordion-body">
													   
													  <p class="text-muted flex-grow-1">Executive bylines and expert-led content placements that enhance topical authority and strengthen search trust signals.</p>
                               <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency4.webp" alt="Service" class="service-img"></div>
													</div>
													</div>
												</div>                        

										<!-- Card 5 -->

												<div class="accordion-item">
													<h2 class="accordion-header" id="headingFive">


													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
														Geo-Targeted Authority Campaigns
													</button>
													</h2>
													<div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample3">
													<div class="accordion-body">
													   
													   <p class="text-muted flex-grow-1">AI-powered SEO systems that enhance content strategy, keyword targeting, and authority building for scalable organic growth.</p>
												<p class="text-muted flex-grow-1">Region-specific editorial placements across key markets including US, UK, EU, and APAC to support international SEO growth.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
													<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency5.webp" alt="Service" class="service-img"></div>

													</div>
													</div>
												</div>                        


										<!-- Card 6 -->
												<div class="accordion-item">
													<h2 class="accordion-header" id="headingSix">
																																											

													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
														SEO Authority Audits
													</button>
													</h2>
													<div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionExample3">
													<div class="accordion-body">
													  <p class="text-muted flex-grow-1"><strong>Structured analysis of your backlink profile, competitive authority landscape, and ranking gaps to define a clear acquisition strategy.</strong></p>
                                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
                                                        <div class="button-icon-container arrow-white">
                                                            <svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                            <svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                        </div></a>
                                                        <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency6.webp" alt="Service" class="service-img"></div>

													</div>
													</div>
												</div>                        
										</div>                     

					</div>
				</div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Our Campaign
════════════════════════════════════════════════════════ -->
<div class="campaign-scroll-track hide-screen" id="how_work">
    <section class="section campaign">
		<div class="container container--narrow">

			<!-- Heading -->
			<div class="row justify-content-center mb-3 mb-lg-4 wow animate__ animate__fadeIn animated" data-wow-duration="1s" data-wow-delay="0.2s">
				<div class="col-12 col-lg-9 mx-auto">
					<div class="text-center section__head mb-2">                   
						<h2>How It Works</h2>
						<p>Every Editorial Link Acquisition campaign follows a structured, stage-gated process. No publisher is contacted without approval. No invoice is raised before verified delivery.
	</p>
					</div>
				</div>
			</div>

			<!-- Desktop Circle -->
			<div class="circle-hidden hide-screen">
				<div class="circle-wrapper">

					<!-- Rotating Circle -->
					<div class="ring" id="ring" style="--rotation: 0deg; --radius: 250px;">

						<div class="step active" data-i="0" style="--angle: 0deg;">
							<div class="step-inner">
								<div class="step-indicator"></div>
								<div class="num">1</div>
								<div class="label">Authority Audit</div>
							</div>
						</div>

						<div class="step" data-i="1" style="--angle: 72deg;">
							<div class="step-inner">
								<div class="step-indicator"></div>
								<div class="num">2</div>
								<div class="label">Strategic Roadmap</div>
							</div>
						</div>

						<div class="step" data-i="2" style="--angle: 144deg;">
							<div class="step-inner">
								<div class="step-indicator"></div>
								<div class="num">3</div>
								<div class="label">Outreach & Placements</div>
							</div>
						</div>

						<div class="step" data-i="3" style="--angle: 216deg;">
							<div class="step-inner">
								<div class="step-indicator"></div>
								<div class="num">4</div>
								<div class="label">Authority Scaling</div>
							</div>
						</div>

						<div class="step" data-i="4" style="--angle: 288deg;">
							<div class="step-inner">
								<div class="step-indicator"></div>
								<div class="num">5</div>
								<div class="label">Reporting & Optimisation</div>
							</div>
						</div>

					</div>

					<!-- Center Content -->
					<div class="center-content">
						<h3 id="title">Authority Audit</h3>
						<p id="desc">Placements come from direct outreach to real publications.</p>

						<div class="audit-card">
							<img id="mainImg" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step1.webp" alt="Step Image">
						</div>
					</div>

					<!-- Arrows -->
					<button class="arrow arrow-left" id="prevBtn" aria-label="Previous">&#8592;</button>
					<button class="arrow arrow-right" id="nextBtn" aria-label="Next">&#8594;</button>

				</div>
			</div> <!-- ✅ FIXED: properly closed circle-hidden -->



		</div>
	</section>
</div>

<section class="section campaign campaign--mobile" id="how_work1"> 
		<div class="container container--narrow">

			<!-- Heading -->
			<div class="row justify-content-center mb-3 mb-lg-4 wow animate__ animate__fadeIn animated" data-wow-duration="1s" data-wow-delay="0.2s">
				<div class="col-12 col-lg-9 mx-auto">
					<div class="text-center section__head mb-2">                   
						<h2>How It Works</h2>
						<p>Every Editorial Link Acquisition campaign follows a structured, stage-gated process. No publisher is contacted without approval. No invoice is raised before verified delivery.
	</p>
					</div>
				</div>
			</div>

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

        </div><!-- ✅ FIXED: properly closed circle-hidden -->



		</div>
	</section>
<!-- ═══════════════════════════════════════════════════════
    Brands
════════════════════════════════════════════════════════ -->

<section class="brands section dark-bg text-white">
    <div class="container container--narrow">
            <div class="row mb-2 mb-lg-5">
                <div class="col-12 col-lg-8 mx-auto  text-center section__head mb-1">
					<h2>Why Do Brands <span class="text-primary">Choose viaENS?</span></h2>
                    <p class="">
                    Our editorial link acquisition agency focuses exclusively on high-authority backlinks for brands in regulated, high-competition markets—built for sustainable SEO growth.</p>
                </div>
            </div>
             <div class="row g-4">

                <!-- LEFT: FIT -->
                <div class="col-md-6">
                <div class="card-custom fit-card">
                    <h5><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/fit.svg" alt="icon">We Are A Fit For</h5>

                    <div class="item">Brands focused on long-term organic growth and SEO authority building               </div>

                    <div class="item">Companies that want structured, strategic link acquisition based on DR growth, topical gaps, and competitor analysis
                    </div>

                    <div class="item">Teams investing in high-authority editorial backlinks from real, traffic-driven publications
                    </div>

                    <div class="item">Enterprises scaling SEO across multiple markets with controlled, performance-based outreach
                    </div>

                    <div class="item">Brands in regulated or high-competition industries (iGaming, finance, crypto, VPN, SaaS) requiring compliance-driven link building
                    </div>

                </div>
                </div>

                <!-- RIGHT: NOT FIT -->
                <div class="col-md-6">
                <div class="card-custom not-fit-card">
                    <h5><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/notfit.svg" alt="icon">We Are Not A Fit For</h5>

                    <div class="item">Brands looking for cheap, bulk, or low-quality backlink packages
                    </div>

                    <div class="item">Businesses expecting instant rankings without a long-term SEO strategy
                    </div>

                    <div class="item">Clients targeting PBNs, reseller networks, or artificial link schemes
                    </div>

                    <div class="item">Projects unwilling to invest in structured outreach and editorial placements
                    </div>

                    <div class="item">Low-regulation or shortcut-driven campaigns that do not require editorial rigor or compliance focus                    </div>

                </div>
                </div>

            </div>
    </div>
</section>





<!-- ═══════════════════════════════════════════════════════
     Transparent Model
════════════════════════════════════════════════════════ -->

<section class="section trans_model">
    <div class="container container--narrow">
            <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-12 col-lg-6 section__head mb-1">
                    <!-- Heading -->
                    <div class="mb-4 mb-lg-5 transparent_sticky">
                        <h2 class="fw-bold mb-lg-3">Our Transparent Model</h2>
                        <p >Our link acquisition model is built on complete transparency, structured execution, and performance accountability. Every stage is defined before work begins, and nothing moves forward without your visibility and approval.</p>
						<div class="model_img mt-3 mt-lg-5">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/transparent_modal.webp" alt="Transparent Model">
						</div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="g-4 d-none d-sm-block">
                        <div class="mb-4  d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                            <div class="why-card icon_tyre h-100">
                                <div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/full.svg" alt="icon">
                                </div>
                                <h4>Full Publisher Transparency</h4>
                                <p>You receive the complete publisher shortlist before outreach begins. Every domain is shared for approval, including DR, traffic benchmarks, niche relevance, and geo alignment. No publisher is contacted without written confirmation.
        </p>
                            </div>
                        </div>

                        <div class="mb-4 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.3s">
                            <div class="why-card icon_wave h-100">
                                <div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/direct.svg" alt="icon">
                                </div>
                                <h4>Direct Publisher Pricing</h4>
                                <p>You receive original publisher invoices exactly as they are issued, without modification. There is no markup on placement costs. You pay publishers directly at the negotiated rate.</p>
                            </div>
                        </div>

                        <div class="mb-4 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
                            <div class="why-card icon_wave h-100">
                                <div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/approval.svg" alt="icon">
                                </div>
                                <h4>Approval-First Execution</h4>
                                <p>Outreach, content, and placements are executed only after your approval at each stage. This ensures full control over link quality, positioning, and alignment with your SEO strategy.</p>
                            </div>
                        </div>

                        <div class="mb-4 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.5s">
                            <div class="why-card icon_tyre h-100">
                                <div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/real.svg" alt="icon">
                                </div>
                                <h4>Real-Time Visibility</h4>
                                <p>Campaign progress is tracked through a live dashboard, with updates on outreach status, live placements, QA checks, and reporting metrics as links go live.</p>
                            </div>
                        </div>

                        <div class="d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.6s">
                            <div class="why-card icon_tyre h-100">
                                <div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/struc.svg" alt="icon">
                                </div>
                                <h4>Structured, Measurable Delivery</h4>
                                <p>Every campaign is mapped against your domain rating trajectory, competitive gap, and target keywords, ensuring link acquisition contributes directly to measurable SEO growth.</p>
                            </div>
                        </div>

                    </div>

                </div>
				
				
				<div class="d-block d-sm-none">
					<div class="row">
						<div class="col-12">
							<div class="accordion mob-accordion" id="accordionExample2">
							  <div class="accordion-item">
								<h2 class="accordion-header">
								  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
									Full Publisher Transparency
								  </button>
								</h2>
								<div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample2">
								  <div class="accordion-body">
												<div class="why-icon">
													<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/full.svg" alt="icon">
												</div>
												<p>You receive the complete publisher shortlist before outreach begins. Every domain is shared for approval, including DR, traffic benchmarks, niche relevance, and geo alignment. No publisher is contacted without written confirmation.
						</p>
								  </div>
								</div>
							  </div>
							  <div class="accordion-item">
								<h2 class="accordion-header">
								  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
									Direct Publisher Pricing
								  </button>
								</h2>
								<div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
								  <div class="accordion-body">
										 <div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/direct.svg" alt="icon">
											</div>
											<p>You receive original publisher invoices exactly as they are issued, without modification. There is no markup on placement costs. You pay publishers directly at the negotiated rate.</p>
								  </div>
								</div>
							  </div>
							  <div class="accordion-item">
								<h2 class="accordion-header">
								  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
									Approval-First Execution
								  </button>
								</h2>
								<div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
								  <div class="accordion-body">
										<div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/approval.svg" alt="icon">
											</div>
											<p>Outreach, content, and placements are executed only after your approval at each stage. This ensures full control over link quality, positioning, and alignment with your SEO strategy.</p>
								  </div>
								</div>
							  </div>
							<div class="accordion-item">
								<h2 class="accordion-header">
								  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
									Real-Time Visibility
								  </button>
								</h2>
								<div id="collapsefour" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
								  <div class="accordion-body">
									  <div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/real.svg" alt="icon">
									</div>
									<p>Campaign progress is tracked through a live dashboard, with updates on outreach status, live placements, QA checks, and reporting metrics as links go live.</p>
								  </div>
								</div>
							  </div>
							 <div class="accordion-item">
								<h2 class="accordion-header">
								  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
									Structured, Measurable Delivery
								  </button>
								</h2>
								<div id="collapsefive" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
								  <div class="accordion-body">
									  <div class="why-icon">
                                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/struc.svg" alt="icon">
                                </div>
                                <p>Every campaign is mapped against your domain rating trajectory, competitive gap, and target keywords, ensuring link acquisition contributes directly to measurable SEO growth.</p>
								  </div>
								</div>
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


<section class="section see_industry">
    <div class="container container--narrow">
                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-8 col-12">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-3  section__head">
                            <h2 class="fw-bold mb-lg-3">
                                See Industries <span class="text-primary">We Serve </span> </h2>  
                                <p>viaENS delivers editorial link building services across high-competition and regulated industries where authority, compliance, and trust are critical for SEO success.</p>                      
                            </div>
                        </div>
                    </div>

                    
                   <div class="row g-4  mt-lg-2">
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon1.svg" alt="icon"></div>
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
                             <h4 class="flex-grow-1">Finance and Trading</h4>
                          <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">							
								</div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon7.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Crypto and Blockchain</h4>
                         <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">							
								</div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.5s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon6.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">VPN and Cybersecurity</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.6s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon5.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">CBD and Health</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/blue-arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.7s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon4.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">SaaS and Technology</h4>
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
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.9s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon2.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Healthcare and Lifestyle</h4>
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
     Our Client
════════════════════════════════════════════════════════ -->


<section class="guarantee section blue-background text-white">
    <div class="container container--narrow">
            <div class="row mb-2 mb-lg-5">
                <div class="col-12 col-lg-6 mx-auto  text-center section__head mb-1">
					<h2>Do Not Pay a Penny – Our Guarantee</h2>
                    <p >
                    These are the structural rules that govern every campaign our Link Acquisition Agency runs, for every brand, without exception.</p>
                </div>
            </div>
              <div class="row g-4">

                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3  col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pay.svg" alt="icon"></div>
                    <div class="feature-title">Pay After Placement</div>
                    <div class="feature-text">
                    Our service fee is raised only after your placement is confirmed live, indexed, and has cleared our full QA checklist—live URL, DR accuracy, anchor match, and traffic benchmarks. You do not pay for a link that does not exist or has not passed verification.

                    </div>
                </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/six.svg" alt="icon"></div>
                    <div class="feature-title">Six-Month Placement Protection</div>
                    <div class="feature-text">
                    Any placement removed within six months of going live is replaced at our cost or credited in full. This applies to every confirmed placement across every campaign.
                    </div>
                </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.6s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/zero.svg" alt="icon"></div>
                    <div class="feature-title">Zero Publisher Invoice Markup</div>
                    <div class="feature-text">
                    You receive the original publisher invoice unmodified, exactly as we receive it. You pay the publisher directly at the negotiated rate. Our service fee is invoiced separately only after delivery is confirmed.

                    </div>
                </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/verfied.svg" alt="icon"></div>
                    <div class="feature-title">Verified Quality Before Billing</div>
                    <div class="feature-text">
                    Every placement is validated for indexation, authority metrics, anchor accuracy, and traffic benchmarks before it is reported or invoiced. No billing is initiated without complete verification.
                    </div>
                </div>
                </div>

            </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     RESULT OUR HANDS
════════════════════════════════════════════════════════ -->
<section class="section result speak_loud result_common">
    <div class="container container--narrow">

        <div class="row wow animate__animated animate__fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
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
			   <a href="#contact" class="btn-common btn--lg btn-common-primary mb-lg-2">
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
           How does your editorial link acquisition agency ensure high-quality backlinks?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Every publisher is manually vetted based on domain rating (DR), organic traffic, niche relevance, and editorial standards. We secure only high-authority backlinks from real publications and do not use PBNs or reseller marketplaces.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Do I approve publishers before outreach begins?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. You receive the complete publisher shortlist with DR, traffic, and relevance metrics. No outreach is initiated without your approval.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            When do I get billed for link acquisition services?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Our service fee is invoiced only after placements are live, indexed, and fully verified against our QA checklist, including URL status, DR accuracy, anchor placement, and traffic benchmarks.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Do you provide link building services for regulated industries?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. We specialize in editorial link acquisition for regulated and high-competition industries including iGaming, finance, trading, VPN, and CBD.
</div>
        </div>       

		 <div class="faq-sidebar-card mt-4 d-block d-md-none">
          
          <h5 >Have More<br>
Questions ?</h5>
          <p class="mb-lg-4" >If you have any questions just book 15-minutes call with us.</p>
           <a href="#contact" class="btn-common btn--lg btn-common-primary mb-lg-2">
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

<section class="section build authority_gap">
	<div class="container container--narrow">
		<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                  <div class="col-12">
                    <div class="text-center build_box">
                        <div class="row">
                                <div class=" col-xl-8 mx-auto ">
									<div class="section__head">
                                            <p class="text-primary mb-2 ready"><span><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon"> Ready To Close The Authority Gap</span></p>
                                            <h2>Ready To Close The Authority Gap</h2>
                                            <p class="mt-4"> Tell us about your brand. We’ll provide a preliminary publisher shortlist, a structured campaign outline, and clear next steps within 24 business hours. No obligation. NDA available on request.</p>
							</div>
                                            <a href="#contact" class="btn-common btn--lg btn-common-primary mb-lg-2 mx-auto mt-lg-1">
                                                                <span>Request Free Authority Audit</span>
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
            title: "Authority Audit",
            desc: "Placements come from direct outreach to real publications.",
            image: `${wpThemeUrl}/viaens/step1.webp`
        },
        {
            title: "Strategic Roadmap",
            desc: "We plan link velocity and publisher selection. Outreach starts after your approval.",
            image: `${wpThemeUrl}/viaens/step2.webp`
        },
        {
            title: "Outreach & Placements",
            desc: "Our team manages every publisher's communication directly.",
            image: `${wpThemeUrl}/viaens/step3.webp`
        },
        {
            title: "Authority Scaling",
            desc: "Every placement is QA-verified before it enters your campaign report.",
            image: `${wpThemeUrl}/viaens/step4.webp`
        },
        {
            title: "Reporting & Optimisation",
            desc: "A live campaign dashboard tracks every high-authority backlink in real time.",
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
