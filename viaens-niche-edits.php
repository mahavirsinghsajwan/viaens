<?php
/**
 * Template Name: Viaens Niche Edits
 *
 */
?>

<?php get_header('viaens'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
	/*-- banner -sect ---*/
	.hero-section { background: #00000c;}
	.hero-section .title-bg {padding: 10px 24px; border-radius: 10px;background-color: rgba(0, 133, 255, 0.8);}
	section.section.hero-section { padding-bottom: 3rem;}
	.hero-section h5 { margin-top: 6rem;}
	.hero-section h4.hero-subtitle { padding: 1rem 0;}
	/* ── counter ── */
	.stat-num {line-height: 1; font-size: clamp(28px, 3vw, 44px);} 
	.stat-label {font-size: 16px; color: #b3b3b3;  margin-top: 7px;}
	/* .stat-item { text-align: center; border-right: 1px solid #2c2c2c;}
	.stat-item:last-child {  border-right: none;} */
	.hero-section .hero-subtitle p{color: #ffffffe6;}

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

	
	.gurantee {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/penny.webp") !important;  background-size: cover !important; background-position: center center !important;
	}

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
	.see_industry {background: #DFF0FF;}
	.why-card {position: relative;border: 1px solid rgba(233, 235, 241, 1);background: rgba(255, 255, 255, 1);border-radius: 12px;padding: 1.5rem;}	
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
	.Consultancy-section {background: #000000; color: #fff;}

	.Consultancy-card {border:solid 1px rgba(255, 255, 255, 0.1); background-color: rgba(255, 255, 255, 0.05); padding:calc(1rem + 0.5vw); border-radius:20px;}
	.Consultancy-card:not(:last-child) {margin-bottom:1.3rem;}
	.Consultancy-icon-wrap {margin-bottom:1rem; background: #018cff;color: #fff;display: inline-flex;border-radius: 5px;align-items: center;justify-content: center;font-size: 20px;width: 40px;height: 40px;}
	.Consultancy-card p {margin-bottom:0; font-weight:400;color: #ffffffcc;}
	
	.Transparency_card {border-radius:20px; border:solid 0.7px rgba(255, 255, 255, 0.1); background-color:rgba(255, 255, 255, 0.05); height:100%; padding:calc(1rem + 0.3vw);}
	.Transparency-icon-wrap {margin-bottom:calc(1rem + 0.5vw);}
	.Transparency-card_content p {font-size:18px; color:#ffffffcc;}
	.quality_list {border-radius:20px; border:solid 1px rgba(255, 255, 255, 0.1); background-color:rgba(255, 255, 255, 0.05); display:flex; justify-content:center; align-items:center; margin-top:calc(2rem + 2vw); column-gap:1rem; padding:calc(0.5rem + 0.5vw) calc(1rem + 0.11vw); width:max-content; margin-left:auto; margin-right:auto;}
	.quality_list p {margin-bottom:0;}
	.seo-process-section {background:#dff0ff; position:relative;}
	.timeline-wrapper {position:relative;}
    
	
	
	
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
/* 	h1.hero-title{font-weight: 300;}	
	h1.hero-title span{font-weight: 600;} */
	.hero-section .hero-subtitle{font-weight: #ffffffe6;}
	.section__IsFor {background:#00040c; color:#fff;}
	.Tools_card {border-radius:20px; box-shadow:8px 7px 0 0 rgba(0, 0, 0, 0.08); border:solid 1px rgba(255, 255, 255, 0.1); background-color:rgba(255, 255, 255, 0.05); padding:calc(1rem + 0.35vw); height:100%;}
	.Tools_icon {display:inline-flex; width:40px; height:40px; justify-content:center; align-items:center; border-radius:6px; margin-bottom:calc(1rem + 1vw);background: #018cff;}
	.Tools_card h3 {font-size:24px;}
	.Tools_card p {font-size:18px; color:#ffffffcc;margin-bottom: 0;}
	.case-study-slider {overflow:visible; padding-bottom:calc(3rem + 3vw);}
	.case-study-slider .swiper-button-prev, .case-study-slider .swiper-button-next {width:calc(2rem + 1vw); height:calc(2rem + 1vw);}
	.case-study-slider .swiper-button-prev {right:8rem; position:absolute; left:unset; bottom:calc(-0.5rem - 0.5vw); top:auto;}
	.case-study-slider .swiper-button-next {right:3rem; position:absolute; left:unset; bottom:calc(-0.5rem - 0.5vw); top:auto;}
	.case-study-slider .swiper-button-next:after, .case-study-slider .swiper-button-prev:after {content:none;}
	span.step_count {font-size:20px; color:#018cff; display:block; margin-bottom:0.8rem;}
	.time_content h3 {font-size:24px; margin-bottom:1.5rem;}
	.cervice_content p {font-size:20px; color:#272727; margin-top:1rem; min-height:100px;}
	.card.slide_card {border:0; margin:0 15px;}
	.section--caseslider {overflow:hidden;}
	
	.work_cols { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/work_cols_bg.webp") !important;  background-size: cover !important;
		background-position: center center;padding: calc(1.2rem + 1vw) calc(2rem + 1.3vw);border-radius: 20px;}	

	.Isprocess_card {
    border: solid 1px rgba(0, 0, 0, 0.1);
    padding: calc(1rem + 0.7vw) calc(1rem + 0.1vw);
    border-radius: 20px;
    height: 100%;
    padding-bottom: calc(3rem + 3vw);position: relative;    overflow: hidden;z-index: 1;
}
	.Isprocess_content p {
    margin-bottom: 0;
}
	.Isprocess_content h3 {
   font-size: 24px;
}
	.Isprocess_card:after {
		content:"";
		position: absolute;
		    right: -10px;
    bottom: -5px;
		width:218px;
		height:125px;
		background-size: contain;
		background-repeat: no-repeat;
		background-position: right;
		z-index:-1;
	}
		
	.Isprocess1{background-image: linear-gradient(to left, #cee8ff, #f4faff 0%);}
	.Isprocess2{background-image: linear-gradient(to left, #f0fcff, #f2fdff 0%);}
	.Isprocess3{background-image: linear-gradient(to left, #f3eaff, #f9f3ff 0%);}
	.Isprocess4{background-image: linear-gradient(to left, #c8fff3, #f9fffe 0%);}
	.Isprocess5{background-image: linear-gradient(to left, #e3dcd5, #fffbf6 0%);}
	.Isprocess6{background-image: linear-gradient(to left, #ffe7ee, #fef4f7 0%);}
		
 	.Isprocess1:after{background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/count_cols_bg1.svg')}
	.Isprocess2:after{background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/count_cols_bg2.svg')}
	.Isprocess3:after{background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/count_cols_bg3.svg')}
	.Isprocess4:after{background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/count_cols_bg4.svg')}
	.Isprocess5:after{background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/count_cols_bg5.svg')}
	.Isprocess6:after{background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/count_cols_bg6.svg')}
	
/* 	.Isprocess1:after{content:"01"; color:#bddfff;}
	.Isprocess2:after{content:"02"; color:#b9ebf6;}
	.Isprocess3:after{content:"03"; color:#e5c7ff;}
	.Isprocess4:after{content:"04"; color:#10f4a0;}
	.Isprocess5:after{content:"05"; color:#d99758;}
	.Isprocess6:after{content:"06"; color:#ffd4df;} */
	
	.CTA_strategy_inner{background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/viaens/CTA_strategy_innerbg.webp');background-repeat: no-repeat; background-size: cover;background-position: top;color: #fff; padding: calc(2rem + 2vw) calc(1rem + 1vw);border-radius: 25px;}
	
	@media (min-width: 768px) {
		.Delivered_head {  width: calc(100% - 350px);    }		
	}
	@media (min-width: 992px) {
		.faq-sidebar-card { position: sticky;  top: 93px; }
		.do-card p { min-height: 120px;}
		.position_sticky {position: sticky;top: 100px;}
	}

	@media (min-width:1200px){			
		.timeline-section{position:relative;height:350vh; padding-bottom: 0px;}
		.timeline-sticky{
			position:sticky;top:150px;min-height:70vh;box-sizing:border-box;
			overflow:hidden;display:flex;flex-direction:column;justify-content:flex-start;
			padding-bottom:clamp(0.5rem, 1.5vh, 1.25rem);
		}
		.timeline-section .timeline-sticky > .container{margin-bottom:0;}
		.timeline-section .section__head p{margin-bottom:0;line-height:1.45;}
		.timeline-scroll-area{flex:1;display:flex;align-items:center;min-height:0;overflow:hidden;}
		.timeline-wrapper{display:flex;gap:40px;padding-inline:calc((100vw - 1400px) / 2);will-change:transform;}
		.timeline-card{width:420px;height:min(500px, calc(300vh - 220px));flex-shrink:0;display:flex;flex-direction:column;justify-content:center;transition:0.4s;}
		.timeline-card:hover{transform:translateY(-10px);}
		.timeline-card .number{width:80px;height:80px;border-radius:50%;background:#0d6efd;color:#fff;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;margin-bottom:30px;}	
		.section--solutions .desk-block {position: sticky;top: 100px;}


	}
	
	@media (min-width:1400px){
		.Expect_cards2 > p {max-width: 60%;}
/* 		.hero-section .hero-subtitle {max-width: 80%;margin: 0 auto;} */
		h1.hero-title { font-size: clamp(32px, calc(2.1rem + 1vw), 62px) !important;}
		.high {max-width: 53%; margin-left: auto; margin-right: auto;}
	}
	
	@media (max-width:1499px){
		.Tools_card p {font-size: 16px;}
		.cervice_content p {font-size: 18px;}
		.banner_numb {padding-right: 1rem;}
		.banner_numb:after {right: 0;}
	}
	@media (max-width:1399px){
		.Tools_card h3 {font-size: 20px;}
		.time_content h3 {font-size: 22px;}
		.Transparency-card_content p {font-size: 16px;margin-bottom: 0;}
		.solution-list__item p {font-size: 18px;}
		.solution-category__list p {margin-bottom: 0;}
	}
	@media (max-width:1299px){
		.Transparency-card_content h4 {font-size: 20px;}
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
		
		.timeline-header h4 {font-size:22px;}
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
		
		
		.case-study-slider .swiper-button-prev {right: 4rem;position: absolute;left: unset;top: unset;}
		.case-study-slider .swiper-button-next {right: 0;}
		.banner_numb:after {right: 0px;}
		  .Isprocess_card:after {width: 140px;height: 82px;}
		.work_cols {padding: calc(1.2rem + 1vw) calc(1rem + 0.3vw);}
		.work_cols .btn-common .button-icon-container {display: none;}
		.work_cols .btn-common-primary {margin-bottom: 1rem;}
		.work_cols.work_cols2 .row{flex-direction: column-reverse;}
		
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
        <div class="row justify-content-center">
            <div class="col-12 col-lg-11 col-xl-9 col-xxl-8 pb-4">
                <div class="banner_inner text-center  pt-0 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                    <h1 class="hero-title mb-lg-3"><span class="accent text-primary">Get Mentioned</span> in Authoritative Pages and Indexed Articles</h1>
                    <p class="hero-subtitle mt-4 mb-4">Secure placements in indexed, high-authority pages that drive rankings, trust, and organic growth.viaENS is an SEO-focused Digital PR & Authority Link Building agency earning placements in high-traffic publications across regulated industries.We don’t build links we secure editorial mentions search engines already trust.</p>
                        <div class="mt-5">
                            <div class="banner-btns d-flex  gap-4 ">
								
								<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mx-auto popupform">
									<span>Get High-Authority Niche Edits</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
                            </div>
                    </div>
					<div class="d-inline-block banner_rank w-100">					
						 <div class="row g-0 wow animate__animated animate__fadeIn  g-4"  data-wow-duration="1s"  data-wow-delay="0.2s">  
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">10,000+</div>
									<div class="stat-label">editorial links secured</div>								
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">500 +</div>
									<div class="stat-label">campaigns delivered</div>								
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">100+</div>
								<div class="stat-label">industries served</div>							
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">50M+</div>
									<div class="stat-label">organic visits influenced</div>							
								</div>

							</div>
						</div>
					</div>
                </div> 				
            </div> 
        </div>
    </div>
</section>
<section class="section section--work">
	<div class="container container--narrow">
		<div class="row">
			<div class="col-12 col-md-8 col-xl-7">
				<div class="section__head">
					<h2>What Are Niche Edits & How Do <span class="accent text-primary">They Work?</span></h2>
					<p>Niche edits are contextual backlinks placed within existing, already indexed articles on relevant, high-authority websites. Instead of publishing new content, your link is inserted into pages that already have search rankings, authority, and organic traffic.</p>
				</div>
			</div>
		</div>
		<div class="work_cols">
			<div class="row align-items-center">
				<div class="col-12 col-md-6">
					<div class="section__head">
						<h3>How It Works</h3>
						<p>We identify relevant, indexed pages in your niche, evaluate their authority and traffic quality, and place your link naturally within the content. Once updated, the page is re-indexed by search engines, passing authority to your target URL.</p>
					</div>
					
					
					<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
						<span>Get Your Geo-Targeted Campaign Plan</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
					
					
					
				</div>
				<div class="col-12 col-md-6 col-xl-5 offset-xl-1">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/traffic_quality1.webp" alt="traffic quality">
				</div>
			</div>
		</div>
		<div class="work_cols work_cols2 mt-5">
			<div class="row align-items-center">
 				<div class="col-12 col-md-6 col-xl-5">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/traffic_quality2.webp" alt="traffic quality">					
				</div>
				<div class="col-12 col-md-6 5 offset-xl-1">
					<div class="section__head">
						<h3>Why It Works</h3>
						<p>Niche edits leverage existing SEO authority, making them faster and more efficient than new content-based links. They help improve rankings, strengthen topical relevance, and support long-term organic growth.</p>
					</div>					
					
					<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
						<span>Get Your Geo-Targeted Campaign Plan</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
					
					
					
				</div>
			</div>
		</div>
	</div>
</section>




<section class="section section__IsFor">
    <div class="container container--narrow">
		<div class="row  justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-md-10 col-xxl-7">
				<div class="section__head text-center">
					<h2>Why Niche Edits?</h2>
					<p>Niche edits (link insertions) are a faster and more efficient way to build authority backlinks by placing your link inside already indexed, ranking content on trusted websites.</p>
            	</div>
			</div>
		</div>
		<div class="row g-3 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12 col-md-4">
				<div class="Tools_card">
					<div class="Tools_icon">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Edits_icon_1.svg" alt="icon">
					</div>
					<div class="Tools_content">
						<h3>Time Saving</h3>
						<p>No need to wait for new content to be published and ranked—links are placed directly into existing indexed pages.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Tools_card">
					<div class="Tools_icon">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Edits_icon_2.svg" alt="icon">
					</div>
					<div class="Tools_content">
						<h3>Mentioned in Authority Pages</h3>
						<p>Your brand gets featured inside already established, high-authority articles that search engines trust.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Tools_card">
					<div class="Tools_icon">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Edits_icon_3.svg" alt="icon">
					</div>
					<div class="Tools_content">
						<h3>Indexed Article Mentions</h3>
						<p>Links are placed within pages that are already indexed in Google, ensuring faster discovery and authority flow.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Tools_card">
					<div class="Tools_icon">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Edits_icon_4.svg" alt="icon">
					</div>
					<div class="Tools_content">
						<h3>Faster Results vs Guest Posts</h3>
						<p>Compared to guest posts that require creation, approval, and indexing time, niche edits deliver quicker SEO impact.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Tools_card">
					<div class="Tools_icon">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Edits_icon_5.svg" alt="icon">
					</div>
					<div class="Tools_content">
						<h3>Relevance & contextual placement</h3>
						<p>Links are inserted naturally within relevant content, improving topical authority and ranking signals.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Tools_card">
					<div class="Tools_icon">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Edits_icon_6.svg" alt="icon">
					</div>
					<div class="Tools_content">
						<h3>Scalable Authority Building</h3>
						<p>Allows consistent acquisition of editorial backlinks across multiple high-quality domains without relying on new content creation cycles.</p>
					</div>					
				</div>
			</div>
		</div>
	</div>
</section>
<section class="section section__Isprocess">
    <div class="container container--narrow">
		<div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">			
			<div class="col-12 col-md-10 col-xxl-7">
				<div class="section__head">
					<h2>Our Process</h2>
					<p>A structured, transparent workflow designed to secure high-authority, contextual backlinks that deliver measurable SEO impact.</p>
            	</div>
			</div>
		</div>
		<div class="row g-3 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12 col-md-4">
				<div class="Isprocess_card Isprocess1 ">
					<div class="Isprocess_content">
						<h3>SEO Authority Audit</h3>
						<p>We analyze your backlink profile, competitors, and ranking gaps to identify opportunities for authority growth.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Isprocess_card Isprocess2">
					<div class="Isprocess_content">
						<h3>Strategy & Publisher Selection</h3>
						<p>We define your link acquisition strategy, including target niches, geographies, and vetted publisher opportunities aligned with your goals.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Isprocess_card Isprocess3">
					<div class="Isprocess_content">
						<h3>Outreach & Placement Acquisition</h3>
						<p>Our team conducts direct outreach and secures contextual backlinks within existing, indexed, high-authority content.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Isprocess_card Isprocess4">
					<div class="Isprocess_content">
						<h3>QA & Link Verification</h3>
						<p>Every placement is manually reviewed for live status, indexation, domain authority, anchor accuracy, and relevance.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Isprocess_card Isprocess5">
					<div class="Isprocess_content">
						<h3>Reporting & Performance Tracking</h3>
						<p>You receive transparent reports with live links, key metrics, and performance insights to track authority growth and ranking impact.</p>
					</div>					
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="Isprocess_card Isprocess6">
					<div class="Isprocess_content">
						<h3>Continuous Optimization & Scaling</h3>
						<p>We continuously refine targeting and outreach based on performance data to scale link acquisition and improve long-term SEO outcomes.</p>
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
					<h2>Who Needs Niche Edits?</h2>
					<p>Niche edits are built for brands that need faster authority growth by leveraging existing, indexed content rather than starting from scratch.
They are most effective for businesses operating in competitive and regulated industries where ranking improvements depend on strong backlink authority and topical relevance.</p>
				</div>
				<div class="meeting_img">
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Needs_Niche_Edits.webp" alt="Needs Niche Edits">					 
				</div>
			</div>			
		</div>		
		<div class="col-12 col-lg-6 col-xl-6">
			<div class="Consultancy_wrapper">				
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/NEdits_icon_1.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>iGaming & Betting Brands</h4>
						<p>Operators, affiliates, and platforms competing in high-CPC search markets where authority-driven rankings are critical.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/NEdits_icon_2.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Finance & Fintech Companies</h4>
						<p>Trading platforms, brokers, investment tools, and financial services targeting competitive SERPs.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/NEdits_icon_3.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Crypto & Web3 Projects</h4>
						<p>Exchanges, wallets, and blockchain platforms needing trusted editorial signals to improve visibility.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/NEdits_icon_4.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>VPN & Cybersecurity Brands</h4>
						<p>Companies competing in global search markets where authority and trust directly impact rankings.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/NEdits_icon_5.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>CBD, Health & Regulated Products</h4>
						<p>Brands requiring compliant, editorial-style backlinks to build credibility and organic reach.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/NEdits_icon_6.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>SaaS & Technology Companies</h4>
						<p>B2B and product-led companies looking to strengthen domain authority and scale organic acquisition.</p>
					</div>
				</div>
				<div class="Consultancy-card">
					<div class="Consultancy-icon-wrap">
						<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/NEdits_icon_7.svg" alt="icon">	
					</div>
					<div class="Consultancy-card_content">
						<h4>Affiliate & Digital Publishers</h4>
						<p>Sites focused on scaling rankings through contextual, high-authority link placement</p>
					</div>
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


		<div class="row g-4  ">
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
<section class="section CTA_strategy">
	<div class="container container--narrow">
		<div class="CTA_strategy_inner">
			<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
				<div class="col-12 col-lg-8 col-xl-7">
					<!-- Heading -->
					<div class="section__head text-center">
						<h2>Get a custom placement strategy with in <span class="text-primary">24 business hours</span></h2>            
					</div>					
					<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mx-auto popupform">
						<span>Get High-Authority Niche Edits</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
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
					What are niche edits in SEO?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Niche edits are contextual backlinks placed within existing, indexed articles on relevant websites. These links are added to content that already has authority, rankings, and organic traffic, helping pass stronger SEO signals to your target pages.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					How are niche edits different from guest posts?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Guest posts involve publishing new articles, while niche edits insert links into already ranking content. This allows niche edits to leverage existing authority and often deliver faster SEO impact.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Are niche edits safe for SEO?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Yes—when executed with quality control. We place links only on real, relevant websites with organic traffic and strong editorial standards. No PBNs, link farms, or low-quality placements are used.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					How do you select websites for niche edits?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Each website is evaluated based on domain authority, organic traffic, indexing status, and topical relevance. Only sites that meet strict quality benchmarks are considered for placement.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					How long does it take to see results from niche edits?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Most placements go live within 7–14 days. Ranking improvements and authority signals typically become visible within 4–8 weeks, depending on your competition and current domain strength.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Do I get to approve placements before they go live?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Yes. You review and approve all target websites before outreach begins. No placements are made without your confirmation.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Will the links stay live permanently?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">We work with trusted publishers to ensure stability. If a link is removed within the agreed protection period, it is replaced or credited as per campaign terms.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					What kind of anchor text strategy do you use?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">We follow a balanced anchor strategy using branded, partial match, and natural anchors to maintain a safe and effective backlink profile.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Which industries benefit most from niche edits?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Niche edits are highly effective in competitive industries such as iGaming, finance, crypto, VPN, SaaS, and CBD, where leveraging existing authority is critical for ranking growth.</div>
			</div>

			<div class="faq-item">
				<div class="faq-question" onclick="toggleFaq(this)">
					Can niche edits be combined with other SEO strategies?
					<span class="faq-icon">+</span>
				</div>
				<div class="faq-answer">Yes. Niche edits work best alongside authority link building, digital PR, and content-driven SEO strategies to build a strong and sustainable backlink profile.</div>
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
<?php get_footer('viaens'); ?>
<!-- circle slider -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
	var swiper = new Swiper(".swiper--services", {   
		slidesPerView: 2.55,
		spaceBetween: 0, 
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
		pagination: {
			el: ".swiper-pagination",
			clickable: true,
		},
		breakpoints: {
			0: {  
				slidesPerView: 1,
				spaceBetween: 30,
			},
			768: {
				slidesPerView: 2,
			},
			1280: {
				slidesPerView: 3.15,
			}
		}
	});
</script>
<script>

function horizontalScroll(){

    const $section = $('.timeline-section');
    const $wrapper = $('.timeline-wrapper');

    const scrollTop = $(window).scrollTop();

    const sectionTop = $section.offset().top;

    const sectionHeight = $section.outerHeight();

    const windowHeight = $(window).height();

    const maxScroll = sectionHeight - windowHeight;

    const scrollDistance = scrollTop - sectionTop;

    const totalMove =
        $wrapper[0].scrollWidth - window.innerWidth;

    if(
        scrollTop >= sectionTop &&
        scrollTop <= sectionTop + maxScroll
    ){

        const progress = scrollDistance / maxScroll;

        const moveX = progress * totalMove;

        $wrapper.css(
            'transform',
            `translateX(-${moveX}px)`
        );

    }

}

$(window).on('scroll resize', horizontalScroll);

horizontalScroll();

</script>