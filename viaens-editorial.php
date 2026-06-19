<?php
/**
 * Template Name: Viaens Editorial Page 
 *
 */
?>

<?php get_header('viaens'); ?>
<style>
	
/*-- banner -sect ---*/
	.hero-section { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/editorial_hero.webp") !important; background-size: cover !important; background-position: top center !important; }
	.hero-section .hero-subtitle {font-weight:600;}
	.hero-section .title-bg {padding: 10px 24px; border-radius: 10px;background-color: rgba(0, 133, 255, 0.8);}
	section.section.hero-section { padding-bottom: calc(5rem + 2vw);}
	.hero-section h5 { margin-top: 8rem;}
	.hero-section h4.hero-subtitle { padding: 1rem 0;}
	
	/* ── counter ── */
.stat-num {  color: var(--blue) ;  line-height: 1;  font-weight: 900; font-size: clamp(30px, 5vw, 60px); font-family: 'Satoshi-Black';} 
 .stat-label {font-size: 16px; color: var(--dark-text) !important;  margin-top: 7px; font-weight:600;}
.stat-item { text-align: center; border-right: 1px solid #d7e4ff;}
.stat-item:last-child {  border-right: none;}
.counter .row {border-bottom: 1px solid #d7e4ff; padding-bottom: 20px;}
.stat-num span.plus {font-size: clamp(18px, calc(1rem + 0.6vw), 30px); vertical-align: top; margin-left: 0.4rem; color: var(--dark-text);}
	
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
/*-----What Makes  --*/
.what_make { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/different.webp") !important;  background-size: cover !important;
    background-position: center center !important;}	
p.across { font-size: clamp(18px, 2.2vw, 30px);  margin-top: 1.5rem;     padding-bottom: calc(1rem + 0.6vw);   border-bottom: solid 1px rgba(255, 255, 255, 0.1);}
.diff_card { border-radius: 12px; box-shadow: 8px 7px 0 0 rgba(0, 0, 0, 0.08); border: solid 1px #dce7f1;  background-color: #fff; padding: calc(1.5rem + 0.3vw); color: #3C3C3C; height: 100%; transition: all 0.3s ease;}
.diff_card:hover {box-shadow: 8px 7px 0 0 #0085ff;}
.diff_card h4 { font-size: clamp(18px, 2.2vw, 24px);     margin-top: 15px;}
.Delivered-wrapper { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/Delivered_CTA_bg.webp");  background-repeat: no-repeat;
    background-position: center; background-size: cover;  display: flex;  align-items: center; padding: calc(2rem + 2vw) calc(1.4rem + 1vw);  color: #fff;  border-radius: 20px;  margin-top: calc(1rem + 3vw);  column-gap: 1rem;  justify-content: space-between;}	
/*-----Who This section  --*/
.who_card { padding: 20px; border-radius: 20px; border: solid 0.7px rgba(255, 255, 255, 0.1); background-color: rgba(255, 255, 255, 0.05);  height: 100%;}
.who_card p {font-size: 18px; color: rgba(255, 255, 255, 0.8);}	
.who_card h4 { margin-top: 1rem;}	
	
/*-----campaign circle section  --*/
.campaign .mobile-screen {display:none;}	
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
.mobile-screen {display:none;}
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

/*-----gurantee  --*/
.gurantee {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/penny.webp") !important;  background-size: cover !important; background-position: center center !important;
}
/*-----donotsell  --*/

.donot_sell {
    background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/donot_Sellbg.webp");background-repeat: no-repeat; background-position: center; background-size: cover;  }	
/*--- testimonial card --*/
.profile img { width: 45px; height: 45px;border-radius: 50%; object-fit: cover; }	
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
.business-growth {background: #ffffff; border-radius: 12px; padding: 16px; margin-top: 15px; display: flex; justify-content: space-between; align-items: flex-end;  box-shadow: -1px 5px 7px #ccc;}	
.profile { display: flex;align-items: center; gap: 12px; margin-top: 5px; border-top: 1px dashed rgba(192, 205, 216, 1);  padding-top: 15px;}	
/*--- seeindustry--*/
section.see_industry { background-image: url("https://codebrewdev.wpengine.com/wp-content/themes/Avada-Child-Theme/viaens/serve.webp") !important;  background-size: cover !important;  background-position: center center !important;}	
.why-card {position: relative;  border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(255, 255, 255, 0.05); border-radius: 12px; padding: 1.5rem;}	
.why-card h4 { font-size: clamp(18px, calc(1rem + 0.6vw), 24px) ; margin-top: 2rem;  font-weight: 600; margin-bottom:0px;}
img.img-fluid.arrow_icon { position: absolute; right: 20px;top: 20px;}
.see_industry .why-icon {border: none;}	
.growth-value {font-size: clamp(18px, calc(1rem + 0.6vw), 46px) !important; font-weight: 600; font-family: 'Satoshi-Black';}
/*--- guarantee--*/
.do-card { padding: calc(1.3rem + 0.5vw); border-radius: 10px;  border: solid 1px rgba(0, 0, 0, 0.1);  background-color: #fff;}
.do-card p { font-weight: 600;}	
	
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
	
	
@media (min-width: 768px) {
	.Delivered_head {  width: calc(100% - 350px);    }		
	}
@media (min-width: 992px) {
	    .position_sticky {  position: sticky;    top: 100px;    }
	.do-card p { min-height: 120px;}
}
	
		@media (min-width: 1024px) {
			.hero-section { padding-top: clamp(230px, 4vw, 90px);}
	.campaign-scroll-track { height: calc(5 * 100vh); position: relative; } 
			.campaign-scroll-track > .section.campaign {
				position: sticky;
				top: 58px;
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
		h1.hero-title { font-size: clamp(32px, calc(2.1rem + 1.5vw), 62px) !important;}
		.high {max-width: 53%; margin-left: auto; margin-right: auto;}
	}
	@media (min-width:1000px) and (max-width:1600px){
		.hero-section { background-size: contain !important;  background-position: center center !important; background-repeat: no-repeat !important;}
	}
	 @media (min-width:1400px) and (max-width:1900px){
        .why-card h4 {font-size: 21px !important; }        
         .arrow {top: 40%;}
        .campaign .circle-wrapper { width: 960px; height: 960px;}
        div#ring { --radius: 548px !important;}
        .step-indicator {height: calc(var(--radius, 250px) - 430px);}
        .center-content {  top: 30%;}
}
    @media (max-width:1024px){
		.hero-section  {background-image:inherit !important;}
		.campaign .hide-screen {display: none;}
        .campaign .mobile-screen {display:block;}
		
		 .campaign-scroll-track.hide-screen {display:none;}
		 body .campaign.campaign--mobile { padding-bottom: calc(1rem + 1vw);} 
	}
	 @media (max-width:992px){

		.blog { padding-bottom: 7rem;}
	}
	@media (max-width:767px){
		section.section.hero-section { padding-bottom: calc(3rem + 2vw);}
		
		.diff_card:hover { box-shadow: 8px 7px 0 0 rgba(0, 0, 0, 0.08);}
		
		
		.logo-pill { padding: 13px 25px 13px;  width: 176px; }
		.Delivered-wrapper {flex-wrap: wrap;  row-gap: 1.5rem;  padding: calc(1rem + 1vw) calc(1rem + 1vw); }
		.slick-next:before, .slick-prev:before {  height: 36px !important;  width: 36px !important;    }
		.c_content h2 {font-size: 24px;}
		.hero-section .title-bg { padding: 5px 15px;}
		.hero-section h5 { margin-top: 3rem; font-size: 1rem;}
		p.across { margin-bottom: 0;}
		.stat-item { padding: 0 0.5rem;}
		.why-card {margin-bottom: 0; }
		.why-card h4 { font-size: 16px !important;}
		div#move-btn { text-align: center; display: block;}
		div#move-btn a { margin-top: 15px !important;  display: inline-block !important;}
		
		.testimonial-slider { padding-bottom: 30px;}
		.editorial .why-card{padding:1.5rem;}
		.who_card p {font-size:16px;}
		.stat-item { border-right: 0;  border-bottom: 1px solid #d7e4ff; margin-right: 4px !important;
        margin-left: 4px !important;   width: 46%;}
		.counter .row {border-bottom: none; padding-bottom: 10px;}
		.stat-label {  font-size: 13px;}
		.counter { padding-top: 20px !important; padding-bottom: 30px !important;}
		.campaign_slide { padding-bottom: 50px;}
		.campaign_slide .slick-prev, .campaign_slide .slick-next { bottom: 62px;  }
		    .slick-next:before, .slick-prev:before {   height: 50px !important;  width: 50px !important;  }
		
		.faq-sidebar-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/mobile-fq.webp") !important;}
			.faq-sidebar-card h5 { margin-top: 5.5rem; }
			.faq-sidebar-card {padding: calc(1.5rem + 1vw);}
		.faq-space {margin-top:20px;}
		.faq-question { font-size: 16px; } 
		.faq-answer {font-size:14px !important;}
		.faq-icon { font-size: 26px; }
		
		
	}
		@media (max-width:576px){
		section.guarantee { padding-bottom: 3.5rem !important;}
		.guarantee .feature-card {border-radius: 10px !important; background-image: none !important; background-color: #000; background: var(--dark-bg); border:1px solid #018cff; padding:1.5rem;}

	}
</style>



<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->


<section class="section hero-section text-white dark-bg">
	<div class="container container--narrow">
		<div class="row align-items-center justify-content-center">
			<div class="col-12 col-xl-11 col-xxl-10">
				<div class="banner_inner  text-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
					<h1 class="hero-title mb-lg-3 mt-lg-2">SEO focused guest <span class="d-inline-block title-bg">Postings  </span> <br>that drives real rankings
</h1>
					<h4 class="hero-subtitle"><span style="color: #0085ff">SEO-Focused Digital PR & Authority Building That Drives Real Rankings</span></h4>
					<p class="high">High-authority editorial backlinks and guest posts built for serious organic growth in competitive markets				
					</p>					
					<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform mt-5 mx-auto">
											<span>Get a Free Authority Audit</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
<!-- 					<h5 class="text-center"><span style="color: #0085ff">Trusted by</span> 500+ brands and SEO teams in high-stakes industries:  iGaming • Finance • SaaS • VPN • Crypto • Healthcare • Legal</h5> -->
				</div> 
				
			</div>
		</div>
	</div>
</section>
<!-- ═══════════════════════════════════════════════════════
     Trusted
════════════════════════════════════════════════════════ -->

<section class="py-5 text-center counter ">
   <div class="container container--narrow">
        <div class="row g-0 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
            <div class="col-6 col-md-3 stat-item py-4">
                <div class="stat-num">20K<span class="plus">+</span></div>
                <div class="stat-label">Publisher network</div>
            </div>
            <div class="col-6 col-md-3 stat-item py-4">
                <div class="stat-num">30<span class="plus">+</span></div>
                <div class="stat-label">Industries served</div>
            </div>
            <div class="col-6 col-md-3 stat-item py-4">
                <div class="stat-num">35K<span class="plus">+</span></div>
                <div class="stat-label">Guest post delivered</div>
            </div>
            <div class="col-6 col-md-3 stat-item py-4">
                <div class="stat-num">100M<span class="plus">+</span></div>
                <div class="stat-label">Monthly Publisher reach</div>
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
                    <span class="accent text-primary">Leading Brands</span> in Global Market</h2>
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
     Why Editorial
════════════════════════════════════════════════════════ -->
<section class="section link_building text-white dark-bg">
    <div class="container container--narrow">
		<div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-md-6 mb-3 mb-lg-0">
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/link_building.webp" class="img-fluid " alt="Link Building">
			</div>
			<div class="col-md-6">
				<div class="section__head mb-0">
					<h2 >Why Editorial Link Building Still Matters</h2>
					<p >Most link building today relies on networks, resold placements, or low-quality sites — approaches that search engines like Google increasingly devalue. That’s exactly where most link-building strategies fall short.</p>
<p >Editorial link building focuses on earned placements within real publications that have genuine traffic and relevance. These links carry stronger authority signals, fit naturally within content, and deliver more durable ranking impact — especially in regulated and high-CPC industries.</p>
<p class="across" >Across 10,000+ links and 500+ campaigns, this approach has consistently driven measurable results — from domain authority growth to page 1 rankings and sustained organic visibility.
					</p>
            	</div>
			</div>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     what makes
════════════════════════════════════════════════════════ -->
<section class="section what_make">
    <div class="container container--narrow">
		<div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12">
				<div class="section__head text-center">
					<h2 >What Makes <span class="text-primary">viaENS Different</span></h2>
					
            	</div>
			</div>
		</div>
		<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
				<div class="col">
					<div class="diff_card">						
							<div class="icon_diff">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/high.webp" alt="icon" class="img-fluid">					
							</div>
							<h4><span class="text-primary">High-DR placements on vetted publications</span> with real traffic (typically DR 50+)</h4>
					</div>
				</div>
				<div class="col">
					<div class="diff_card">
						<div class="icon_diff">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/direct.webp" class="img-fluid">					
						</div>
						<h4><span class="text-primary">Direct publisher outreach</span> no intermediaries, no recycled opportunities</h4>
					</div>
				</div>
				<div class="col">
					<div class="diff_card">
						<div class="icon_diff">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/full.webp" class="img-fluid">					
						</div>
						<h4><span class="text-primary">Full pricing transparency</span> original publisher invoices shared, zero markup</h4>
					</div>
				</div>
				<div class="col">
					<div class="diff_card">
						<div class="icon_diff">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pre.webp" class="img-fluid">					
						</div>
						<h4><span class="text-primary">Pre-approval on every placement</span> you control where your brand appears</h4>
					</div>
				</div>
				<div class="col">
					<div class="diff_card">
						<div class="icon_diff">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/cont.webp" class="img-fluid">					
						</div>
						<h4><span class="text-primary">Contextual links within relevant content</span> aligned to your niche and target markets</h4>
					</div>
				</div>
				<div class="col">
					<div class="diff_card">
						<div class="icon_diff">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/six.webp" class="img-fluid">					
						</div>
						<h4><span class="text-primary">Six-month protection</span> removed placements are replaced or credited</h4>
					</div>
				</div>
				<div class="col">
					<div class="diff_card">
						<div class="icon_diff">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white.webp" class="img-fluid">					
						</div>
						<h4><span class="text-primary">White-hat methodology</span> compliant, sustainable, and built for long-term SEO</h4>
					</div>
				</div>
				<div class="col">
					<div class="diff_card">
						<div class="icon_diff">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/global.webp" class="img-fluid">					
						</div>
						<h4><span class="text-primary">Global reach</span> across US, UK, EU, AU, and other key markets</h4>
					</div>	
				</div>
			
		</div>
		<div class="row">
			<div class="col-12">
				<div class="Delivered-wrapper">
					<div class="Delivered_head">
						<h3>No shortcuts or hidden margins</h3>
						<p class="mb-0">just high-quality placements that strengthen authority and scale organic growth predictably. 
						</p>
					</div>
					<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
											<span>Get a Free Authority Audit</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
					
					</div>
				
			</div>
			
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     who  this
════════════════════════════════════════════════════════ -->


<section class="section who_this text-white dark-bg">
    <div class="container container--narrow">
                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-12">
                            <!-- Heading -->
                            <div class=" section__head mb-lg-5">
                            <h2>Who This Is For</h2>  
                                <p>Built for businesses and professionals who rely on organic visibility to drive growth, authority, and revenue.</p>                      
                            </div>
                        </div>
                    </div>

                    
                   <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col">
                            <div class="who_card">
                            <div class="who-image"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/seo.webp" alt="SEO Agencies"></div>
                            <h4 >SEO Agencies</h4>
								<p>Managing high-competition or regulated client portfolios</p>
                            </div>
                        </div>
					   <div class="col">
                            <div class="who_card">
                            <div class="who-image"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/free.webp" alt="Freelancers & Consultants"></div>
                            <h4 >Freelancers & Consultants</h4>
								<p>Offering SEO, link building, or growth services</p>
                            </div>
                        </div>
					   <div class="col">
                            <div class="who_card">
                            <div class="who-image"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/in.webp" alt="In-house Marketing Teams"></div>
                            <h4 >In-house Marketing Teams</h4>
								<p>Looking for scalable, white-label SEO support</p>
                            </div>
                        </div>
					   
					   <div class="col">
                            <div class="who_card">
                            <div class="who-image"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/smb.webp" alt="SMBs & Growing Brands"></div>
                            <h4 >SMBs & Growing Brands</h4>
								<p>Investing in long-term organic growth</p>
                            </div>
                        </div>
					   
					   <div class="col">
                            <div class="who_card">
                            <div class="who-image"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/high_cpc.webp" alt="High-CPC Industries"></div>
                            <h4 >High-CPC Industries</h4>
								<p>Finance, crypto, iGaming, SaaS, VPN, legal</p>
                            </div>
                        </div>
					   <div class="col">
                            <div class="who_card">
                            <div class="who-image"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/global_business.webp" alt="Global Businesses"></div>
                            <h4 >Global Businesses</h4>
								<p>Targeting US, UK, EU, and APAC markets</p>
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

        <!-- Desktop Circle -->
        <div class="circle-hidden hide-screen">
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
        </div> <!-- ✅ FIXED: properly closed circle-hidden -->       

    </div>
	</section>
</div>
<section class="section campaign campaign--mobile">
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

       <!-- ✅ FIXED: properly closed circle-hidden -->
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
     See Industries
════════════════════════════════════════════════════════ -->


<section class="section see_industry">
    <div class="container container--narrow">
                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-7 col-12">
                            <!-- Heading -->
                            <div class="text-white section__head">
                            <h2 class="fw-bold mb-lg-3">
                                See Industries <span class="text-primary">We Serve </span> </h2>  
                                <p>viaENS delivers editorial link building services across high-competition and regulated industries where authority, compliance, and trust are critical for SEO success.</p>                      
                            </div>
                        </div>
                    </div>

                    
                   <div class="row g-4 text-white wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon1.svg" alt="icon"></div>
                            <h4 class="flex-grow-1">iGaming & Sports Betting</h4>
								<div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.3s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon8.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Finance & Trading</h4>
                           <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon7.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Crypto & Blockchain</h4>
                         <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>

                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.5s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon6.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">VPN & Cybersecurity</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.6s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon5.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">CBD & Health</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.7s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon4.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">SaaS & Technology</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon3.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Dating — non-adult</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon2.svg" alt="icon"></div>
                             <h4 class="flex-grow-1">Healthcare & Lifestyle</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
					   <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.7s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/education.webp" alt="icon"></div>
                             <h4 class="flex-grow-1">Legal & Law Firms</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/education2.webp" alt="icon"></div>
                             <h4 class="flex-grow-1">Education & E-Learning</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.9s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/real_estate.webp" alt="icon"></div>
                             <h4 class="flex-grow-1">Real Estate & Mortgage</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
					    <div class="col-md-6 col-lg-3 col-6 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.9s">
                            <div class="why-card h-100 d-flex flex-column">
                            <div class="why-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/travel.webp" alt="icon"></div>
                             <h4 class="flex-grow-1">Travel & Lifestyle</h4>
                             <div class="icon_arrows">
									<img class="img-fluid arrow_icon hover_icon" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">
									<img class="img-fluid arrow_icon without_hover" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow.svg" alt="icon">							
								</div>
                            </div>
                        </div>
                    </div>

    </div>
</section>
<!-- ═══════════════════════════════════════════════════════
     Our Client
════════════════════════════════════════════════════════ -->

<section class="section gurantee pb-md-0">
    <div class="container container--narrow">
		<div class="row wow text-center animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12">
				<div class="section__head">
					<p class="text-primary mb-2 fw-medium"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon"> viaENS Guarantee</p>
					<h2>Do Not Pay A Penny Until <span class="text-primary">Links Are Live</span> </h2>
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
							<span class="text-primary">Zero upfront fees</span> — no retainers, no advance payments
						</p>
					</div>
					<div class="do-card  h-100">
						<div class="do_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tick_icon.webp"	alt="icon" class="img-fluid mb-3"	>							
						</div>

						<p class="mb-0">
							<span class="text-primary">Pay only after</span> editorial links are live and verified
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
							<span class="text-primary">Six-month placement protection</span> - links removed are replaced or credited
						</p>
					</div>

					<div class="do-card ">
						<div class="do_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tick_icon.webp"	alt="icon" class="img-fluid mb-3"	>							
						</div>

						<p class="mb-0">
							<span class="text-primary">Full verification included</span> — live status, indexation, DR validation, and anchor relevance checked before delivery
						</p>
					</div>

				</div>

			</div>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     Donot Sell
════════════════════════════════════════════════════════ -->
<section class="section donot_sell ">
	<div class="container container--narrow">
		<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12">
				<div class="text-center build_box">
					<div class="row">
						<div class="col-12 col-xl-12 col-xxl-8 mx-auto ">
							<div class="section__head text-white mb-5">
								<h2>We Don’t Sell Backlinks. We Build Authority.</h2>
								<p class="m-4">Built for brands where rankings directly impact trust and revenue. <br>
No shortcuts. No hidden margins. Just real placements that compound over time.</p>
							</div>							
							<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2 mx-auto mt-lg-1">
								<span>Book a call with us</span>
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
<!-- ═══════════════════════════════════════════════════════
     Our Client
════════════════════════════════════════════════════════ -->

<section class="section ourclient">
  <div class="container container--narrow">
            <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-lg-12">
                    <!-- Heading -->
                    <div class="mb-4 section__head">                   
                            <h2 class="fw-bold text-center">Trusted by Brands in Competitive & Regulated Markets</h2>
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
            Do you use PBNs or link networks?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">No. We focus only on editorial link building services through direct outreach to real publications with genuine traffic.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            How is pricing structured? <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Each placement includes two line items: publisher cost (shared invoice, zero markup) + viaENS service fee. You pay only after links are live.
</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Can we approve publishers before outreach?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. You get full control — no outreach begins without your approval.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Are editorial backlinks safe for SEO?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. Our white-hat editorial link building approach focuses on real publications and contextual placements, aligning with search engine best practices.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            What DR sites do you typically place links on?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">We secure high-authority placements (typically DR 50+) from sites with real traffic and niche relevance.</div>
        </div>


        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            What happens if a link is removed?


            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">All placements come with <strong>six-month protection. </strong> Removed links are replaced or credited.
</div>
        </div>

        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           How long does it take to see results?

            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer"> Initial placements typically go live within <strong>4–8 weeks,</strong> with rankings and traffic improving over time.
</div>
        </div>

         <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Do you offer white-label services for agencies?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. We provide fully white-label delivery for agencies managing multiple clients.
</div>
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
     Blog
════════════════════════════════════════════════════════ -->

<section class="section blog">
    <div class="container container--narrow">
		<div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="mb-3 mb-lg-8 col-lg-8 col-12">
                            <!-- Heading -->
                            <div class=" section__head mb-2" >
                                <h2 class="fw-bold mb-lg-3">
                                Resources
                                </h2>                                
                                                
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


