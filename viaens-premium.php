<?php
/**
 * Template Name: Viaens Premium Media Page 
 *
 */
?>

<?php get_header('viaens'); ?>
<style>  
html { scroll-behavior: smooth;}
/*---------bannner sec -----*/
.hero-section {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_hero.webp") !important;  background-size: cover !important;  background-position: center center !important;  padding-bottom: 30px; margin-top: clamp(10px, 4vw, 80px);}	
.btn-nobg {background:transparent !important; box-shadow:none !important;}
h1.hero-title { font-size: clamp(30px, 1rem + 2vw, 62px);}	
.hero-section h4 {font-size: clamp(18px, 1rem + 1vw, 24px);	 margin: 1.2rem 0;}
.stat-num {  font-size: clamp(22px, 2.5vw, 47px); font-weight: 700;}	
.trusted h5 { font-size: clamp(13px, 0.75rem + 0.3vw, 18px); font-weight:400;}
.banner-btn {margin-top: calc(1rem + 2.3vw);}	
.banner_stats {margin-top: calc(1rem + 3.2vw); margin-bottom: calc(1rem + 3.2vw);}
.stats_num_box { border-right: 1.18px solid #2c2c2c; margin-right: calc(1rem + 1vw);}
.stat-label {color: #b3b3b3; font-weight: 500; font-size: clamp(13px, 0.5rem + 0.5vw, 21px);}
span.plus.week {font-size: clamp(16px, 1rem + 1vw, 21px);}	
.no-border {border:none;}
	
/* ── why_premium ── */
.why_premium {background-image: linear-gradient(to bottom, #ddeaf5 0%, #fff); overflow: hidden; padding-bottom: calc(4rem + 2vw);}	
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
	.logo-scroll-track.reverse-track:hover {
    animation-play-state: paused;
}
.logo-scroll-track.reverse-track {display:flex; gap:0; animation:scrollLogosreverse 50s linear infinite; width:max-content;}

@keyframes scrollLogosreverse {
    from {transform:translateX(-50%);}
    to {transform:translateX(0);}
}
.logo-pill {width: 180px; margin-right: 12px; letter-spacing: .5px; display: flex; flex-direction: column; justify-content: center; align-items: center;
gap: 8px; padding: 10px 27px; border-radius: 12px; box-shadow: 0 4px 4px 0 rgba(190, 190, 190, 0.25);  border: solid 0.9px #f5f5f5;;  background-color: #fff;   margin-top: 10px; margin-bottom: 10px;}

.premium_slider_wrap {  width: 128%;  margin-top: calc(1.5rem + 0.3vw); padding-bottom: calc(1rem + 0.6vw);}
.premium_card {border-radius: 10px;box-shadow: 0 14px 24px 0 rgba(0, 0, 0, 0.08); background-color: #fff;  height: 100%; padding: calc(1rem + 0.4vw);  }
.premium_slider .slick-track{ display: flex;}
.premium_slider .slick-slide{ height: inherit ; }
.premium_slide{ height: auto; width: 100%;}
.premium_slider .slick-slide {  padding: 0 15px;}	
.premium_slider .slick-list {  margin: 0 -15px; padding: 30px 0;}
.premium_card h4 {font-size: clamp(20px, 2.2vw, 24px); font-weight:bold;}
.premium_card .card_icon { margin-bottom: 1.5rem; width: 80px;height: 80px; -webkit-backdrop-filter: blur(32px);  backdrop-filter: blur(32px);
    box-shadow: inset -1.1px 1.1px 1.1px 0 rgba(255, 255, 255, 0.38), inset 1.1px -1.1px 1.1px 0 rgba(39, 39, 39, 0.38);  background-color: #0085ff; display: flex; align-items: center;
    justify-content: center; border-radius: 50%;}	
.premium_card p { color: rgba(0, 0, 0, 0.8); margin-bottom:0px;}
.premium_slider .slick-prev:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_slider_left.webp") !important;  content: "";
    height: 66px; width: 66px; display: inline-block; background-size: cover !important;}	
.premium_slider .slick-next:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_slider_right.webp") !important;
    content: ""; height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}	
.premium_slider .slick-prev {left: 70%; transform: translateX(-60px) !important; bottom: -40px; top: inherit;}	
.premium_slider .slick-next { left: 71%; transform: translateX(10px) !important; bottom: -40px;  top: inherit;}

/*---- placement section -- */
.place_icon {width: 40px; height: 40px;  border-radius: 6px; background-color: #018cff; display: flex; align-items: center;  justify-content: center; margin-bottom: calc(1rem + 0.3vw);}	
.place_card { border-radius: 20px; border: solid 0.7px rgba(255, 255, 255, 0.1);  background-color: rgba(255, 255, 255, 0.05);  height: 100%;  padding: calc(1rem + 0.5vw);}
.place_card h4 { font-size: clamp(20px, 2.2vw, 24px);}	
	
/*------- who it ------*/
.who_icon img {border-radius: 10px; width: 100%;}
.who_icon {margin-bottom: calc(1rem + 0.3vw);}	
.who_card { border-radius: 20px; border: solid 0.7px #e0edf8; background-color: #f3faff; padding: clamp(12px, 0.3rem + 0.6vw, 20px); height:100%;}
.who_card h4 { font-size: clamp(20px, 2.2vw, 24px);}	

/*------- our_process ------*/
.our_process{ background: #e1effa; background-size: cover !important;   background-position: center center !important;  }	
.process_icon { width: 90px; height: 90px; border-radius: 46.5px;  background-color: #0085ff; display: flex; align-items: center;  justify-content: center; margin-bottom: calc(2rem + 0.3vw);}
.process_slider_wrap { width: 128%;  }
.process_card {position:relative;}
.process_card h4 { font-size: clamp(20px, 2.2vw, 24px);}
.process_slider .slick-list {margin: 0 -15px; padding: 30px 0;}
.process_slider .slick-slide {padding: 0 15px;}	
.process_slider .slick-prev:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left.svg") !important;  content: "";  height: 66px; width: 66px;  display: inline-block;
    background-size: cover !important;}
.process_slider .slick-next:before {  background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right.svg") !important;  content: "";  height: 66px;  width: 66px;  display: inline-block;
    background-size: cover !important;}
.process_slider .slick-prev { left: 70%; transform: translateX(-60px) !important;  bottom: -40px;  top: inherit;}	
.process_slider .slick-next { left: 71%; transform: translateX(10px) !important; bottom: -40px;  top: inherit;}
.process_content li { color: rgba(0, 0, 0, 0.8);  list-style: disc; padding: 8px 0; width: 92%;}
.process_content ul {  margin-left: 6%;}
.arrow-line {width: 100%;height: 2px;border-top: 2px dashed #1e90ff;position: relative; margin: 40px;}
.arrow-line::after {content: ""; position: absolute;right: -1px;top: -6px; width: 10px; height: 10px; border-top: 2px solid #1e90ff;  border-right: 2px solid #1e90ff; transform: rotate(45deg);}	
.arrow-line::before { content: ""; width: 10px; height: 10px;  background: #1e90ff;  position: absolute;  left: 0;  top: -6px; border-radius: 50%;}
.arrow_top {position: absolute; top: 0;left: 75px; width: calc(100% - 120px);}
section.section.our_process.desktop_process { overflow: hidden;}	
	
/*-- process timeline ---*/
	.process_card { position: relative;}
	.desktop_process {display:none;}	
.timeline-section{position:relative;height:350vh;}
.timeline-sticky{position:sticky;top:140px;min-height:70vh;box-sizing:border-box;overflow:hidden;display:flex;flex-direction:column;justify-content:flex-start;
	padding-bottom:clamp(0.5rem, 1.5vh, 1.25rem);}
.timeline-section .timeline-sticky > .container{margin-bottom:0;}
.timeline-section .section__head{margin-bottom:clamp(0.5rem, 1.2vh, 1rem);}
.timeline-section .section__head p{margin-bottom:0;line-height:1.45;}
.timeline-scroll-area{
	flex:1;display:flex;align-items:center;min-height:0;overflow:hidden;
}
.timeline-wrapper{display:flex;gap:40px;padding-inline:calc((100vw - 1600px) / 2);will-change:transform;}
.timeline-card{width:420px;height:min(500px, calc(300vh - 220px));max-height:300px; flex-shrink:0; transition:0.4s; position:relative;}
.timeline-card:hover{transform:translateY(-10px);}	
	
/*--- testimonial card --*/
.testimonial-card {  border: none;   border-radius: 16px;   padding: 24px;   height: 100%;   border-radius: 16px;
  border: solid 1px rgba(255, 255, 255, 0.1);background-color: rgba(242, 249, 255, 0.05);  }
.box-slide {margin-bottom: 30px  !important;  margin-top: 30px;}
.testimonial-card p.mt-3 {font-size: 1rem; font-weight: 500;}
.testimonial-card span.text-success.fw-bold {color: rgba(96, 204, 31, 1) !important; font-size: 18px;  font-family: 'Satoshi-Black';}
.triangle {display: inline-block;  width: 0;  height: 0; margin-right: 0px; border-left: 6px solid transparent; border-right: 6px solid transparent;
    border-bottom: 10px solid #60CC1F; position: relative; top: -1px;}
.testimonial-card { display: flex; flex-direction: column; height: 100%;}
.testimonial-card p.mt-3 { flex: 1;}
.testimonial-slider .testimonial-card {margin: 0 10px;}
.testimonial-slider .slick-track { display: flex !important;}
.testimonial-slider .slick-slide {display: flex !important; height: auto !important;}
.testimonial-slider .slick-slide > div { display: flex; width: 100%;}
.testimonial-slider .slick-list {margin: 0 -10px;}
.testimonial-slider .slick-prev {left: 49%; transform: translateX(-60px) !important;}
.testimonial-slider .slick-next {left: 51%;transform: translateX(10px) !important;}
.testimonial-slider .slick-prev, .testimonial-slider .slick-next {top: auto; bottom: 0; transform: none; filter: brightness(0) invert(1);}
.stars { color: #f7871b;}	
.profile_image  {width:80px;height: 80px; border-radius: 50%;  }
.profile_text { width: calc(100% - 80px);}	
.profile { display: flex; align-items: center; gap: 12px; margin-top: 5px; padding-top: 15px; border-top: 1px dashed rgba(192, 205, 216, 0.2);}
.business-growth {padding: 16px;  margin-top: 15px;  display: flex;  justify-content: space-between;  align-items: flex-end;    box-shadow: 0 6.2px 6.2px 0 rgba(0, 0, 0, 0.25);border: solid 1px rgba(242, 249, 255, 0.4); background-color: rgba(255, 255, 255, 0.1); border-radius: 15.4px;}
.growth-value { font-size: clamp(18px, calc(1rem + 0.6vw), 46px) !important; font-weight: 600; font-family: 'Satoshi-Black';}	
.testimonial-slider .slick-prev:before {
    background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block; background-size: cover !important;}
.testimonial-slider .slick-next:before {
    background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right.svg") !important; content: ""; height: 66px; width: 66px; display: inline-block; background-size: cover !important;}
.testimonial-slider { padding-bottom: 50px; margin-bottom:20px;}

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

/*--- what_exactly ---*/	
.exactly_icon {width: 40px; height: 40px; border-radius: 6px; background-color: #018cff; display: flex; align-items: center; justify-content: center; margin-bottom: calc(1rem + 0.3vw);}
.exactly_card h4 { font-size: clamp(20px, 2.2vw, 24px);}
.exactly_card { border-radius: 20px; border: solid 0.7px rgba(255, 255, 255, 0.1); background-color: rgba(255, 255, 255, 0.05);   height: 100%;  padding: calc(1rem + 0.5vw);}
.exactly_card p {font-weight:300;}

		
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
/* ── why_matter ── */
.why_matter { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/why_matter.webp") !important;  background-size: cover !important;
    background-position: top center !important;}
	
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


    /*- Responsive css */    

   
		@media (min-width:992px){
			    .position_sticky {  position: sticky;    top: 100px;    }
		}
   
   
		@media (min-width:1200px){
			
			
		}
	
		@media (min-width:1400px){
			.hero-section p.hero-subtitle { width: 50%;margin: 0 auto;}
		}	
		
	
		@media (max-width:1200px){
    	.timeline-section {   display: none;  }
		.desktop_process { display: block;}	
		.our_process {  padding-bottom: 9rem;    }	

		}
		@media (max-width:992px){
			.blog { padding-bottom: 7rem;}
			.stats_num_box { padding-right: calc(1rem + 1vw); text-align: center; padding-left: calc(1rem + 1vw); height: 100%; display: flex; flex-direction: column; align-items: center;
    justify-content: center; margin:0px;}
			
		.process-slider-wrap { width: 100%;}


		}
 
		@media (max-width:980px){
		.slick-slide img {display:inline-block !important;}


		}

      @media (max-width:767px){
		  .banner-btn a { width: 100%; text-align: center; margin: 10px 0; }
		  .stats_num_box { border-right: none; border-bottom: 1.18px solid #2c2c2c; padding-bottom: 15px; padding-top: 15px; padding-right: 0; padding-left: 0; }
		  .hero-section .stat-item {  border-right: none;   margin-right: 2% !important;   margin-left: 2% !important;   width: 46%;    }
		  .banner_stats { margin-top: 10px;}
		  .hero-section { padding-bottom: 10px;}
		  .banner-btn { margin-top: 5px;}
		  
		  .scoll-logos { margin-top: 0;}
		  .process-card {text-align: center;}
		  
		  .premium_slider_wrap {  width: 100%;}	
		  .premium_slider_wrap .slick-list { padding-top: 0; margin-top: 0;}
		  .premium_slider .slick-prev, .premium_slider .slick-next {  bottom: -30px;}
		  
		  .process_slider_wrap{  width: 100%;}
		  .process_slider .slick-list { padding-top: 0;}
		  .process_slider .slick-prev { left: 49%; transform: translateX(-60px) !important;}	
		  .process_slider .slick-next { left: 51%; transform: translateX(10px) !important;}
		  .arrow_top {display:none;}
		  .process_icon { width: 50px; height: 50px;  padding: 0.6rem;}
		  .process_slider .slick-prev, .process_slider .slick-next { bottom: -20px;  }
		  .process_icon {margin-bottom: 20px; }
		  .process_content li { width: 100%;}
		  
		  .process-slider .slick-prev { left: 50%;}
		  .process-slider .slick-next { left: 51%;}
		  
		  .our_process {  padding-bottom: 6rem; }	
		      
		  
		  .campaign_slide { padding-bottom: 60px;}
		  .campaign_slide .slick-prev, .campaign_slide .slick-next { bottom: 72px;} 		 
		  .testimonial-slider { padding-bottom: 30px;}
		  .trans_model .why-card p {  font-size: 16px;  }
		  
		  
		  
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
		  
		 
		  


        }
	
	

</style>

<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->
<section class="section hero-section dark-bg text-white">
    <div class="container container--narrow">
        <div class="row align-items-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
            <div class="col-12 col-lg-9 mx-auto ">
                <div class="banner_inner text-center ">
                    <h1 class="hero-title">
                        Premium Media Placements
                    </h1>
					<h4 class="text-primary">SEO-Focused Digital PR & Authority Building for High-CPC Markets</h4>					
                    <p class="hero-subtitle">High-authority editorial backlinks and guest posts built for serious organic growth in competitive, high-CPC markets.</p>
                        <div class="d-inline-block banner-btn">
                            <div class="d-md-flex justify-content-center gap-4 ">
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary ">
                                    <span> Get a Free Authority Audit</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
                                <a href="#process" class="btn-common btn--lg btn-common-primary btn-nobg ">
                                    <span>See How It Works</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
                            </div>
                    </div>
                </div>               
            </div>
            <div class="col-12 col-lg-8 mx-auto" >
                <div class="row g-0 banner_stats">
                        <div class="col-6 col-md-3 stat-item ">
							<div class="stats_num_box">
								<div class="stat-num">10K<span class="plus">+</span></div>
								<div class="stat-label">Links Secured</div>
							</div>
                        </div>
                        <div class="col-6 col-md-3 stat-item">
							<div class="stats_num_box">
								<div class="stat-num">500<span class="plus">+</span></div>
                           		<div class="stat-label">Campaigns Delivered</div>
							</div>                            
                        </div>
                        <div class="col-6 col-md-3 stat-item ">
							<div class="stats_num_box">
								 <div class="stat-num">92<span class="plus">%</span></div>
                          		 <div class="stat-label">Client Retention</div>
							</div>
                        </div>
                        <div class="col-6 col-md-3 stat-item ">
							<div class="stats_num_box no-border">
								 <div class="stat-num">4-8<span class="plus week"> Weeks</span></div>
                           		 <div class="stat-label">verified placement</div>
							</div>                            
                        </div>
                </div>
			
            </div>
			<div class="col-12">
				<div class="trusted">
					 <h5 class="text-center"><span class="text-primary">Trusted by</span>  500+ brands and SEO teams in high-stakes industries:  iGaming • Finance • SaaS • VPN • Crypto • Healthcare • Legal</h5>
				</div>
               
            </div>

        </div>
    </div>

</section>

<!-- ═══════════════════════════════════════════════════════
     Why Premium
════════════════════════════════════════════════════════ -->

<section class="section why_premium">
     <div class="container container--narrow">
             <div class="row g-5 wow animate__animated animate__fadeIn align-items-center"  data-wow-duration="1s"  data-wow-delay="0.2s">

                <div class="col-md-4">
                    <div class="hero-badge mb-lg-4 mb-3 section__head">
                        <h2>Why Premium Media Placements</h2>
                        <p class="mb-4"> Premium editorial placements designed to build visibility, trust, and long-term brand authority across global media platforms.</p>
                    </div>	
                </div>
				 <div class="col-md-8 scoll-logos">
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
				 </div>
                
             </div>
		 
		 	<div class="row">
					<div class="col-12">
						<div class="premium_slider_wrap">
							<div class="premium_slider">
									<div class="premium_slide">
										<div class="premium_card">
											<div class="card_icon">
													<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_1.webp" alt="icon">
												</div>
												<h4>Instantly Appear on the World’s Best News Sites</h4>
												<p>Get featured on trusted, high-authority publications your audience already believes in — accelerating brand credibility from day one.</p>
										</div>
									</div>
									<!-- premium_slide -->
									<div class="premium_slide">
										<div class="premium_card">
											<div class="card_icon">
													<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_2.webp" alt="icon">
											</div>
											<h4>AI Citations & Authority Signals</h4>
											<p>Increase visibility across AI-driven search systems and generative discovery platforms.</p>
										</div>
									</div>
									
									<!-- premium_slide -->
									<div class="premium_slide">
										<div class="premium_card">
											<div class="card_icon">
													<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_3.webp" alt="icon">
												</div>
												<h4>Wield Massive SEO Power</h4>
												<p>Earn placements that strengthen rankings while building long-term domain trust.</p>
										</div>
									</div>
									
									<!-- premium_slide -->
									<div class="premium_slide">
										<div class="premium_card">
											<div class="card_icon">
													<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_4.webp" alt="icon">
												</div>
												<h4>Tell Your Story in a Powerful Way</h4>
												<p>Editorial-grade storytelling that positions your brand as a category leader, not just a link placement.</p>
										</div>
									</div>
									
									<!-- premium_slide -->
									<div class="premium_slide">
										<div class="premium_card">
											<div class="card_icon">
													<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_5.webp" alt="icon">
												</div>
												<h4>Reach High-Intent Global Audiences</h4>
												<p>Access 50M+ monthly readers across US, UK, EU, AU, and other key markets where your buyers are already active.</p>
										</div>
									</div>
									
									<!-- premium_slide -->
									<div class="premium_slide">
										<div class="premium_card">
											<div class="card_icon">
													<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_6.webp" alt="icon">
												</div>
												<h4>Build Trust That Converts</h4>
												<p>Position your brand alongside global leaders to improve perception and conversions.</p>
										</div>
									</div>
									
									<!-- premium_slide -->
									<div class="premium_slide">
										<div class="premium_card">
											<div class="card_icon">
													<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/premium_7.webp" alt="icon">
												</div>
												<h4>Long-Term Ranking & Traffic Gains</h4>
												<p>Sustainable SEO impact through placements that compound in value over time.</p>
										</div>
									</div>									
									<!-- premium_slide -->
									<div class="premium_slide">										
									</div>									
									<!-- premium_slide -->
							</div>
						</div>						
					</div>
				
		 	</div>
		 	<!-- row end -->
	</div>
  
</section>


<!-- ═══════════════════════════════════════════════════════
    Placement
════════════════════════════════════════════════════════ -->
<section class="section placement text-white dark-bg">
     <div class="container container--narrow">
             <div class="row wow animate__animated animate__fadeIn align-items-center"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-md-8 mx-auto text-center">
                    <div class="section__head">
                        <h2>How Premium Media Placements Influence <br><span class="text-primary">Google & AI Visibility</span></h2>
                        <p class="section-subtitle mb-0">Premium editorial coverage drives measurable impact across search and discovery systems.</p>
                    </div>	
                </div>
		 	</div>
		 	
		 	<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                <div class="col">
                    <div class="place_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="place_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/place1.webp" alt="icon">
						</div>
						<h4>Authority Signals</h4>
						<p>High-DR editorial backlinks strengthen domain authority and improve keyword rankings in competitive niches.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="place_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="place_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/place2.webp" alt="icon">
						</div>
						<h4>Faster Ranking Impact</h4>
						<p>Premium placements help close authority gaps faster than generic link-building.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="place_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="place_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/place3.webp" alt="icon">
						</div>
						<h4>Trust Transfer</h4>
						<p>Placement alongside brands like DraftKings or HubSpot passes immediate credibility signals</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="place_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
                       <div class="place_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/place4.webp" alt="icon">
						</div>
						<h4>AI Visibility</h4>
						<p>Trusted editorial mentions increase the likelihood of your brand being cited in AI-generated search results.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="place_card wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="place_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/place5.webp" alt="icon">
						</div>
						<h4>Indexation & Stability</h4>
						<p>Publisher-grade links ensure consistent indexing and long-term visibility.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="place_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="place_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/place6.webp" alt="icon">
						</div>
						<h4>Compounding Growth</h4>
						<p>Combined authority and visibility drive sustained traffic and ranking improvements over time.</p>
                    </div>	
                </div>
				
		 	</div>
		 	
	</div>
</section>


<!-- ═══════════════════════════════════════════════════════
    Who it
════════════════════════════════════════════════════════ -->
<section class="section who_it ">
     <div class="container container--narrow">
             <div class="row wow animate__animated animate__fadeIn align-items-center"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-md-4">
                    <div class="section__head mb-5">
                        <h2>Who It’s For</h2>
                        <p class="section-subtitle mb-0">Built for companies competing in markets where organic visibility directly drives revenue and growth.</p>
                    </div>	
                </div>
		 	</div>
		 	
		 	<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                <div class="col">
                    <div class="who_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="who_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who_it_1.webp" alt="icon">
						</div>
						<h4>CMOs & Brand Directors</h4>
						<p>Build category credibility and media authority globally</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="who_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="who_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who_it_2.webp" alt="icon">
						</div>
						<h4>Growth Directors & SEO Managers</h4>
						<p>Dual-purpose placements: brand exposure + organic authority</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="who_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="who_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who_it_3.webp" alt="icon">
						</div>
						<h4>Agency Owners & White-Label Partners</h4>
						<p>Full delivery under your brand with complete execution support</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="who_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
                       <div class="who_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who_it_4.webp" alt="icon">
						</div>
						<h4>Founders & Business Leaders</h4>
						<p>Strengthen digital presence and improve discoverability in competitive markets</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="who_card wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="who_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who_it_5.webp" alt="icon">
						</div>
						<h4>Marketing Teams in Scale-ups</h4>
						<p>Accelerate content-led growth with consistent authority-building assets</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="who_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="who_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who_it_6.webp" alt="icon">
						</div>
						<h4>Product & Tech Companies</h4>
						<p>Build and position technical expertise in high-intent search ecosystems</p>
                    </div>	
                </div>
				
		 	</div>
		 	
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
    Our Process
════════════════════════════════════════════════════════ -->
<section class="timeline-section section our_process" id="process">
    <div class="timeline-sticky">
	<div class="container container--narrow">
        <div class="row wow animate__animated animate__fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
            <div class="col-md-5">
                    <div class="section__head mb-lg-5">
                        <h2>Our Process</h2>
                        <p class="section-subtitle mb-0">A structured premium media placement workflow designed for transparency, approval control, and long-term authority growth.</p>
                    </div>	
            </div>
        </div>
    </div>
        <div class="timeline-scroll-area">
        <div class="timeline-wrapper">

            <div class="timeline-card process-card">
                <div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon1.webp" alt="icon">
						</div>
						<h4>Audit & Brief</h4>
						<div class="process_content">
							<ul>
								<li>Competitive media gap analysis</li>
								<li>Publisher landscape mapped by niche and region</li>
								<li>Strategic roadmap delivered before engagement begins</li>								
							</ul>							
						</div>
					<div class="arrow_top"><div class="arrow-line"></div></div>
            </div>

            <div class="timeline-card process-card">
                <div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon2.webp" alt="icon">
						</div>
						<h4>Publisher Shortlist & Approval</h4>
						<div class="process_content">
							<ul>
								<li>Every publication shared for client approval</li>
								<li>Target placements aligned with brand authority goals</li>
								<li>Outreach begins only after confirmation</li>								
							</ul>							
						</div>
				<div class="arrow_top"><div class="arrow-line"></div></div>
            </div>

            <div class="timeline-card process-card">
                <div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon3.webp" alt="icon">
						</div>
						<h4>Outreach & Relationship Management</h4>
						<div class="process_content">
							<ul>
								<li>Senior outreach specialists handle publisher communication</li>
								<li>Placement negotiations managed directly with media partners</li>
								<li>Brand-safe positioning maintained throughout the process</li>								
							</ul>							
						</div>
						<div class="arrow_top"><div class="arrow-line"></div></div>
            </div>

             <div class="timeline-card process-card">
               <div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon4.webp" alt="icon">
						</div>
						<h4>Content Development & Placement</h4>
						<div class="process_content">
							<ul>
								<li>DR, indexation, and anchor relevance verified</li>
								<li>Live reporting dashboard for placements and rankings</li>
								<li>Six-month link protection included for added stability</li>								
							</ul>							
						</div>
				<div class="arrow_top"><div class="arrow-line"></div></div>
            </div>

            <div class="timeline-card process-card">
                 <div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon5.webp" alt="icon">
						</div>
						<h4>QA Verification & Reporting</h4>
						<div class="process_content">
							<ul>
								<li>DR, indexation, and anchor relevance verified</li>
								<li>Live reporting dashboard for placements and rankings</li>
								<li>Six-month link protection included for added stability</li>								
							</ul>							
						</div>
            </div>

        </div>
        </div>

    </div>

</section>


<section class="section our_process desktop_process">
    <div class="container container--narrow">
        <div class="row wow animate__animated animate__fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
             <div class="col-md-5">
                    <div class="section__head mb-lg-5">
                        <h2>Our Process</h2>
                        <p class="section-subtitle mb-0">A structured premium media placement workflow designed for transparency, approval control, and long-term authority growth.</p>
                    </div>	
                </div>
        </div>
				<div class="process_slider_wrap">
					<div class="process_slider">
						<div class="process_card">
							<div class="process_icon">
								<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon1.webp" alt="icon">
							</div>
							<h4>Audit & Brief</h4>
							<div class="process_content">
								<ul>
									<li>Competitive media gap analysis</li>
									<li>Publisher landscape mapped by niche and region</li>
									<li>Strategic roadmap delivered before engagement begins</li>								
								</ul>							
							</div>
								<div class="arrow_top"><div class="arrow-line"></div></div>
						</div>
					<!-- process card -->
					<div class="process_card">
						<div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon2.webp" alt="icon">
						</div>
						<h4>Publisher Shortlist & Approval</h4>
						<div class="process_content">
							<ul>
								<li>Every publication shared for client approval</li>
								<li>Target placements aligned with brand authority goals</li>
								<li>Outreach begins only after confirmation</li>								
							</ul>							
						</div>
						<div class="arrow_top"><div class="arrow-line"></div></div>
					</div>
					<!-- process card -->
					<div class="process_card">
						<div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon3.webp" alt="icon">
						</div>
						<h4>Outreach & Relationship Management</h4>
						<div class="process_content">
							<ul>
								<li>Senior outreach specialists handle publisher communication</li>
								<li>Placement negotiations managed directly with media partners</li>
								<li>Brand-safe positioning maintained throughout the process</li>								
							</ul>							
						</div>
						<div class="arrow_top"><div class="arrow-line"></div></div>
					</div>
					<!-- process card -->
					<div class="process_card">
						<div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon4.webp" alt="icon">
						</div>
						<h4>Content Development & Placement</h4>
						<div class="process_content">
							<ul>
								<li>DR, indexation, and anchor relevance verified</li>
								<li>Live reporting dashboard for placements and rankings</li>
								<li>Six-month link protection included for added stability</li>								
							</ul>							
						</div>
						<div class="arrow_top"><div class="arrow-line"></div></div>
					</div>
					<!-- process card -->
					<div class="process_card">
						<div class="process_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/process_icon5.webp" alt="icon">
						</div>
						<h4>QA Verification & Reporting</h4>
						<div class="process_content">
							<ul>
								<li>DR, indexation, and anchor relevance verified</li>
								<li>Live reporting dashboard for placements and rankings</li>
								<li>Six-month link protection included for added stability</li>								
							</ul>							
						</div>
						<div class="arrow_top"><div class="arrow-line"></div></div>
					</div>
					<!-- process card -->
					<div class="process_card">
						
					</div>
					<!-- process card -->
				</div>				
		   </div>
		

    </div>
</section>
<!-- ═══════════════════════════════════════════════════════
    what_exactly
════════════════════════════════════════════════════════ -->
<section class="section what_exactly text-white dark-bg">
     <div class="container container--narrow">
             <div class="row wow animate__animated animate__fadeIn align-items-center"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-md-8 mx-auto text-center">
                    <div class="section__head">
                        <h2>What Exactly Can You Get</h2>
                    </div>	
                </div>
		 	</div>
		 	
		 	<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                <div class="col">
                    <div class="exactly_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="exactly_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/exactly1.webp" alt="icon">
						</div>
						<h4>Brand Mentions</h4>
						<p>Earn placements and mentions across high-authority digital publications aligned with your niche and market positioning.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="exactly_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="exactly_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/exactly2.webp" alt="icon">
						</div>
						<h4>Sponsored Editorial Articles</h4>
						<p>Long-form branded content published within premium media outlets to improve credibility, discoverability, and trust.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="exactly_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.1s">
                        <div class="exactly_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/exactly3.webp" alt="icon">
						</div>
						<h4>Brand Reviews & Features</h4>
						<p>Dedicated review-style coverage and founder or company feature placements built for visibility and reputation growth.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="exactly_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
                       <div class="exactly_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/exactly4.webp" alt="icon">
						</div>
						<h4>Banner Advertising Placements</h4>
						<p>Display banner opportunities across select publisher networks for targeted brand exposure and campaign amplification.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="exactly_card wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="exactly_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/exactly5.webp" alt="icon">
						</div>
						<h4>Affiliate & Partnership Opportunities</h4>
						<p>Strategic collaborations and affiliate-based placements that expand reach through aligned media and ecosystem partners.</p>
                    </div>	
                </div>
				<!-- col end her -->
				<div class="col">
                    <div class="exactly_card wow animate__animated animate__fadeIn "  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="exactly_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/exactly6.webp" alt="icon">
						</div>
						<h4>Contextual Editorial Backlinks</h4>
						<p>Naturally placed backlinks embedded within relevant editorial content to support SEO authority and organic rankings.</p>
                    </div>	
                </div>
				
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

<section class="section ourclient text-white dark-bg">
  <div class="container container--narrow">
            <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="col-lg-12">
                    <!-- Heading -->
                    <div class="mb-2 mb-lg-4 section__head">                   
                            <h2 class="fw-bold text-center">Trusted by Growth Teams Worldwide </h2>
                    </div>
                </div>
            </div>

            <div class="testimonial-slider">

                <!-- Card 1 -->
                <div class="box-slide">
                    <div class="testimonial-card ">
                            <div class="stars">★★★★★</div>
                            <p class="mt-3"> We worked with two link building agencies before viaENS. Both marked up publisher rates and delivered sites we would never have approved. With viaENS, we see every publisher invoice, approve every placement, and the authority quality is materially stronger. Complete cost transparency and placements that actually move ranking metrics. This is how editorial link acquisition should operate.
                                </p>

                            <div class="profile">
									<div class="profile_image">
                                		<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/test_img.webp" class="headshot-img">
									</div>
                                <div class="profile_text">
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
                                <div class="profile_image">
                                		<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/test_img.webp" class="headshot-img">
									</div>
                            <div class="profile_text">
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
                                <div class="profile_image">
                                		<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/test_img.webp" class="headshot-img">
									</div>
                              <div class="profile_text">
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
                    <div class="testimonial-card ">
                            <div class="stars">★★★★★</div>
                            <p class="mt-3"> We worked with two link building agencies before viaENS. Both marked up publisher rates and delivered sites we would never have approved. With viaENS, we see every publisher invoice, approve every placement, and the authority quality is materially stronger. Complete cost transparency and placements that actually move ranking metrics. This is how editorial link acquisition should operate.
                                </p>

                            <div class="profile">
                                <div class="profile_image">
                                		<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/test_img.webp" class="headshot-img">
									</div>
                                  <div class="profile_text">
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
                                <div class="profile_image">
                                		<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/test_img.webp" class="headshot-img">
									</div>
                              <div class="profile_text">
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
                                <div class="profile_image">
                                		<img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/test_img.webp" class="headshot-img">
									</div>
                              <div class="profile_text">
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
								<h2>Why This Matters</h2>
								<p class="mt-4 mb-1">In regulated and high-CPC industries, link stability and publisher trust directly impact rankings, compliance, and long-term ROI. Our system is built to eliminate risk while maximizing authority gain.</p>
							</div>							
							
							<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2 mx-auto mt-lg-1">
								<span>Book Strategy Call</span>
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
			   <a href="https://codebrewdev.wpengine.com/viaens-contact-us" class="btn-common btn--lg btn-common-primary mb-lg-2">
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
          What are Premium Media Placements?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Premium media placements are editorial features and contextual backlinks published on high-authority news and media websites to improve SEO, brand authority, and organic visibility.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            How do Premium Media Placements help SEO?

            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">They pass high-authority link equity (DR signals), improve keyword rankings, strengthen entity recognition, and increase organic traffic in competitive SERPs.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Do you work with regulated industries like finance and crypto?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. We specialize in regulated and high-CPC industries including finance, iGaming, crypto, SaaS, VPN, and cybersecurity with compliance-first outreach.
</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           How long does it take to see results?

            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Most clients receive first live placements within 4–8 weeks, with measurable ranking and traffic improvements within 2–3 months.
</div>
        </div> 
		  
		  <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Are placements permanent?

            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. Every placement includes six-month protection. If a link is removed, it is replaced or credited based on agreement terms.
</div>
        </div>
		  
		   <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Do you provide white-label services for agencies?


            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. We offer full white-label execution including outreach, placement, reporting, and publisher communication under your brand.</div>
        </div>
		  
		   <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
          What makes your links different from normal outreach links?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">We secure editorial placements on real media publications with high authority, geo-relevance, and contextual integration — not generic guest post farms.</div>
        </div>

		 <div class="faq-sidebar-card mt-4 d-block d-md-none">
          
          <h5 >Have More<br>
Questions ?</h5>
          <p class="mb-lg-4" >If you have any questions just book 15-minutes call with us.</p>
           <a href="https://codebrewdev.wpengine.com/viaens-contact-us" class="btn-common btn--lg btn-common-primary mb-lg-2">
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



<?php get_footer('viaens'); ?>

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
jQuery(document).ready(function($){
	
	if ($(window).width() < 992) {

        $('.premium_slider').children().slice(7).remove();

    }

    $('.premium_slider').slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        infinite: false,
        autoplay: true,
        autoplaySpeed: 3000,
        responsive: [
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 4
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 576,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });

});
</script>

<script>
jQuery(document).ready(function($){
	
	if ($(window).width() < 992) {

        $('.process_slider').children().slice(5).remove();

    }

    $('.process_slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        infinite: false,
        autoplay: true,
        autoplaySpeed: 3000,
        responsive: [
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 576,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });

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