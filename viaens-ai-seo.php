<?php
/**
 * Template Name: Viaens AI SEO
 *
 */
?>

<?php get_header('viaens'); ?>
<style>
	/*-- banner -sect ---*/
	.hero-section {background-color: #00000c;}
	.hero-section .title-bg {padding: 10px 24px; border-radius: 10px;background-color: rgba(0, 133, 255, 0.8);}

	.hero-section h5 { margin-top: 6rem;}
	.hero-section h4.hero-subtitle { padding: 1rem 0;}
	.banner_inner .see_how {
    background: transparent;
    border: solid 1px #0085ff;
    box-shadow: none;
}
	h1.hero-title {font-weight: 600;}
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

	.donot_sell {background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/ready_close.webp");background-repeat: no-repeat; background-position: center; background-size: cover;  }	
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
.see_industry {
    background: #DFF0FF;
}
	.why-card {position: relative;  border: 1px solid rgba(233, 235, 241, 1); background: rgba(255, 255, 255, 1); border-radius: 12px; padding: 1.5rem;}	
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
	.Transparency_card.signals {
    border: 0;
    padding: 0;
    text-align: center;
    justify-content: center;
    align-items: center;
}
	.section-Transparency_modal{
		background: #000;
	}
	.Transparency_card h4{font-size: 24px;}
	
	.Transparency_card {
		border-radius: 20px;
		border: solid 0.7px rgba(255, 255, 255, 0.1);
		background-color: rgba(255, 255, 255, 0.05);
		height: 100%;
		padding: 20px;
	}	
	.Transparency-icon-wrap {
    margin-bottom: 1rem;
    background: #018cff;
    color: #fff;
    display: inline-flex;
    border-radius: 5px;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    width: 40px;
    height: 40px;
}
/* 	.Transparency-card_content {width: calc(100% - 50px);} */
	
	.Transparency-card_content p {font-size:18px; color:#ffffffcc;}
	.quality_list {border-radius:20px; border:solid 1px rgba(255, 255, 255, 0.1); background-color:rgba(255, 255, 255, 0.05); display:flex; justify-content:center; align-items:center; margin-top:calc(2rem + 2vw); column-gap:1rem; padding:calc(0.5rem + 0.5vw) calc(1rem + 0.11vw); width:max-content; margin-left:auto; margin-right:auto;}
	.quality_list p {margin-bottom:0;}
	.seo-process-section {background: #00040c; position:relative;color: #fff;}
	.timeline-wrapper {position:relative;}
    
	
	
	
	.timeline-card {padding:calc(1rem + 1vw) calc(1rem + 0.8vw); width:100%;border-radius: 20px;  border: solid 1px rgba(255, 255, 255, 0.1);  background-color: rgba(255, 255, 255, 0.05);}
	.timeline-header {display:flex; align-items:center; gap:15px; margin-bottom:14px;}
	.timeline-header .step-icon {width:81px; height:81px; border-radius:25px; border:solid 0.8px rgba(0, 0, 0, 0.1); background-color:rgba(255, 255, 255, 0.1); display:flex; align-items:center; justify-content:center; margin-top:19px;}
	.timeline-header h4 {margin:0; font-size:26px; font-weight:700; width:calc(100% - 100px);}
	.timeline-card p {font-size:18px; line-height:1.8;color: #ffffffcc;margin-bottom: 0;}
	.tag-list {display:flex; flex-wrap:wrap; gap:10px; margin-top:18px;}
	.tag-list span {background:rgba(0, 133, 255, 0.05); color:#0085ff; font-size:13px; padding:7px 14px 7px 29px; border-radius:30px; display:inline-block; border:1px solid rgba(0, 133, 255, 0.1); position:relative;}
	.tag-list span:before {content:"."; position:absolute; left:13px; font-size:30px; top:0; line-height:17px;}
	.Expect_cards2 {border-radius:20px; border:solid 1px rgba(255, 255, 255, 0.1); background-image:linear-gradient(to bottom, #fff, #dff0ff); padding:calc(1rem + 1vw); color:#000; margin-top:-2rem;}
	.Expect_cards {border-radius:20px; border:solid 1px rgba(255, 255, 255, 0.1); background-color:#020a1c; padding:calc(1rem + 1vw); padding-bottom:4rem;}
	.Expect_cards .Channels_card {padding:calc(1rem + 1vw) 0;}
	.Expect_cards2 .Channels_card {padding:calc(1rem + 1vw) 0 0;}
	.Channels_icon {margin-bottom:1rem;}
	.Expect_cards .Channels_card p {font-size:18px;}
	.Expect_cards2 .Channels_card p {font-size:24px;}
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
	.Channels_card {border-radius:10px; box-shadow:0 1px 2px 0 rgba(0, 0, 0, 0.05); border:solid 1px rgba(0, 133, 255, 0.1); background-color:rgba(0, 133, 255, 0.05); padding:calc(1rem + 0.2vw); height:100%;}
	.Channels_card p {font-weight:500; margin-bottom:0; font-size:20px;}
	a.Learn_btn_blue {color:#018cff; font-size:20px; padding-top:1rem; display:flex; align-items:center;}
	.section-industry_Service {background:#00040c; color:#fff;}
	.industry_card {border-radius:20px; border:solid 0.7px rgba(255, 255, 255, 0.1); background-color:rgba(255, 255, 255, 0.05); padding:calc(1rem + 0.2vw); height:100%;}
	.industry_content p {font-size:18px; color:#000000cc; margin-bottom:0;}
	.industry_content h4 {font-size:24px; font-weight:300;}
	.industry_img {padding-bottom:1.3rem;}
	.seo-process-section .section__head h2 {font-weight:300;}
	.stars {color:#f7871b; font-size:24px;}
	.heading_tag {display:flex; column-gap:1rem; margin-bottom:1.2rem;}
	.heading_tag p {margin-bottom:0; font-size:calc(1rem + 0.7vw);}
	.Traditional_card {border-radius:20px; background-color:#f8fafc; padding:calc(2rem + 1vw) calc(2rem + 1vw);}
	.Traditional_card .card_head .icon {display:inline-flex; width:40px; height:40px; justify-content:center; align-items:center; border-radius:6px; margin-right:20px;}
	.Traditional_card .card_head {display:flex; align-items:center; margin-bottom:calc(1rem + 1vw);}
	.Traditional_card .card_head h4 {width:calc(100% - 60px); margin-bottom:0;}
	ul.Traditional_list li img {margin-right:20px;}
	ul.Traditional_list li {display:flex; align-items:center; flex-wrap:wrap;}
	ul.Traditional_list li span {width:calc(100% - 49px); font-size:24px; display:inline-block;}
	ul.Traditional_list li:not(:last-child) {margin-bottom:1rem;}
	.Traditional_SEO .card_foot {display:flex; align-items:center; margin-top:calc(1rem + 1vw); border-radius:8px; padding:calc(1rem + 0.1vw);}
	.Traditional_SEO .card_foot h4 {font-size:24px; margin-bottom:0; width:calc(100% - 26px)}
	.Traditional_SEO .card_foot .icon {margin-right:10px;}
	.Consultancy_wrapper > p {margin-top:1rem;}
	.matters_list p {margin-bottom:0; font-size:16px;}
	.matters_list {display:flex; align-items:center; margin-top:calc(3rem + 2.5vw); column-gap:0.5rem; margin-bottom:1rem;}
	.Consultancy-card_content h4 {font-size:24px;}
	.section-Needs_SEO {background:#00040c; color:#fff;}
	.Needs_SEO {border-radius:32px; border:solid 1px rgba(255, 255, 255, 0.1); background-color:rgba(255, 255, 255, 0.05);}
	.Links_matters {padding:0 1.5rem 0rem 0;}
	.Visibility_card {padding:calc(1rem + 1vw); border-radius:25px; border:solid 1.4px rgba(0, 0, 0, 0.1); height:100%;}
	.Visibility_Solutions {margin-top:calc(2rem + 1vw);}
	.Visibility_card .Visibility_img {margin-bottom:calc(1rem + 0.2rem);}
	.Visibility_content p {color:#000000cc; margin-bottom:0;}
	.ai-process-section {background:#dff0ff; overflow:hidden;}
	.ai-process-wrapper {position:relative; margin:auto;}
	.ai-process-wrapper::before {content:""; position:absolute; left:50%; top:115px; transform:translateX(-50%); width:2px; height:calc(100% - 220px); background:#000; z-index:0;}
	.ai-process-progress {position:absolute; left:50%; top:120px; transform:translateX(-50%); width:2px; height:0; background:#0d8bff; z-index:1; transition:height 0.15s linear;}
	.ai-process-item {position:relative;}
	.ai-process-card {background:#fff; border-radius:18px; padding:28px; box-shadow:0 2px 10px rgba(0,0,0,0.04);}
	.ai-process-card h4 {font-size:24px; font-weight:700; margin-bottom:14px;}
	.ai-process-card p {font-size:18px; line-height:1.8; color:#000; margin:0;}
	.ai-process-icon {border-radius:24.8px; border:solid 0.8px rgba(0, 0, 0, 0.1); background-color:rgba(255, 255, 255, 0.1); width:82px; height:82px; display:inline-flex; justify-content:center; align-items:center; margin-right:18px;}
	.ai-process-dot {width:80px; height:80px; border-radius:50%; border:2px solid #000; background:#dff0ff; position:relative; z-index:2; transition:all 0.3s ease;}
	.ai-process-dot::before {content:""; width:17px; height:17px; background:#000; border-radius:50%; position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); transition:all 0.3s ease;}
	.ai-process-item.active .ai-process-dot {border-color:#0d8bff;}
	.ai-process-item.active .ai-process-dot::before {background:#0d8bff;}
	.ai-process-icon img {border-radius:50%; padding:10px; display:flex; align-items:center; justify-content:center; background:#018cff;}
	.process_wrap {display:flex; align-items:center; flex-wrap:wrap; margin-bottom:1.5rem;}
	.ai-process-card h4 {font-size:24px; margin-bottom:0; width:calc(100% - 100px);}

	
	@media (min-width: 768px) {
		.Delivered_head {  width: calc(100% - 350px);    }		
	}
	@media (min-width: 992px) {
		.hero-section {background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/ai-seo-bg.webp'); background-size: contain;
    background-position: center;background-repeat: no-repeat;}	
		.faq-sidebar-card { position: sticky;  top: 93px; }
		.do-card p { min-height: 120px;}
		.position_sticky {position: sticky;top: 100px;}
		.brandmentions h3 {position: relative;padding-left: 60px;}
		.brandmentions h3:before {content: "";position: absolute;left: 0;top: 18px;width: 50px;height: 2px;background: #0085ff;}
		.Visibility_Solutions_btn{margin-left: auto;}

	
	
	}

	@media (min-width:1200px){
		.section--solutions .desk-block {position:sticky; top:100px;}
		.timeline-wrapper::before {content:""; position:absolute; left:60px; top:78px; width:2px; height:calc(100% - 160px); background:#333; z-index:0;}
		.timeline-wrapper::after {content:""; position:absolute; left:60px; top:80px; width:2px; height:var(--timeline-height, 0px); background:#018cff; transition:height .3s linear; z-index:1;}
		.timeline-item.active .timeline-icon {border-color:#018cff;}
		.timeline-icon {width:77px; height:77px; min-width:77px; border-radius:50%; background:#018cff; display:flex; align-items:center; justify-content:center; position:relative; z-index:2; margin-left:23px; transition:all .4s ease; outline:13px solid #1a1a1a;}
		.timeline-icon::before {content:counter(step); counter-increment:step; display:flex; align-items:center; justify-content:center; color:#fff; font-size:30px; font-weight:500;}
		.timeline-wrapper {counter-reset:step;}
		.timeline-item {position:relative; display:flex; align-items:center; gap:30px; margin-bottom:35px;}
		
	}
	
	@media (min-width:1400px){
		.Expect_cards2 > p {max-width: 60%;}
		h1.hero-title { font-size: clamp(32px, calc(2rem + 1.2vw), 62px) !important;}
		.high {max-width: 53%; margin-left: auto; margin-right: auto;}
	}	
	
	@media (max-width:1499px){
		ul.Traditional_list li span {font-size: 18px;}
		.banner_numb:after {right: 0px;}
		
	}
	
	@media (max-width:1399px){
		.Traditional_card {padding: calc(1rem + 1vw) calc(1rem + 1vw);}
		.Traditional_SEO .card_foot h4 {font-size: 20px;}
		ul.Traditional_list li span {font-size: 16px;}
		.ai-process-card p {font-size: 16px;}
		.industry_content h4 {font-size: 20px;}
		.industry_content p {font-size: 16px;}
		.solution-list__item p {font-size: 18px;}
		.solution-category__list p {margin-bottom: 0;}
		.Channels_card p {font-size: 18px;}
		.banner_numb {padding-right: 1rem;}
		.banner_numb:after {right: 0;}
		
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
	}
	@media (max-width:991px){
		 .ai-process-wrapper::before,
    .ai-process-progress {
        left: 25px;
    }

    .ai-process-item {
        padding-left: 70px;
        margin-bottom: 40px;
    }

    .ai-process-dot {
        position: absolute;
        left: 0;
        top: 20px;
    }

    .ai-process-card {
        padding: 22px;
    }

    .ai-process-card h4 {
        font-size: 20px;
    }
		
		
		.industry_card {
    border-radius: 10px;
}
		.industry_mobile_head{
		display: flex;
			justify-content: space-between;
	}
		.industry_mobile_head h4{
			margin-bottom: 0;
		}

	.industry_mobile_content{
		display: none;
		padding-top: 15px;
	}

	.industry_card.active .industry_mobile_content{
		display: block;
	}

	.industry_card.active .industry_arrow{
		transform: rotate(45deg);
	}

	/* Hide desktop content spacing */
	.industry_content{
		padding: 15px 0 0;
	}
		
	}
	
	@media (max-width:767px){
		.Channels_icon {
    margin-bottom: 0;
    width: 50px;
}
		.Channels_card {
    display: flex;
    column-gap: 1rem;
    align-items: center;
}
		.banner-btns{flex-wrap: wrap;}
		.game-inner .d-flex.justify-content-between.my-3 {gap: 30px;}
		section.guarantee .feature-text {font-size: 16px !important;}
		.slick-next:before, .slick-prev:before {   height: 50px !important;  width: 50px !important;  }

		
		.stat-item:nth-child(2) .banner_numb:after{content: none;}
		.banner_numb {padding: 10px;}
		.hero-section .btn-common { justify-content: center;}
		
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
		.meeting_img {margin-top: 2rem;}
		.Expect_cards .Channels_card {padding-bottom: 0;}
		.Expect_cards2 .Channels_card {padding: 0;}
		.Expect_cards2 .Channels_card p {margin-bottom: 0;font-size: 18px;}
		
		.solution-category{ display: flex; flex-wrap: wrap;  gap: 20px; margin:0px;}
		.solution-category__list {width: calc(50% - 10px);  max-width: 100%;  margin: 0;   flex: inherit;  text-align: center;}
		/* Third item full width */
		.solution-category__list:nth-child(3){ width: 100%;}		
		.solution-list__item:not(:last-child) {margin-bottom: 0rem;}
		.solution-flow-wrapper {margin-top: 20px;}
		
		
		.Traditional_SEO .card_foot { margin-bottom: 20px;}
		.Links_matters { padding: 15px 15px 35px;}
		.Links_matters .section__head { margin-bottom: 10px;}
		
		.ai-process-dot { width: 50px; height: 50px;}
		.ai-process-item .d-none { display: block !important; margin: 0;}
		.ai-process-dot {top: 93px; }
		.ai-process-item .col-lg-5 { margin: 0;}
		  
		
	}
	@media (max-width:576px){
		
		section.guarantee { padding-bottom: 3.5rem !important;}
		.guarantee .feature-card {border-radius: 10px !important; background-image: none !important; background-color: #000; background: var(--dark-bg); border:1px solid #018cff; padding:1.5rem;}

	}
</style>



<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->


<section class="section hero-section text-white">
	<div class="container container--narrow">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-11 col-xl-9 col-xxl-8 pb-4">
                <div class="banner_inner text-center  pt-0 wow animate__animated animate__fadeIn" data-wow-duration="1s" data-wow-delay="0.2s" style="visibility: visible;">
                    <h1 class="hero-title mb-lg-3">AI SEO Services That Drive Visibility Across <span class="accent text-primary">Search & AI Systems</span> </h1>
					<p style="color: #0085ff;"><b>Get cited, trusted, and surfaced in Google and AI-generated answers.</b></p>
                    <p class="hero-subtitle mt-4 mb-4">viaENS helps brands optimize for both traditional search engines and AI-driven discovery—ensuring your content is ranked, understood, and selected by AI systems. We structure content, authority signals, and entities so your brand appears across SERPs, AI summaries, and conversational search results.</p>
                        <div class="mt-5">
                            <div class="banner-btns d-flex  gap-4 ">
																
								<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mx-auto popupform">
									<span>Get Your AI SEO Strategy</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
								
								
                            </div>
                    </div>
					<div class="d-inline-block banner_rank w-100">					
						 <div class="row g-0 wow animate__animated animate__fadeIn  g-4" data-wow-duration="1s" data-wow-delay="0.2s" style="visibility: visible;">  
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">10K+</div>
									<div class="stat-label">authority signals built</div>								
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">500+</div>
									<div class="stat-label">Campaigns Delivered</div>								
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
									<div class="stat-num">50M</div>
									<div class="stat-label">organic visibility influenced</div>							
								</div>

							</div>
						</div>
					</div>
                </div> 				
            </div> 
        </div>
    </div>
</section>

<section class="section Brand_Service-section" id="Brand_Service">
	<div class="container container--narrow">
		<div class="row">
			<div class="col-12 col-lg-6 col-xl-6">
				<div class="section__head mb-lg-5 mb-4">
					<h2><span class="accent text-primary">What Is AI SEO</span> & <br>How Search Is Evolving</h2>
					<div class="meeting_img d-lg-none d-block">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/viaensMentions_Evolving.webp" alt="Evolving">
				</div>	
					<p class="mb-2">AI SEO (Artificial Intelligence Search Optimization) is the process of optimizing content to appear in both traditional search results and AI-generated answers. Search is no longer just about rankings—it’s about being selected and included in AI-driven responses.</p>
					<p class="mb-2">Users now search conversationally and expect direct answers. Visibility depends on how clearly your content is structured, understood, and prioritized by AI systems. AI SEO improves your chances of being included in those answers.</p>
					<p class="mb-2">Unlike traditional SEO, AI SEO focuses heavily on contextual relevance, entity relationships, structured information, topical authority, and answer-ready formatting. It helps search engines and AI models better interpret your content for featured snippets, AI overviews, voice search, and conversational search experiences.</p>
				</div>
								
				<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
					<span>Get Your AI SEO Strategy</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>

			</div>		
			<div class="col-12 col-lg-6 col-xl-6 d-lg-block d-none">
				<div class="meeting_img">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/viaensMentions_Evolving.webp" alt="Evolving">
				</div>	

			</div>
		</div>
	</div>
</section>


<!-- ═══════════════════════════════════════════════════════
     Why Editorial
════════════════════════════════════════════════════════ -->
<section class="section section-Transparency_modal text-white">
    <div class="container container--narrow">
		<div class="row  justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-md-10 col-xxl-12">
				<div class="section__head text-center">
					<h2>How Search Is Changing</h2>
            	</div>
			</div>
		</div>
		<div class="row g-3">
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Changing_icon_1.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Search has evolved from keywords to direct answers</h4>
						<p>Modern search engines increasingly generate summarized answers instead of only displaying blue links, reducing reliance on traditional 
ranking positions.</p>
					</div>
				</div>
			</div>			
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Changing_icon_2.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Users search conversationally, not just with keywords</h4>
						<p>Queries now resemble natural language questions, making semantic understanding and intent optimization more important than 
exact-match keywords.</p>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Changing_icon_3.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>AI systems generate responses from multiple sources</h4>
						<p>AI-driven search combines information from several authoritative pages, meaning visibility depends on being referenced within trusted answer ecosystems.</p>
						
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Changing_icon_4.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Visibility is shifting from rankings to AI inclusion</h4>
						<p>Brands now compete not only for page-one rankings but also for inclusion inside AI-generated summaries, overviews, and assistant responses.</p>
						
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Changing_icon_5.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Content structure matters more than ever</h4>
						<p>Clear headings, concise explanations, FAQs, schema markup, and scannable formatting improve how AI systems extract and surface information.</p>
					
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="Transparency_card">
					<div class="Transparency-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Changing_icon_6.svg" alt="icon">	
					</div>
					<div class="Transparency-card_content">
						<h4>Authority now includes context and brand signals</h4>
						<p>AI search evaluates topical expertise, consistency across platforms, citations, backlinks, and overall brand trustworthiness — not just keyword relevance.</p>
						
					</div>
				</div>
			</div>				 
		</div>
	</div>
</section>

<section class="section section-Traditional_SEO">
    <div class="container container--narrow">
		<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-xl-12">
				<div class="section__head text-center">
					<h2>Traditional SEO vs AI SEO</h2>
				</div>
			</div>
		</div>
		<div class="Traditional_SEO">
			<div class="row">
				<div class="col-12 col-md-6">
					<div class="Traditional_card" style="border-left: solid 8px #0085ff;">
						<div class="card_head">
							<div class="icon" style="background: #018cff;">
								<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Traditional_SEO_icon_1.svg" alt="icon">
							</div>
							<h4>Traditional SEO</h4>
						</div>
						<div class="card_body">
							<ul class="Traditional_list">
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_blue_1.svg" alt="icon">
									<span>Focuses on ranking in search engine results pages</span></li>
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_blue_1.svg" alt="icon">
									<span>Driven by keywords and backlinks</span></li>
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_blue_1.svg" alt="icon">
									<span>Success = traffic and rankings</span></li>
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_blue_1.svg" alt="icon">
									<span>Optimizes for search engines</span></li>
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_blue_1.svg" alt="icon">
									<span>Click-based discovery</span></li>
							</ul>
						</div>						
					</div>
					<div class="card_foot" style="background: #018cff33;">
						<div class="icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star_SEO_icon_1.svg" alt="icon">
						</div>
						<h4>Traditional SEO helps you rank</h4>
					</div>
				</div>
				<div class="col-12 col-md-6">
					<div class="Traditional_card" style="border-left: solid 8px #7c3aed;">
						<div class="card_head">
							<div class="icon" style="background: #7c3aed;">
								<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Traditional_SEO_icon_2.svg" alt="icon">
							</div>
							<h4>AI SEO</h4>
						</div>
						<div class="card_body">
							<ul class="Traditional_list">
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_purple_1.svg" alt="icon">
									<span>Focuses on being cited in AI-generated answers</span></li>
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_purple_1.svg" alt="icon">
									<span>Driven by context, entities, and authority signals</span></li>
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_purple_1.svg" alt="icon">
									<span>Visibility in AI responses and zero-click answers</span></li>
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_purple_1.svg" alt="icon">
									<span>Optimizes for AI systems + search engines</span></li>
								<li><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/check_purple_1.svg" alt="icon">
									<span>Answer-based discovery</span></li>
							</ul>
						</div>
					</div>
					<div class="card_foot" style="background: #7c3aed33;">
						<div class="icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star_SEO_icon_2.svg" alt="icon">
						</div>
						<h4>AI SEO ensures you are chosen as the answer.</h4>
					</div>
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
					<h2>Why <span class="accent text-primary">AI SEO Matters</span> in the New Search Era</h2>
				</div>
				<div class="meeting_img">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/content_Matters.webp" alt="Matters">					 
				</div>
			</div>			
		</div>		
		<div class="col-12 col-lg-6 col-xl-6">
			<div class="Consultancy_wrapper">
				<p>Ranking alone is no longer enough—brands need to be selected and recommended within AI-driven search experiences.</p>
				<div class="matters_list">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star_SEO_icon_1.svg" alt="icon">
					<p>Why this matters</p>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Rankingmatters_icon_1.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Zero-click search is rising</h4>
						<p>Users get answers directly from AI without visiting websites.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Rankingmatters_icon_2.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Visibility shifts from ranking → recommendation</h4>
						<p>Being cited in AI responses drives higher trust and conversions.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Rankingmatters_icon_3.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Authority signals matter more than ever</h4>
						<p>AI prioritizes credible sources, structured content, and real brand mentions.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Rankingmatters_icon_4.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Traditional SEO alone is no longer enough</h4>
						<p>Top-ranking pages don’t always get featured in AI answers.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Rankingmatters_icon_5.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Content must be built for humans + machines</h4>
						<p>Clear structure, intent alignment, and information depth are critical.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Rankingmatters_icon_6.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Competitive edge in emerging search channels</h4>
						<p>Brands investing early in AI SEO gain disproportionate visibility.</p>
					</div>
				</div>
				
			</div>
			
		</div>
    </div>
	</div>
</section>
<section class="section section-Needs_SEO">
    <div class="container container--narrow">
		<div class="Needs_SEO">
			<div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">	
				<div class="col-12 col-md-6 col-lg-5">
					<div class="Needs_SEO-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Needs_SEO_image.webp" alt="Needs_SEO">	
					</div>
				</div>
				<div class="col-12 col-md-6 col-lg-6 offset-lg-1">
					<div class="Links_matters">
						<div class="section__head">
							<h2>Why Links Are Important <br>for Your AI SEO</h2>
							<p class="mb-3">Links remain one of the strongest authority signals in AI-driven search. High-quality backlinks act as editorial endorsements, helping search engines and AI models determine which content is credible, relevant, and worth ranking or citing.</p>
							<p class="mb-3">They also accelerate discovery and indexing, strengthen topical authority, and improve your chances of appearing in AI-generated answers and summaries.</p>
							<p>In AI SEO, it’s not about volume—<b>it’s about earning contextual links from trusted, relevant sources that reinforce your brand’s authority across the web.</b></p>
						</div>						
						<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
							<span>Get an AI SEO Strategy Audit</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
					</div>					
				</div>
			</div>
		</div>		
	</div>
</section>
<section class="section section-Visibility_Solutions">
    <div class="container container--narrow">
		<div class="row align-items-end wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-md-8 col-xl-7">
				<div class="section__head mb-0">
					<h2>AI Visibility Solutions</h2>
					<p>Build visibility where modern search happens. viaENS helps brands appear across AI-driven search environments through a combination of strategic content placement, contextual backlinks, and brand mentions.</p>
					<p style="color: #0085ff;"><b>AI visibility is built through a combination of content, links, and brand signals—not one tactic.</b></p>
				</div>
			</div>
			<div class="col-12 col-md-4 col-xl-5">				
				
				<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform Visibility_Solutions_btn">
					<span>Get a Custom AI Visibility Plan</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
				
			</div>
		</div>
		<div class="Visibility_Solutions">
			<div class="row g-4">
				<div class="col-12 col-md-6">
					<div class="Visibility_card">
						<div class="Visibility_img">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Visibility_img_icon_1.svg" alt="AI Visibility Solutions">
						</div>					
						<div class="Visibility_content">
							<h4>Guest Posting (GP)</h4>
							<p>Publisher-ready articles placed on authoritative websites to build visibility and trust signals.</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-6">
					<div class="Visibility_card">
						<div class="Visibility_img">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Visibility_img_icon_2.svg" alt="AI Visibility Solutions">
						</div>					
						<div class="Visibility_content">
							<h4>Niche Edits</h4>
							<p>Contextual backlinks inserted into existing, ranking content to accelerate authority flow.</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-4">
					<div class="Visibility_card">
						<div class="Visibility_img">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Visibility_img_icon_3.svg" alt="AI Visibility Solutions">
						</div>					
						<div class="Visibility_content">
							<h4>Brand Mentions</h4>
							<p>Strategic placements across editorial content to strengthen entity recognition and brand recall.</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-4">
					<div class="Visibility_card">
						<div class="Visibility_img">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Visibility_img_icon_4.svg" alt="AI Visibility Solutions">
						</div>					
						<div class="Visibility_content">
							<h4>AI Search Optimization</h4>
							<p>Structured content and semantic positioning to improve AI search visibility.</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-4">
					<div class="Visibility_card">
						<div class="Visibility_img">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Visibility_img_icon_5.svg" alt="AI Visibility Solutions">
						</div>					
						<div class="Visibility_content">
							<h4>Authority Signal Mapping</h4>
							<p>Strengthening topical and entity signals to improve how AI systems understand and rank your brand.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section ai-process-section">
    <div class="container container--narrow">
		<div class="row align-items-end wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12">
				<div class="section__head text-center">
					<h2>Our AI SEO Process</h2>
					<p>A structured approach designed to improve visibility across both search engines and AI-driven discovery platforms.</p>
				</div>
			</div>
		</div>
        <div class="ai-process-wrapper">

            <!-- Item 1 -->
            <div class="ai-process-item active">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <div class="ai-process-card">
							<div class="process_wrap">
								<div class="ai-process-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/SEOProcess_icon_1.svg" alt="SEO Process">
								</div>
								<h4>SEO & AI Audit</h4>
							</div>
                            <p>We Analyze Your Current SEO Performance, Content Structure, And AI Visibility Gaps Across Search And Generative Platforms.</p>
                        </div>
                    </div>
                    <div class="col-lg-2 d-none d-lg-flex justify-content-center">
                        <div class="ai-process-dot"></div>
                    </div>
                    <div class="col-lg-5"></div>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="ai-process-item">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5"></div>
                    <div class="col-lg-2 d-none d-lg-flex justify-content-center">
                        <div class="ai-process-dot"></div>
                    </div>
                    <div class="col-lg-5">
                        <div class="ai-process-card">
							<div class="process_wrap">
								<div class="ai-process-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/SEOProcess_icon_2.svg" alt="SEO Process">
								</div>
								<h4>Intent & Topic Mapping</h4>
							</div>
                            <p>We build keyword clusters, entity mapping, and search intent frameworks to align with how AI systems interpret content.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="ai-process-item">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <div class="ai-process-card">
							<div class="process_wrap">
								<div class="ai-process-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/SEOProcess_icon_3.svg" alt="SEO Process">
								</div>
								<h4>Content Optimization</h4>
							</div>
                            <p>We create and refine content for semantic clarity, structured formatting, and answer-driven visibility.</p>
                        </div>
                    </div>
                    <div class="col-lg-2 d-none d-lg-flex justify-content-center">
                        <div class="ai-process-dot"></div>
                    </div>
                    <div class="col-lg-5"></div>

                </div>
            </div>

            <!-- Item 4 -->
            <div class="ai-process-item">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5"></div>
                    <div class="col-lg-2 d-none d-lg-flex justify-content-center">
                        <div class="ai-process-dot"></div>
                    </div>
                    <div class="col-lg-5">
                        <div class="ai-process-card">
							<div class="process_wrap">
								<div class="ai-process-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/SEOProcess_icon_4.svg" alt="SEO Process">
								</div>
								<h4>Technical & Schema Implementation</h4>
							</div>
                            <p>We optimize site structure, internal linking, and schema markup to improve crawlability and machine understanding.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Item 5 -->
            <div class="ai-process-item">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <div class="ai-process-card">
							<div class="process_wrap">
								<div class="ai-process-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/SEOProcess_icon_5.svg" alt="SEO Process">
								</div>
								<h4>Authority & Entity Building</h4>
							</div>
                            <p>We strengthen off-page signals through digital PR, mentions, and backlinks to improve trust and citation potential.</p>
                        </div>
                    </div>
                    <div class="col-lg-2 d-none d-lg-flex justify-content-center">
                        <div class="ai-process-dot"></div>
                    </div>
                    <div class="col-lg-5"></div>
                </div>
            </div>

            <!-- Item 6 -->
            <div class="ai-process-item">
                <div class="row align-items-center g-4">

                    <div class="col-lg-5"></div>

                    <div class="col-lg-2 d-none d-lg-flex justify-content-center">
                        <div class="ai-process-dot"></div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ai-process-card">
							<div class="process_wrap">
								<div class="ai-process-icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/SEOProcess_icon_6.svg" alt="SEO Process">
								</div>
								<h4>Monitoring & Optimization</h4>
							</div>
                            <p>We track rankings, AI visibility, and performance signals, continuously refining strategy for sustained growth.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>



<section class="section section-industry_Service">
    <div class="container container--narrow">
		<div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-md-8 col-xl-6">
				<div class="section__head">
					<h2>Who Needs AI SEO?</h2>
					<p>AI SEO is built for brands that want to be recommended, cited, and surfaced by AI-driven search experiences, not just ranked in traditional results.</p>
				</div>
			</div>
		</div>
		<div class="row g-3">
			<div class="col-12 col-lg-4">
				<div class="industry_card">
					<div class="industry_img">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/AISEO_industry_image_1.webp" alt="industry">
					</div>					
					<div class="industry_content">
						<h4><b>Brands targeting AI visibility</b> (ChatGPT, Google SGE, AI assistants)</h4>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="industry_card">
					<div class="industry_img">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/AISEO_industry_image_2.webp" alt="industry">
					</div>					
					<div class="industry_content">
						<h4><b>SaaS & tech companies</b> competing in high-intent search categories</h4>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="industry_card">
					<div class="industry_img">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/AISEO_industry_image_3.webp" alt="industry">
					</div>					
					<div class="industry_content">
						<h4><b>Finance, crypto & regulated industries</b> where trust and authority matter</h4>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="industry_card">
					<div class="industry_img">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/AISEO_industry_image_4.webp" alt="industry">
					</div>					
					<div class="industry_content">
						<h4><b>Content-heavy websites</b> looking to improve discoverability in AI answers</h4>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="industry_card">
					<div class="industry_img">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/AISEO_industry_image_5.webp" alt="industry">
					</div>					
					<div class="industry_content">
						<h4><b>Agencies & growth teams</b> scaling authority across new search channels</h4>
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="industry_card">
					<div class="industry_img">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/AISEO_industry_image_6.webp" alt="industry">
					</div>					
					<div class="industry_content">
						<h4><b>Businesses investing in future search trends</b> not just current rankings</h4>
					</div>
				</div>
			</div>
				
		</div>
			
		
			 
	</div>
</section>


<section class="section see_industry">
	<div class="container container--narrow">
		<div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-lg-8 col-12">
				<!-- Heading -->
				<div class="section__head">
					<h2 class="fw-bold mb-lg-3">
						See Industries <span class="text-primary">We Serve </span> </h2>  
					<p>viaENS delivers editorial link building services across high-competition and regulated industries where authority, compliance, and trust are critical for SEO success.</p>                      
				</div>
			</div>
		</div>
		<div class="row g-4">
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


<section class="guarantee section blue-background text-white">
    <div class="container container--narrow">
            <div class="row mb-2 mb-lg-5">
                <div class="col-12 col-lg-8 col-xxl-7 mx-auto  text-center section__head mb-1">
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
<section class="section faq-section text-white">
	<div class="container container--narrow">
		<div class="row g-0 g-lg-5 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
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
						What is AI SEO and how does it work?
						<span class="faq-icon">+</span>
					</div>
					<div class="faq-answer">AI SEO is the process of optimizing content for AI-driven search systems that prioritize intent, context, and authority. It combines structured content, semantic relevance, and data insights to improve visibility across modern search results.</div>
				</div>

				<div class="faq-item">
					<div class="faq-question" onclick="toggleFaq(this)">
						How is AI SEO different from traditional SEO?
						<span class="faq-icon">+</span>
					</div>
					<div class="faq-answer">Traditional SEO focuses on keywords and backlinks, while AI SEO emphasizes search intent, topic depth, and content structure to align with AI-powered ranking systems.</div>
				</div>

				<div class="faq-item">
					<div class="faq-question" onclick="toggleFaq(this)">
						Does AI SEO improve Google rankings in 2026?
						<span class="faq-icon">+</span>
					</div>
					<div class="faq-answer">Yes. AI SEO helps improve rankings by aligning content with how modern search engines interpret intent, relevance, and authority—especially for competitive and high-CPC queries.</div>
				</div>

				<div class="faq-item">
					<div class="faq-question" onclick="toggleFaq(this)">
						What types of businesses need AI SEO services?
						<span class="faq-icon">+</span>
					</div>
					<div class="faq-answer">AI SEO is ideal for SaaS, finance, iGaming, crypto, VPN, and other competitive industries where visibility depends on strong content structure and topical authority.</div>
				</div>

				<div class="faq-item">
					<div class="faq-question" onclick="toggleFaq(this)">
						Do you use AI to write content?
						<span class="faq-icon">+</span>
					</div>
					<div class="faq-answer">No. AI supports research and analysis, but all final content is human-written to ensure accuracy, compliance, and editorial quality.</div>
				</div>

				<div class="faq-item">
					<div class="faq-question" onclick="toggleFaq(this)">
						How long does it take to see results from AI SEO?
						<span class="faq-icon">+</span>
					</div>
					<div class="faq-answer">Initial improvements can be seen in 4–8 weeks, with stronger ranking and traffic gains building over 2–3 months depending on competition and site authority.</div>
				</div>

				<div class="faq-item">
					<div class="faq-question" onclick="toggleFaq(this)">
						Can AI SEO be combined with link building?
						<span class="faq-icon">+</span>
					</div>
					<div class="faq-answer">Yes. AI SEO works best when combined with authority link building and digital PR to strengthen both content relevance and domain authority.</div>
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
<section class="section blog">
	<div class="container container--narrow">
		<div class="section__head">
			<h2>Resources</h2>
		</div>
		<div class="d-none d-lg-block">				


			<div class="row g-4">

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

					<div class="px-2 mb-2">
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
<section class="section donot_sell ">
	<div class="container container--narrow">
		<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12">
				<div class="text-center build_box">
					<div class="row">
						<div class="col-12 col-xl-12 col-xxl-9 mx-auto ">
							<div class="section__head text-white mb-5">
								<h2>Get Your AI SEO Strategy</h2>
								<p class="m-4" style="opacity: 0.6;">Receive a tailored roadmap within 24 business hours.</p>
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
<!-- ═══════════════════════════════════════════════════════
     FAQ
════════════════════════════════════════════════════════ -->

	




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
<script>
function toggleIndustry(element){

	let card = element.parentElement;

	card.classList.toggle("active");

}
	function toggleIndustry(element){

	let currentCard = element.parentElement;

	// Close all cards except current
	document.querySelectorAll(".industry_card").forEach(function(card){

		if(card !== currentCard){
			card.classList.remove("active");
		}

	});

	// Toggle current card
	currentCard.classList.toggle("active");

}
</script>
<script>
	document.addEventListener("DOMContentLoaded", function () {
		const processWrapper = document.querySelector(".ai-process-wrapper");
		const progressLine = document.createElement("div");
		progressLine.classList.add("ai-process-progress");
		processWrapper.appendChild(progressLine);
		const processItems = document.querySelectorAll(".ai-process-item");
		function updateProcessTimeline() {
			const wrapperTop = processWrapper.offsetTop;
			const wrapperHeight = processWrapper.offsetHeight;
			const scrollTop = window.scrollY;
			const screenHeight = window.innerHeight;

			let progress = ((scrollTop + screenHeight / 2) - wrapperTop) / wrapperHeight;

			progress = Math.max(0, Math.min(progress, 1));

			progressLine.style.height = (progress * (wrapperHeight - 220)) + "px";

			processItems.forEach((item) => {

				const dotPosition = item.getBoundingClientRect().top;

				if (dotPosition < screenHeight * 0.55) {
					item.classList.add("active");
				} else {
					item.classList.remove("active");
				}

			});
		}

		updateProcessTimeline();

		window.addEventListener("scroll", updateProcessTimeline);

	});

</script>