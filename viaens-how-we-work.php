<?php
/**
 * Template Name: Viaens How We Work
 *
 */
?>

<?php get_header('viaens'); ?>
<style>
	/*-- banner -sect ---*/
	.hero-section { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/hero_sec.webp") !important; background-size: cover !important; background-position: center center !important;}
	.hero-section .title-bg {padding: 10px 24px; border-radius: 10px;background-color: rgba(0, 133, 255, 0.8);}
	section.section.hero-section { padding-bottom: 3rem;}
	.hero-section h5 { margin-top: 6rem;}
	.hero-section h4.hero-subtitle { padding: 1rem 0;}
	/* ── counter ── */
	.stat-num {line-height: 1; font-size: clamp(28px, 3vw, 44px);} 
	.stat-label {font-size: 16px; color: #b3b3b3;  margin-top: 7px;}
	/* .stat-item { text-align: center; border-right: 1px solid #2c2c2c;}
	.stat-item:last-child {  border-right: none;} */

	.banner_numb {position: relative;padding-right: 2rem;}
	.stat-item:last-child .banner_numb{padding-right: 0rem;}
	.stat-item:last-child .banner_numb:after{content: none;}
	.banner_numb:after {content:""; position:absolute; right:20px; height:100%; width:1px; background:#2c2c2c; top:0;}
	.counter .row {border-bottom: 1px solid #d7e4ff; padding-bottom: 20px;}
	.stat-num span.plus {font-size: clamp(18px, calc(1rem + 0.6vw), 30px); vertical-align: top; margin-left: 0.4rem; color: var(--dark-text);}

	/* ── TRUSTED BY ── */
	.trusted-section {background:#000; padding:28px 0; overflow:hidden;text-align: center;}
	.trusted-label {text-align:center; font-size:13px; color:rgba(255,255,255,.4); text-transform:uppercase; letter-spacing:1.5px; margin-bottom:20px;}
	.logo-scroll-track {display:flex; gap:0; animation:scrollLogos 28s linear infinite; width:max-content;}
	@keyframes scrollLogos {
		from {transform:translateX(0);}
		to {transform:translateX(-50%);}
	}
	.logo-scroll-track.reverse-track {display:flex; gap:0; animation:scrollLogosreverse 28s linear infinite; width:max-content;}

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

	.donot_sell {background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/donot_Sellbg.webp");background-repeat: no-repeat; background-position: center; background-size: cover;  }	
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
	.why-card {position: relative; margin-bottom: 1.6rem; border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(255, 255, 255, 0.05); border-radius: 12px; padding: 1.5rem;}	
	.why-card h4 { font-size: clamp(18px, calc(1rem + 0.6vw), 24px) ; margin-top: 2rem;  font-weight: 600;}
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
		background-position: center center !important; }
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

	.banner_rank {padding-top: calc(3rem + 2vw);}
	.Consultancy-section {background-image:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/Consultancy_bg.webp") !important;  background-size: 100% 100% !important;
		background-position: center center !important;;}

	.Consultancy-card {border:solid 1px #e4e4e4; background-color:#fff; padding:calc(1rem + 0.5vw); border-radius:20px;}
	.Consultancy-card:not(:last-child) {margin-bottom:1.3rem;}
	.Consultancy-icon-wrap {margin-bottom:1rem; background: #018cff;color: #fff;display: inline-flex;border-radius: 5px;align-items: center;justify-content: center;font-size: 20px;width: 40px;height: 40px;}
	.Consultancy-card p {margin-bottom:0; font-weight:500;}
	
	.Transparency_card {border-radius:20px; border:solid 0.7px rgba(255, 255, 255, 0.1); background-color:rgba(255, 255, 255, 0.05); height:100%; padding:calc(1rem + 0.3vw);}
	.Transparency-icon-wrap {margin-bottom:calc(1rem + 0.5vw);}
	.Transparency-card_content p {font-size:18px; color:#ffffffcc;}
	.quality_list {border-radius:20px; border:solid 1px rgba(255, 255, 255, 0.1); background-color:rgba(255, 255, 255, 0.05); display:flex; justify-content:center; align-items:center; margin-top:calc(2rem + 2vw); column-gap:1rem; padding:calc(0.5rem + 0.5vw) calc(1rem + 0.11vw); width:max-content; margin-left:auto; margin-right:auto;}
	.quality_list p {margin-bottom:0;}
	.seo-process-section {background:#dff0ff; position:relative;}
	.timeline-wrapper {position:relative;}
    
	
	
	
	.timeline-card {background:#fff; border-radius:16px; padding:28px 30px; width:100%; box-shadow:0 0 0 1px rgba(0,0,0,0.04);}
	.timeline-header {display:flex; align-items:center; gap:15px; margin-bottom:14px;}
	.timeline-header .step-icon {width:81px; height:81px; border-radius:25px; border:solid 0.8px rgba(0, 0, 0, 0.1); background-color:rgba(255, 255, 255, 0.1); display:flex; align-items:center; justify-content:center; margin-top:19px;}
	.timeline-header h4 {margin:0; font-size:26px; font-weight:700; color:#010205; width:calc(100% - 100px);}
	.timeline-card p {font-size:18px; line-height:1.8;}
	.tag-list {display:flex; flex-wrap:wrap; gap:10px; margin-top:18px;}
	.tag-list span {background:rgba(0, 133, 255, 0.05); color:#0085ff; font-size:13px; padding:7px 14px 7px 29px; border-radius:30px; display:inline-block; border:1px solid rgba(0, 133, 255, 0.1); position:relative;}
	.tag-list span:before {content:"."; position:absolute; left:13px; font-size:30px; top:0; line-height:17px;}
	.Expect_cards2 {border-radius:20px; border:solid 1px rgba(255, 255, 255, 0.1); background-image:linear-gradient(to bottom, #fff, #dff0ff); padding:calc(1rem + 1vw); color:#000; margin-top:-2rem;}
	.Expect_cards {border-radius:20px; border:solid 1px rgba(255, 255, 255, 0.1); background-color:#020a1c; padding:calc(1rem + 1vw); padding-bottom:4rem;}
	.Expect_cards .Channels_card {padding:calc(1rem + 1vw) 0;}
	.Expect_cards2 .Channels_card {padding:calc(1rem + 1vw) 0 0;}
	.Channels_icon {margin-bottom:1rem;}
	.Expect_cards .Channels_card p {font-size:18px;}
	.Expect_cards2 .Channels_card p {font-size:18px;}
	.MultipleChannel {background:#00040c; color:#fff;}
	
	 .section--solutions {background: #dff0ff;}
    .section--solutions .section__head h2 span {background: #dceaf1;padding: 0 10px;display:inline-block;}
    .solution-list .expertise-list__item {background: transparent;border: none;padding: 0;width:100% !important}
    .solution-list__item h4 {margin: 0;}
    .solution-list__item {padding: 22px 20px;background: #fff;justify-content: space-between;transition: all 0.3s;text-decoration:none;display: flex;align-items: center;opacity: 0.5;border-radius: 10px;}
    .solution-list__item.active {opacity: 1;}
    .solution-list__item p {list-style: none;margin: 0;color: #000;width: calc(100% - 60px);font-weight: 600;}
    .solution-list__item:not(.active) img, .solution-list__item:not(.active) p {filter: grayscale(1);opacity: 0.40;}
    .solution-list {top: 0;display: flex;flex-direction: column;}
	.solution-list__item:not(:last-child) {margin-bottom: 1.5rem;}
    
    .solution-category {display: flex;flex-wrap:wrap;margin: 0 -15px;margin-bottom: calc(2rem + 1vw);}
    .solution-category__list {max-width: calc(33.33% - 30px);flex: 0 0 calc(33.33% - 30px);margin: 15px; border-radius: 20px;border: solid 1px #018cff;background-color: rgba(1, 140, 255, 0.03);padding: calc(1rem + 0.7vw) calc(1rem + 0.3vw);}
	.solution-category__list .icn {margin-bottom: 1.5rem;}
	.solution-category__list p {font-weight: 600;}
	.icn-arrow {padding: 15px 30px;border-radius: 80px;background-color: #fff6f6;display: inline-block;}
	.solution-list__item span.tab_icon {width:40px; height:40px; display:inline-flex; background:#018cff; border-radius:5px; justify-content:center; align-items:center; margin-right:20px;}
	.solution-category__list small {display:block; font-size:14px;}
	.solution-flow-wrapper span.red_text {color:#c30000;}
	.panel--solutions {background:#fff; padding:calc(1rem + 1vw) calc(1rem + 1vw); border-radius:20px; margin-bottom:2rem;}
	.guarantee .feature-card {background-image:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/frame-bg.webp") !important; background-size:100% 100% !important; background-position:top center !important; padding:calc(1rem + 1vw) calc(1rem + 0.5vw);}
	.feature-title {font-size:clamp(18px, calc(1rem + 0.6vw), 20px) !important; padding-top:1rem; padding-bottom:0.6rem;}
	.feature-text {font-weight:400 !important; font-size:clamp(16px, calc(1rem + 0.6vw), 18px) !important; color:#dbdbdb;}
	section.guarantee {padding-bottom:0 !important; background-image:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/guarantee-bg.webp"); background-position:top right; background-color:#00040c; overflow-x:hidden;}
	.guarantee .feature-title {font-weight:600;}
	
	
	@media (min-width: 768px) {
		.Delivered_head {  width: calc(100% - 350px);    }		
	}
	@media (min-width: 992px) {
		.faq-sidebar-card { position: sticky;  top: 93px; }
		.do-card p { min-height: 120px;}
		.position_sticky {position: sticky;top: 100px;}
	}

	@media (min-width:1200px){
		.section--solutions .desk-block {position: sticky;top: 100px;}
		/* MAIN LINE */
.timeline-wrapper::before{
    content:"";
    position:absolute;
    left:71px;
    top:75px;
    width:2px;
    height:calc(100% - 160px);
    background: #333;
    z-index:0;
}

/* ACTIVE LINE */
.timeline-wrapper::after{
    content:"";
    position:absolute;
    left:71px;
    top:75px;
    width:2px;
    height:var(--timeline-height, 0px);
    background:#018cff;
    transition:height .3s linear;
    z-index:1;
}

/* ACTIVE ICON */
.timeline-item.active .timeline-icon{
    border-color:#018cff;
}

/* ICON */
.timeline-icon{
    width:99px;
    height:99px;
    min-width:99px;
    border-radius:50%;
    background: #dff0ff;
    border:1.5px solid #333;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    z-index:2;
    margin-left:23px;
    transition:all .4s ease;
}

.timeline-icon::before{
    content:"";
    width:10px;
    height:10px;
    border-radius:50%;
    background:#1684ff;
}

.timeline-item{
    position:relative;
    display:flex;
    align-items:center;
    gap:30px;
    margin-bottom:35px;
}
		
	}
	
	@media (min-width:1400px){
		.Expect_cards2 > p {max-width: 60%;}
		.hero-section .hero-subtitle {max-width: 80%;}
		h1.hero-title { font-size: clamp(32px, calc(2.1rem + 1.5vw), 62px) !important;}
		.high {max-width: 53%; margin-left: auto; margin-right: auto;}
	}	
	
	@media (max-width:1399px){
		.solution-list__item p {font-size: 18px;}
		.solution-category__list p {margin-bottom: 0;}
	}
	
	@media (max-width:1199px){	
		.timeline-item:not(:last-child) {margin-bottom: 1rem;}
		.solution-list{padding-bottom:20px}
		.section--solutions .section__body > .row > [class*="col-"]:first-child {top: 58px;z-index: 3;padding: 20px;background: #f3f3f3;margin-bottom: 30px;position: sticky;padding-bottom:0;overflow:hidden}
        .solution-list{flex-direction: row;column-gap: 12px;transition:all 0.3s}
        .section--solutions .solution-list__item {padding: 7px 14px;border-radius: 20px;opacity: 1 !IMPORTANT;font-weight:600;text-decoration:none;display:flex}
        .solution-list__item span {white-space: nowrap;color: #000;}
        .solution-category__list p{font-size: 14px;}
		  a.solution-list__item.active { background: var(--blue);   border-color: #83e83f; text-decoration: none; color:#fff;   }
		a.solution-list__item.active span {color:#fff;}
	}
	@media (max-width:1024px){
		.campaign .hide-screen {display: none;}
		.campaign .mobile-screen {display:block;}
		.quality_list {width: auto;}
	}
	@media (max-width:992px){
		
		.guarantee .feature-card { background-image: none !important;   border: 1px solid #018cff;    border-radius: 15px;}
		.timeline-card {padding:22px;}
		.timeline-header h4 {font-size:22px;}
		.blog { padding-bottom: 7rem;}
		.solution-flow-wrapper {  justify-content: center;}
		.guarantee { padding-bottom: 4rem !important; }
	}
	@media (max-width:767px){
		.game-inner .d-flex.justify-content-between.my-3 {gap: 30px;}
		section.guarantee .feature-text {font-size: 16px !important;}
		.slick-next:before, .slick-prev:before {   height: 50px !important;  width: 50px !important;  }

		
		.stat-item:nth-child(2) .banner_numb:after{content: none;}
		.banner_numb {padding: 10px;}
		.hero-section .btn-common {font-size: 13px;}
		
		.logo-pill { padding: 13px 25px 13px;  width: 176px; }
		.Delivered-wrapper {flex-wrap: wrap;  row-gap: 1.5rem;  padding: calc(1rem + 1vw) calc(1rem + 1vw); }
		.c_content h2 {font-size: 24px;}
		.hero-section .title-bg { padding: 5px 15px;}
		.hero-section h5 { margin-top: 3rem; font-size: 1rem;}
		p.across { margin-bottom: 0;}
		.stat-item { padding: 0 0.5rem;}
		.why-card {margin-bottom: 0; height: auto !important;}
		.why-card h4 { font-size: 16px !important;}
		div#move-btn { text-align: center; display: block;}
		div#move-btn a { margin-top: 15px !important;  display: inline-block !important;}
		
		.faq-space {margin-top:20px;}
		.faq-sidebar-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/mobile-fq.webp") !important;}
		.faq-sidebar-card h5 { margin-top: 5.5rem; }
		.faq-sidebar-card {padding: calc(1.5rem + 1vw);}
		.faq-answer {font-size:14px !important;}
		.faq-question { font-size: 16px; } 
		.faq-section .section__head { margin-bottom: 1rem; }
		 .faq-icon { font-size: 26px; }
		
		.testimonial-slider { padding-bottom: 30px;}
		.editorial .why-card{padding:1.5rem;}
		.who_card p {font-size:16px;}
		.seo-process-section {padding:50px 0;}	
		
		.timeline-card {padding:18px; border-radius:14px;}
		.timeline-header {gap:12px; margin-bottom:12px;}
		.timeline-header .step-icon {width: 40px; height: 40px; font-size: 17px; margin-top: 0; padding: 7px; border-radius: 5px; }
		.timeline-header h4 {font-size:18px; line-height:1.4;}
		.timeline-card p {font-size:14px; line-height:1.7;}
		.tag-list {gap:8px;}
		.tag-list span {font-size:12px;}
		.meeting_img {margin-bottom: 1rem;}
		.Expect_cards .Channels_card {padding-bottom: 0;}
		.Expect_cards2 .Channels_card {padding: 0;}
		.Expect_cards2 .Channels_card p {margin-bottom: 0;font-size: 18px;}
		
		.solution-category{ display: flex; flex-wrap: wrap;  gap: 20px; margin:0px;}
		.solution-category__list {width: calc(50% - 10px);  max-width: 100%;  margin: 0;   flex: inherit;  text-align: center;}
		/* Third item full width */
		.solution-category__list:nth-child(3){ width: 100%;}		
		.solution-list__item:not(:last-child) {margin-bottom: 0rem;}
		.solution-flow-wrapper {margin-top: 20px;}
		  
		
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
        <div class="row align-items-center">
            <div class="col-12 col-lg-8 pb-4">
                <div class="banner_inner  pt-0 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                    <h1 class="hero-title mb-lg-3">How <span class="accent text-primary">viaENS Works</span></h1>
                    <p class="hero-subtitle mt-4 mb-4">A Transparent, Outcome-Driven Authority Link Building Process Get a glimpse of how we secure editorial backlinks for regulated and competitive industries—fully approved, verified, and performance-driven.</p>
                        <div class="mt-lg-4 d-inline-block">
                            <div class="banner-btns d-flex  gap-4 ">
                               	
								<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
                                    <span>See Exactly How Your Links Are Secured</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
                            </div>
                    </div>
					<div class="d-inline-block banner_rank w-100">					
						 <div class="row g-0 wow animate__animated animate__fadeIn  g-4"  data-wow-duration="1s"  data-wow-delay="0.2s">  
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">10K +</div>
									<div class="stat-label">Links Secured</div>								
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">500 +</div>
									<div class="stat-label">campaigns executed</div>								
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">92%</div>
								<div class="stat-label">Client Retention</div>							
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">4-8 <sub>weeks</sub> </div>
									<div class="stat-label">average placement timeline</div>							
								</div>

							</div>
						</div>
					</div>
                </div> 
				
            </div>
             <div class="col-12 col-lg-4">
                <div class="banner_img wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">                    
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/how-we-work_banner.webp" alt="Banner Image">
                </div>
            </div>
           
        </div>
    </div>
</section>

<section class="section Consultancy-section" id="Consultancy">
	<div class="container container--narrow">
    <div class="row">
		<div class="col-12 col-lg-6 col-xl-6">
			<div class="position_sticky">
				<div class="section__head">
					<h2>Dedicated Principles We Follow</h2>
					<p>viaENS is built on strict operating principles that ensure every placement is verifiable, approved, and aligned with regulated industry standards. These principles define how we execute, not just what we deliver.</p>
				</div>
				<div class="meeting_img">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Conversation_img1.webp" alt="Conversation">					 
				</div>
			</div>			
		</div>		
		<div class="col-12 col-lg-6 col-xl-6">
			<div class="Consultancy_wrapper">				
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Consultancy_icon_1.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Pay Only for Verified Live Placements</h4>
						<p>We do not charge for outreach, effort, or drafts. Billing applies only after editorial backlinks are live, confirmed, and accessible.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Consultancy_icon_2.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Full Publisher Transparency</h4>
						<p>Every placement includes original publisher invoice visibility. No hidden markups, bundled pricing, or blended costs — full clarity at every stage.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Consultancy_icon_3.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Client Approval Before Execution</h4>
						<p>No outreach begins without your approval of the publisher shortlist. You always control where your brand appears before any placement is initiated.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Consultancy_icon_4.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Real Editorial Placements Only</h4>
						<p>We work only with vetted, real publishers with genuine editorial standards. No PBNs, link farms, or low-quality networks are used under any circumstances.</p>
					</div>
				</div>
				
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Consultancy_icon_6.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Placement Protection is Standard</h4>
						<p>Every link is protected for six months post-delivery. If a placement is removed, it is replaced or credited without negotiation.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Consultancy_icon_7.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Senior-Led Execution</h4>
						<p>Campaigns are handled by experienced outreach specialists — not automated systems or rotating junior teams.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Consultancy_icon_8.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Agency-Ready White Label Support</h4>
						<p>We operate seamlessly under partner brands with full confidentiality and NDA support where required.</p>
					</div>
				</div>
			</div>
			
		</div>
    </div>
	</div>
</section>


<!-- ═══════════════════════════════════════════════════════
     Why Editorial
════════════════════════════════════════════════════════ -->
<section class="section section-Transparency_modal text-white dark-bg">
    <div class="container container--narrow">
		<div class="row  justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-md-10 col-xxl-7">
				<div class="section__head text-center">
					<h2>Transparency Model for Link Selection</h2>
					<p>viaENS operates on a fully transparent, stage-gated model where every link is reviewed, approved, and verified before and after placement.</p>
            	</div>
			</div>
		</div>
		<div class="row g-3">
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Transparency_icon_1.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Publisher Discovery Transparency</h4>
						<p>We identify relevant, real publishers based on industry alignment, organic traffic, and indexation performance. Every opportunity is sourced, validated, and logged—no private networks or hidden inventory.</p>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Transparency_icon_2.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Client Approval Before Outreach</h4>
						<p>You receive a curated publisher shortlist for review. Every domain is open for approval or rejection before outreach begins.</p>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Transparency_icon_3.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Verified Editorial Placement Process</h4>
						<p>Outreach is conducted only to approved publishers. Links are placed within contextual editorial content on real websites, with live URL proof shared for every placement.</p>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Transparency_icon_4.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Cost Transparency at Publisher Level</h4>
						<p>Original publisher invoices are shared for every placement. No hidden markups or blended pricing—complete clarity on link cost and service fees.</p>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Transparency_icon_5.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Post-Placement Verification & Protection</h4>
						<p>Every link is checked for indexation, anchor accuracy, and live status. All placements include a six-month protection window—removed links are replaced or credited.</p>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Transparency_icon_6.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Reporting Transparency</h4>
						<p>You receive live URLs, publisher metrics, anchor tracking, and campaign performance reports aligned with baseline benchmarks.</p>
					</div>
				</div>
			</div>
				 
		</div>
		<div class="quality_list">
			<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Transparency_icon_7.svg" alt="icon">
			<p>This ensures every link meets search engine quality standards for authority, relevance, and indexation.</p>
		</div>
	</div>
</section>

<section class="section seo-process-section">
    <div class="container container--narrow">
		<div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-md-8 col-xl-6">
				<div class="section__head">
					<h2>Simple. Transparent. <br>Approval-led at every stage.</h2>
				</div>
			</div>
		</div>
        <div class="timeline-wrapper" id="timelineSection">

    <!-- Item -->
    <div class="timeline-item active">
        <div class="timeline-icon"></div>

        <div class="timeline-card">
            <div class="timeline-header">
                <div class="step-icon">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Strategy_icon_1.svg" alt="icon">	
                </div>

                <h4>Strategy Request</h4>
            </div>

            <p>
                You share your SEO goals and requirements. We assess your niche,
                competition, and authority gap to define strategy and expected outcomes.
            </p>
        </div>
    </div>

    <!-- Item -->
    <div class="timeline-item">
        <div class="timeline-icon"></div>

        <div class="timeline-card">
            <div class="timeline-header">
                <div class="step-icon">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Strategy_icon_2.svg" alt="icon">	
                </div>

                <h4>Campaign Planning & Publisher Mapping</h4>
            </div>

            <p>
                We build a custom outreach plan based on your niche and geo targeting, including:
            </p>

            <div class="tag-list">
                <span>Publisher shortlist</span>
                <span>Link velocity strategy</span>
                <span>Target markets (US, UK, EU, AU)</span>
                <span>Anchor text distribution</span>
            </div>
        </div>
    </div>

    <!-- Item -->
    <div class="timeline-item">
        <div class="timeline-icon"></div>

        <div class="timeline-card">
            <div class="timeline-header">
                <div class="step-icon">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Strategy_icon_3.svg" alt="icon">	
                </div>

                <h4>Publisher Approval</h4>
            </div>

            <p>
                You review and approve every publisher before outreach begins.
                Only approved sites are contacted—no hidden placements.
            </p>
        </div>
    </div>

    <!-- Item -->
    <div class="timeline-item">
        <div class="timeline-icon"></div>

        <div class="timeline-card">
            <div class="timeline-header">
                <div class="step-icon">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Strategy_icon_4.svg" alt="icon">	
                </div>

                <h4>Placement Acquisition & Live Links</h4>
            </div>

            <p>
                We conduct direct outreach to vetted publishers. Links are placed in contextual
                editorial content, and live URLs are shared along with original publisher invoices.
            </p>
        </div>
    </div>

    <!-- Item -->
    <div class="timeline-item">
        <div class="timeline-icon"></div>

        <div class="timeline-card">
            <div class="timeline-header">
                <div class="step-icon">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Strategy_icon_5.svg" alt="icon">
                </div>

                <h4>QA, Verification & Protection</h4>
            </div>

            <p>
                Each placement is checked for indexation, anchor accuracy, and domain relevance.
                All links include six-month protection—removed links are replaced or credited.
            </p>
        </div>
    </div>

    <!-- Item -->
    <div class="timeline-item">
        <div class="timeline-icon"></div>

        <div class="timeline-card">
            <div class="timeline-header">
                <div class="step-icon">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Strategy_icon_6.svg" alt="icon">
                </div>

                <h4>Reporting & Tracking</h4>
            </div>

            <p>You receive structured reporting including:</p>

            <div class="tag-list">
                <span>Live placement list</span>
                <span>Authority (DR) movement</span>
                <span>Indexation status</span>
                <span>Campaign performance summary</span>
            </div>
        </div>
    </div>

</div>

    </div>
</section>
<!-- ═══════════════════════════════════════════════════════
     what makes
════════════════════════════════════════════════════════ -->
<section class="section MultipleChannel">
    <div class="container container--narrow">
		<div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-lg-10 col-xl-8">
				<div class="section__head">
					<h2><span class="text-primary">Fast Communication</span> Across Multiple Channels</h2>		
					<p>viaENS operates with a high-touch communication system designed for speed, clarity, and complete campaign transparency across every stage of execution.
We ensure clients and agency partners are always informed, aligned, and able to take action without delays or bottlenecks.</p>
            	</div>
			</div>
		</div>
		<div class="Expect_cards">
			<h4>What You Can Expect</h4>
			<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
				<div class="col">
					<div class="Channels_card">						
						<div class="Channels_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon.svg" alt="icon" class="img-fluid">					
						</div>
						<p>Direct communication with dedicated campaign managers</p>
					</div>
				</div>
				<div class="col">
					<div class="Channels_card">						
						<div class="Channels_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon.svg" alt="icon" class="img-fluid">					
						</div>
						<p>Fast response times across email, Slack, and preferred channels</p>
					</div>
				</div>
				<div class="col">
					<div class="Channels_card">						
						<div class="Channels_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon.svg" alt="icon" class="img-fluid">					
						</div>
						<p>Real-time updates on outreach, approvals, and live placements</p>
					</div>
				</div>
				<div class="col">
					<div class="Channels_card">						
						<div class="Channels_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon.svg" alt="icon" class="img-fluid">					
						</div>
						<p>Quick clarification cycles for publishers, anchors, and strategy decisions</p>
					</div>
				</div><div class="col">
				<div class="Channels_card">						
					<div class="Channels_icon">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon.svg" alt="icon" class="img-fluid">					
					</div>
					<p>Structured updates at every key campaign milestone</p>
				</div>
				</div>
			</div>
		</div>
		<div class="Expect_cards2">
			<h4>Why It Matters</h4>
			<p>In regulated and high-competition industries, timing and accuracy directly impact link quality and campaign performance. Our communication system ensures:</p>
			<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
				<div class="col">
					<div class="Channels_card">						
						<div class="Channels_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon1.svg" alt="icon" class="img-fluid">					
						</div>
						<p>Faster publisher approvals</p>
					</div>
				</div>
				<div class="col">
					<div class="Channels_card">						
						<div class="Channels_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon1.svg" alt="icon" class="img-fluid">					
						</div>
						<p>Zero ambiguity in execution</p>
					</div>
				</div>
				<div class="col">
					<div class="Channels_card">						
						<div class="Channels_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon1.svg" alt="icon" class="img-fluid">					
						</div>
						<p>Reduced campaign delays</p>
					</div>
				</div>
				<div class="col">
					<div class="Channels_card">						
						<div class="Channels_icon">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon1.svg" alt="icon" class="img-fluid">					
						</div>
						<p>Full visibility into ongoing work</p>
					</div>
				</div><div class="col">
				<div class="Channels_card">						
					<div class="Channels_icon">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/white_check_icon1.svg" alt="icon" class="img-fluid">					
					</div>
					<p>Communication Built Into Operations</p>
				</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="Delivered-wrapper">
					<div class="Delivered_head">
						<h3>We don’t rely on slow ticketing systems or delayed support cycles</h3>
						<p class="mb-0">communication is built into the execution flow, not separated from it.
						</p>
					</div>
					
					<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
						<span>Start your first campaign</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
					</div>
				
			</div>
			
		</div>
	</div>
</section>

<section class="section section--solutions"  >
        <div class="container container--narrow solution-container">
			<div class="row">
				<div class="col-12 col-lg-8 col-xl-6">					
					<div class="section__head">
						<h2>Our Publisher Vetting Process </h2>
						<p>Every publisher is vetted through a strict, multi-layer quality framework to ensure real authority, relevance, and long-term SEO impact.</p>
					</div>
				</div>
			</div>
            <div class="section__body">
                <div class="row">
                    <div class="col-12 col-xl-3">
                        <div class="desk-block">
							<div class="solution-list" id="services-list" >
								<a class="solution-list__item active" data-service="1" href="#solution1"  data-section="solution1">
									<span class="tab_icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Publisher_icon_1.svg" alt="icon"></span>
									<p>Authority Check</p>
								</a>
								<a class="solution-list__item" data-service="2" href="#solution2"  data-section="solution2">
									<span class="tab_icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Publisher_icon_2.svg" alt="icon"></span>
									<p>Traffic Validation</p>
								</a>
								<a class="solution-list__item " data-service="3" href="#solution3" data-section="solution3">
									<span class="tab_icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Publisher_icon_3.svg" alt="icon"></span>
									<p>Niche Relevance</p>
								</a>
								<a class="solution-list__item" data-service="4" href="#solution4"  data-section="solution4">
									<span class="tab_icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Publisher_icon_4.svg" alt="icon"></span>
									<p>Clean Link Profile</p>
								</a>
								<a class="solution-list__item" data-service="5" href="#solution5"  data-section="solution5">
									<span class="tab_icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Publisher_icon_5.svg" alt="icon"></span>
									<p>Editorial Quality</p>
								</a>
							</div>
                        </div>

                        <div class="mob-block">
                            <div class="solution-list" id="solution-list_mob" role="listitem">
                                <a class="solution-list__item active" data-service="1" href="#solution1" role="item" data-section="solution1">
                                   <span>Authority Check</span>
                                </a>
                                <a class="solution-list__item" data-service="2" href="#solution2" role="item" data-section="solution2">                                    
									<span>Traffic Validation</span>
                                </a>
                                <a class="solution-list__item" data-service="3" href="#solution1" role="item" data-section="solution3">                                    
									 <span>Niche Relevance</span>
                                </a>
                                <a class="solution-list__item" data-service="4" href="#solution4" role="item" data-section="solution4">
                                    <span>Clean Link Profile</span>
                                </a>
                                <a class="solution-list__item" data-service="5" href="#solution5" role="item" data-section="solution5">
                                    <span>Editorial Quality</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-9">
                        <div id="solutions-wrapper">
                            <section class="panel panel--solutions" id="solution1">
                                <div class="panel__head">
                                    <div class="solution-content">
                                        <h3>Authority Check</h3>
                                        <p>We start by making sure the site has real authority—not just inflated metrics on paper.</p>
                                    </div>
                                </div>
                                <div class="panel__body">
                                    <div class="solution-category">
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_1.svg" alt="icon">
                                            </div>
                                            <p>DR/DA benchmarks</p>
                                        </div>
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_2.svg" alt="icon">
                                            </div>
                                            <p>Stable organic traffic</p>
										</div>
										<div class="solution-category__list">
											<div class="icn">
												<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_3.svg" alt="icon">
											</div>
											<p>Indexed in Google</p>
										</div>
                                    </div>
									<div class="solution-flow-wrapper">                                            
										<div class="icn-arrow">
											<span class="red_text"> <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_red_icon.svg" alt="icon"> We avoid:</span>

											<span>Penalized or deindexed domains</span>
										</div>                                                                                                                 

									</div>
                                </div>                              
                            </section>
                            <section class="panel panel--solutions" id="solution2">
                                <div class="panel__head">
                                    <div class="solution-content">
                                        <h3>Traffic Validation</h3>
                                        <p>Traffic should come from real users, not spikes or manipulated sources.</p>
                                    </div>
                                </div>
                                <div class="panel__body">
                                    <div class="solution-category">
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_4.svg" alt="icon">
                                            </div>
                                            <p>Verified via Ahrefs, SEMrush, SimilarWeb</p>
                                        </div>
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_5.svg" alt="icon">
                                            </div>
                                            <p>Consistent organic growth</p>
										</div>
										<div class="solution-category__list">
											<div class="icn">
												<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_6.svg" alt="icon">
											</div>
											<p>Real keyword rankings</p>
										</div>
                                    </div>
									<div class="solution-flow-wrapper">                                            
										<div class="icn-arrow">
											<span class="red_text"> <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_red_icon.svg" alt="icon"> We avoid:</span>

											<span>Fake or bot-driven traffic</span>
										</div>                                                                                                                 

									</div>
                                </div>                              
                            </section>
                            <section class="panel panel--solutions" id="solution3">
                                <div class="panel__head">
                                    <div class="solution-content">
                                        <h3>Niche Relevance</h3>
                                        <p>A strong link only works when it makes sense within the content and industry.</p>
                                    </div>
                                </div>
                                <div class="panel__body">
                                    <div class="solution-category">
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_7.svg" alt="icon">
                                            </div>
                                            <p>Industry alignment <small>(Finance, SaaS, iGaming, etc.)</small></p>
                                        </div>
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_8.svg" alt="icon">
                                            </div>
                                            <p>Contextual content fit</p>
										</div>
										<div class="solution-category__list">
											<div class="icn">
												<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_9.svg" alt="icon">
											</div>
											<p>Editorial consistency</p>
										</div>
                                    </div>
									<div class="solution-flow-wrapper">                                            
										<div class="icn-arrow">
											<span class="red_text"> <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_red_icon.svg" alt="icon"> We avoid:</span>

											<span>Irrelevant or mixed-topic sites</span>
										</div>                                                                                                                 

									</div>
                                </div>                              
                            </section>
                            <section class="panel panel--solutions" id="solution4">
                                <div class="panel__head">
                                    <div class="solution-content">
                                        <h3>Clean Link Profile</h3>
                                        <p>We look beyond metrics to ensure the site’s link behavior is natural and trustworthy.</p>
                                    </div>
                                </div>
                                <div class="panel__body">
                                    <div class="solution-category">
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_10.svg" alt="icon">
                                            </div>
                                            <p>Natural outbound linking</p>
                                        </div>
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_11.svg" alt="icon">
                                            </div>
                                            <p>Balanced backlink profile</p>
										</div>
										<div class="solution-category__list">
											<div class="icn">
												<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_12.svg" alt="icon">
											</div>
											<p>No link schemes</p>
										</div>
                                    </div>
									<div class="solution-flow-wrapper">                                            
										<div class="icn-arrow">
											<span class="red_text"> <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_red_icon.svg" alt="icon"> We avoid:</span>

											<span>PBNs, link farms, spam networks</span>
										</div>                                                                                                                 

									</div>
                                </div>                              
                            </section>
                            <section class="panel panel--solutions mb-0" id="solution5">
                                <div class="panel__head">
                                    <div class="solution-content">
                                        <h3>Editorial Quality</h3>
                                        <p>Every site is reviewed like a real reader would experience it—not just a checklist.</p>
                                    </div>
                                </div>
                                <div class="panel__body">
                                    <div class="solution-category">
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_13.svg" alt="icon">
                                            </div>
                                            <p>Manual human review</p>
                                        </div>
                                        <div class="solution-category__list">
                                            <div class="icn">
                                                <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_14.svg" alt="icon">
                                            </div>
                                            <p>Real editorial websites only</p>
										</div>
										<div class="solution-category__list">
											<div class="icn">
												<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_icon_15.svg" alt="icon">
											</div>
											<p>Client-approved domains</p>
										</div>
                                    </div>
									<div class="solution-flow-wrapper">                                            
										<div class="icn-arrow">
											<span class="red_text"> <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Authority_red_icon.svg" alt="icon"> We avoid:</span>

											<span>Duplicate, low-quality, or spun content sites</span>
										</div>                                                                                                                 

									</div>
                                </div>                              
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!---- [ END ] ==== -->
<section class="section section__tools">
    <div class="container container--narrow">
		<div class="section__head text-center">
			<h2>Tools We Use Design</h2>
		</div>
		<div class="row row-cols-2 row-cols-sm-6 row-cols-lg-6 cols-xl-6 g-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col">
				<div class="Tools_logo">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tools_logo_1.webp" alt="icon">
				</div>
			</div>
			<div class="col">
				<div class="Tools_logo">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tools_logo_2.webp" alt="icon">
				</div>
			</div>
			<div class="col">
				<div class="Tools_logo">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tools_logo_3.webp" alt="icon">
				</div>
			</div>
			<div class="col">
				<div class="Tools_logo">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tools_logo_4.webp" alt="icon">
				</div>
			</div>
			<div class="col">
				<div class="Tools_logo">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tools_logo_5.webp" alt="icon">
				</div>
			</div>
			<div class="col">
				<div class="Tools_logo">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/tools_logo_6.webp" alt="icon">
				</div>
			</div>
		</div>
	</div>
</section>
<section class="guarantee section blue-background text-white">
    <div class="container container--narrow">
            <div class="row mb-2 mb-lg-5">
                <div class="col-12 col-lg-8 col-xxl-6 mx-auto  text-center section__head mb-1">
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
					What is editorial link building?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Editorial link building involves securing contextual backlinks within real, published content on authoritative websites to improve rankings and trust.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					What are niche edits vs guest posts?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Niche edits insert links into existing indexed content, while guest posts involve publishing new articles.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					How quickly do first placements go live?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">First placements typically go live within 7–14 days, depending on niche, geography, and existing publisher relationships within our network.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Do we pay before links go live?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">No. Zero upfront service fees. You only pay after editorial backlinks are live, verified, and approved.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Can we review and approve publishers before outreach begins?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Yes. You approve every publisher on the shortlist before outreach begins. No placements are secured without your sign-off.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					How does pricing work — are there hidden markups?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">No hidden markups. You receive the original publisher invoice (at cost). Our service fee is invoiced separately after confirmed live delivery.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					What happens if a link disappears?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">If a link is removed within the six-month protection period, it is replaced or credited — enforced as standard, without negotiation.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Are your placements safe for regulated industries?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Yes. All placements are editorial, contextual, and secured on real websites. We do not use PBNs, link farms, or grey-hat methods.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Do you offer white-label services for agencies?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Yes. We provide full white-label delivery, aligned with your reporting format, with complete client confidentiality and optional NDAs.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Which industries do you specialise in?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">We specialise in regulated and high-CPC industries including iGaming, finance, crypto, VPN, SaaS, healthcare, and related verticals.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					How long before we see measurable results?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Initial DR movement and ranking improvements are typically visible within 60–90 days, depending on competition and campaign scale.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Do editorial backlinks improve Google rankings?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Yes. High-quality editorial backlinks are a core ranking factor, helping improve domain authority, trust signals, and organic visibility in competitive search results.</div>
			</div>

			<div class="faq-sidebar-card mt-4 d-block d-md-none">

				<h5>Have More<br>
					Questions ?</h5>
				<p class="mb-lg-4">If you have any questions just book 15-minutes call with us.</p>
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
<section class="section donot_sell ">
	<div class="container container--narrow">
		<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12">
				<div class="text-center build_box">
					<div class="row">
						<div class="col-12 col-xl-12 col-xxl-9 mx-auto ">
							<div class="section__head text-white mb-5">
								<h2>Get Your Authority Strategy — Before You Commit</h2>
								<p class="m-4">Receive a vetted publisher shortlist and campaign roadmap within 24 hours.</p>
							</div>
														
							<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2 mx-auto mt-lg-1">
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
<script>
		document.addEventListener('DOMContentLoaded', function() {
			const sections = document.querySelectorAll('section');
			const navItems = document.querySelectorAll('#solution-list_mob .solution-list__item');
			const navList = document.getElementById('solution-list_mob');

			function onScroll() {
				let currentSection = null;

				sections.forEach(section => {
					const sectionTop = section.getBoundingClientRect().top;
					const sectionHeight = section.offsetHeight;

					if (sectionTop <= window.innerHeight / 2 && sectionTop + sectionHeight > window.innerHeight / 2) {
						currentSection = section;
					}
				});

				if (currentSection) {
					navItems.forEach(item => {
						item.classList.remove('active');

						if (item.getAttribute('data-section') === currentSection.id) {
							item.classList.add('active');
							centerNavItem(item);
						}
					});
				}
			}

			function centerNavItem(item) {
				const navRect = navList.getBoundingClientRect();
				const itemRect = item.getBoundingClientRect();
				const offset = itemRect.left - navRect.left + itemRect.width / 2 - navRect.width / 2;
				navList.style.transform = `translateX(${-offset}px)`;
			}

			function scrollToSection(sectionId) {
				const section = document.getElementById(sectionId);
				window.scrollTo({
					top: section.offsetTop,
					behavior: 'smooth'
				});
			}

			navItems.forEach(item => {
				item.addEventListener('click', function() {
					const sectionId = item.getAttribute('data-section');
					scrollToSection(sectionId);
				});
			});

			window.addEventListener('scroll', onScroll);
			onScroll(); // Initial call to set the correct state on load
		});
	</script>
<script>
	$(document).ready(function() {
		// Function to check which service is currently in view
		function updateActiveService() {
			var scrollPosition = $(window).scrollTop();

			// Loop through each section and check if it's in view
			$('.panel--solutions').each(function() {
				var sectionOffset = $(this).offset().top - 150; // Adjust this offset as needed
				var sectionHeight = $(this).outerHeight();
				var sectionId = $(this).attr('id');

				if (scrollPosition >= sectionOffset && scrollPosition < sectionOffset + sectionHeight) {
					$('.solution-list__item').removeClass('active'); // Remove active from all
					$('a[href="#' + sectionId + '"]').addClass('active'); // Add active to the current
				}
			});
		}
		// Trigger the function on scroll
		$(window).on('scroll', function() {
			updateActiveService();
		});

		// When clicking on a service in the list, scroll to the corresponding section
		$('.solution-list__item').on('click', function(e) {
			e.preventDefault(); // Prevent default anchor behavior

			// Remove active from all and add to the clicked one
			$('.solution-list__item').removeClass('active');
			$(this).addClass('active');

			// Scroll to the target section
			var target = $(this).attr('href');
			$('html, body').animate({
				scrollTop: $(target).offset().top - 120 // Adjust offset for sticky header
			}, 500); // 500ms scroll duration
		});

		// Initially, update the active service based on the scroll position
		updateActiveService();
	});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const timeline = document.getElementById("timelineSection");
    const items = document.querySelectorAll(".timeline-item");

    function timelineScrollEffect() {

        const timelineRect = timeline.getBoundingClientRect();
        const windowHeight = window.innerHeight;

        /* =========================
           LINE HEIGHT CONTROL
        ========================= */

        const totalHeight = timeline.offsetHeight - 160;

        let progress = ((windowHeight * 0.6) - timelineRect.top);

        // prevent extra height
        progress = Math.max(0, Math.min(progress, totalHeight));

        timeline.style.setProperty("--timeline-height", progress + "px");

        /* =========================
           ACTIVE ICONS
        ========================= */

        items.forEach((item) => {

            const itemRect = item.getBoundingClientRect();

            if (itemRect.top < windowHeight * 0.60) {

                item.classList.add("active");

            } else {

                item.classList.remove("active");

            }

        });

    }

    window.addEventListener("scroll", timelineScrollEffect);

    timelineScrollEffect();

});
</script>