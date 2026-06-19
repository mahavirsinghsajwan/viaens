<?php
/**
 * Template Name: Viaens Agency Page 
 *
 */
?>

<?php get_header('viaens'); ?>
<style>  

/*---- banner section ---*/
html {  scroll-behavior: smooth;}
.banner-btns {padding-top: 5px;}
.banner_inner .see_how {background: transparent; border: solid 1px #0085ff; box-shadow: none;}
.banner_rank {margin-top: 5rem;}	
.stat-num { line-height: 1;font-weight: 900; font-size: clamp(22px, 2.2vw, 43px); font-family: 'Satoshi-Black'; color:#e7e7e7;}
.stat-num span.plus {font-size: clamp(10px, 2.2vw, 14px); vertical-align: top; margin-left: 0.4rem;}
.stat-label { font-size: clamp(16px, 4vw, 18px);  margin-top: 7px; font-weight: 400; line-height: 1.4;  color: #e7e7e7;}	

	

/*--------guarantee -- */
.guarantee .feature-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/frame-bg.webp") !important; background-size: 100% 100% !important; background-position: center center !important; padding: 2rem;}
.guarantee .feature-title { font-size: clamp(18px, calc(1rem + 0.6vw), 20px);  padding-top: 1rem;  padding-bottom: 0.6rem;}
.guarantee .feature-text {font-weight: 300 !important; font-size: clamp(16px, calc(1rem + 0.6vw), 18px) ; color: #dbdbdb;}
section.guarantee { padding-bottom: 0 !important;}
.guarantee .feature-title { font-weight: 600;}	
/*-- process timeline ---*/
.desktop_process {display:none;}	
.timeline-section{position:relative;height:350vh; background-color: #f9fcff;}
.timeline-sticky{
	position:sticky;top:170px;min-height:70vh;box-sizing:border-box;
	overflow:hidden;display:flex;flex-direction:column;justify-content:flex-start;
	padding-bottom:clamp(0.5rem, 1.5vh, 1.25rem);
}
.timeline-section .timeline-sticky > .container{margin-bottom:0;}
/* .timeline-section .section__head{margin-bottom:clamp(0.5rem, 1.2vh, 1rem);} */
.timeline-section .section__head p{margin-bottom:0;line-height:1.45;}
.timeline-scroll-area{
	flex:1;display:flex;align-items:center;min-height:0;}
.timeline-wrapper{display:flex;gap:40px;padding-inline:calc((100vw - 1400px) / 2);will-change:transform;}
.timeline-card{width:420px;height:min(500px, calc(300vh - 220px));max-height:500px;padding:20px 40px;flex-shrink:0;display:flex;flex-direction:column;justify-content:center;transition:0.4s; border-radius:20px; background: #e9f4ff;}
.timeline-card:hover{transform:translateY(-10px);}
.timeline-card .number{width:80px;height:80px;border-radius:50%;background:#0d6efd;color:#fff;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;margin-bottom:30px;}
	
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
.business-growth {background: #ffffff; border-radius: 12px; padding: 16px; margin-top: 15px; display: flex; justify-content: space-between; align-items: flex-end;  box-shadow: -1px 5px 7px #ccc;}
.growth-value {font-size: clamp(18px, calc(1rem + 0.6vw), 46px) !important; font-weight: 600; font-family: 'Satoshi-Black';}
.profile img { width: 45px; height: 45px;border-radius: 50%; object-fit: cover; }
.profile {display: flex; align-items: center; gap: 12px; margin-top: 5px; border-top: 1px dashed rgba(192, 205, 216, 1); padding-top: 15px;}	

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
.blog .card-img-top { height: 245px; border-radius: 12px;  object-fit: cover;}
.slick-post-slider .slick-prev {left: 49%; transform: translateX(-60px) !important;}
.slick-post-slider .slick-next {left: 51%;  transform: translateX(10px) !important;}
.slick-post-slider .slick-next:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}
	.slick-post-slider .slick-prev:before {  background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}
.slick-post-slider .slick-prev, .slick-post-slider .slick-next {top: auto;  bottom: -45px;  transform: none;}	
	
.learn-more:hover .transition-all {margin-left:0px; }
a.learn-more {font-size: 18px; font-weight: 600;  text-decoration: none;}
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
.authority_gap	{background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/ready_close.webp"); background-size: 100% 100%; background-position: top right;  background-repeat: no-repeat;}	
.ready span {  background-color: rgba(1, 140, 255, 0.1); box-shadow: 0px 4.91px 9.81px 0px rgba(20, 27, 52, 0.04);  border-radius: 24px;  padding: 9px 18px;
    font-size: 18px; font-weight: 500; margin-bottom: 5px;  display: inline-block;  margin-top: 6px;}
img.star_icon.white-star { filter: brightness(0) invert(1);}   


/*---- who is this **/
.who_this {background:#dfecf7;}
.step-bg { background: #fff;   border: solid 1px rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 2.2rem;}
.step-bg .step_circle { height: 40px; width: 40px; background: #FFFFFF0D; border: 1px solid #FFFFFF1A;  border-radius: 50%; text-align: center; line-height: 35px;     margin-top: 2px;}
.step_circle img {height:22px;}
.step_img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px;}
.who_step .row { align-items: stretch;}
.step-bg h4 {font-size: clamp(22px, 2.2vw, 24px); font-weight: 500; padding-top: 25px; padding-bottom: 5px;}
.step-bg p {font-size: clamp(16px, 2.2vw, 20px);}
.who_this { position: relative;}
.step-bg { background-size: 33% !important;  background-position: bottom right !important;  background-repeat: no-repeat;}
.s2_bg {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/s-2.webp") !important;}
.s1_bg {background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/s-1.webp") !important;}


/*-------white label ------*/
.white_label .feature-card {border: 1px solid #0085FF; background: #FFFFFF;  border-radius: 30px;  padding: 2rem; position: relative;}
.white_label .feature-text { font-size: clamp(16px, 2.2vw, 18px); color: #000; font-weight: 500; margin-top: 35px;}
.white_label .feature-title {color: #010205; font-size: clamp(22px, 2.2vw, 30px); font-weight:600;}
.white_label .feature-icon { padding: 15px; width: 63px; height: 63px; text-align: center; display: flex; align-items: center; justify-content: center;border: 1px solid #E6E6E6; border-radius: 8px;}
.white_label .title_icon { display: flex; align-items: center;   gap: 35px; }
.white_label .feature-title { flex: 1; width: calc(100% - 116px); line-height: 1.2; padding-right:4%;}
.arrow-icon { position: absolute; right: 38px; top: 33px; width: 30px; height: 30px; padding: 4px;}	
section.white_label { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/bgnoise.webp") !important; background-size: cover !important;    background-position: center center !important; }


/*--- seeindustry--*/		
.see_industry { background: #DFF0FF;}
.why-card { border-radius: 12px; padding: 1.5rem; background-color: #fff; border: 1px solid rgba(233, 235, 241, 1); background-size: 33% !important;
    background-position: bottom right !important;  background-repeat: no-repeat; position:relative;}
.why-card h4 { font-size: clamp(18px, calc(1rem + 0.6vw), 24px) !important; margin-top: 2rem;  font-weight: 600;}
img.img-fluid.arrow_icon { position: absolute; right: 20px;top: 20px;}
/*--- Brand get--*/		
.service-card h4 {margin-top: 1.5rem; font-size: clamp(22px, 2.2vw, 24px); font-weight: 600;}	
.service-card p { font-size: clamp(16px, 2.2vw, 18px);     color: rgba(0, 0, 0, 0.7);}
/*--- brandget --*/
.brand_get .accordion-header button { background-color: #fff !important; font-weight: bold; box-shadow:none; font-size: 16px;}
.brand_get .accordion {margin-top: 10px;}	
.brand_get a.learn-more { font-size: 16px;}		
	
/* process */
.our_process {background-color: #f9fcff;}
.process-section{padding:80px 0; overflow:hidden;}
.process-slider-wrap{ width:128%;}
.process-card{ position:relative; }
.process-card h3 {font-size: clamp(20px, 2.2vw, 24px); margin-bottom:15px;}	
.process-image { width: 170px; height: 160px; display:inline-block;}	
.process-slider .slick-slide {  padding: 0 20px; /* equal gap */}
.process-slider .slick-list { margin: 0 -20px;}	
.process-card p { font-size: 16px;  color: #161616;}
.process-slider .slick-prev { left: 71%; transform: translateX(-60px) !important;  bottom: -50px;   top: inherit;}	
.process-slider .slick-next {left: 72%; transform: translateX(10px) !important;  bottom: -50px;  top: inherit;}
.process-slider .slick-prev:before {  background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/left.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block; background-size: cover !important;}
.process-slider .slick-next:before { background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/right.svg") !important;
    content: ""; height: 66px; width: 66px; display: inline-block;  background-size: cover !important;}	
.our_process {padding-bottom: 10rem; overflow-x: hidden;}	
/* why_agency */	
.why_agency { background-size: cover !important; background-position: bottom center !important;}	
.agency_img {margin-top: 4rem;}	
.list_sec { position: relative; padding-left: 4rem; border-bottom: 1px solid rgba(255, 255, 255, 0.3);  padding-bottom: 1.3rem;  margin-bottom: 2.5rem;}	
.list_sec span { border-radius: 50%; border: solid 0.8px #018cff; background-color: #018cff; display: inline-block;  width: 40px;  height: 40px;
    text-align: center; display: flex; align-items: center; justify-content: center; position: absolute;  left: 0;  top: 0; font-size:clamp(16px, 2.2vw, 20px);}
.list_sec p { font-weight: 300; font-size:clamp(16px, 2.2vw, 20px); color:#dddddd; }
.list_sec p strong {color:#fff;}
.list_sec h4 { font-size: clamp(20px, 2.2vw, 30px); margin-bottom: 16px;}
.list-content .list_sec:last-child { border-bottom: 0; padding-bottom: 0;  margin-bottom: 0;}	

/* why_us */
.why_us { background-color: rgba(242, 249, 255, 0.5);}	
.whycard_main { border-top: solid 1px rgba(1, 140, 255, 0.1); border-bottom: solid 1px rgba(1, 140, 255, 0.1);}	
.why_card h4 { font-size: clamp(20px, 2.2vw, 24px); color: #161616;min-width: 58px; display: flex; align-items: center; margin-bottom: 0;  padding: 25px 20px;}	
.why_card li {padding: 25px 21px; border-top: solid 1.1px rgba(1, 140, 255, 0.1);}
.why_card {font-size: clamp(16px, 2.2vw, 18px); color: #000000; font-weight: 500; background-color: rgba(242, 249, 255, 0.05);}
.card_small {font-size: 16px; }
.why_card.standard {color: #6c6c6c;}
.why_card.standard h4 {color: #8e312d;}
.why_card{height:100%; width:100%; display:flex; flex-direction:column;  border-right: solid 1px rgba(1, 140, 255, 0.1); border-left: solid 1px rgba(1, 140, 255, 0.1);}
.why_card ul{height:100%;margin:0; padding:0; list-style:none;}	
.why_card li{display:flex; align-items:center;   min-height:105px;}	
.why_card.white_label h4 { color: #018cff;  padding: 10px 20px;}
.standard li:before {content: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/cross.svg");  position: relative;  left: -6px;}
.white_label li:before {content: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/bluetick.svg"); position: relative;  left: -6px;}


	
/* guarantee */	

.guarantee { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/gurantee_bg.webp") !important; background-size: contain !important;
    background-position: bottom right !important; background-repeat: no-repeat !important; overflow-x:hidden;}	
/* guarantee */	

.your_card { border-radius: 30px; box-shadow: 0 6px 10px 0 rgba(0, 0, 0, 0.05); border: solid 1px #dce7f1; padding: clamp(12px, 0.8rem + 1vw, 32px) !important; height: 100%;}
.black-background { background-color: #00040c;}	
.result_your .your_head h3 {font-size: clamp(24px, 4vw + 8px, 48px);}
.your_head { display: flex;  align-items: center;  column-gap: 20px;}
.your_card p { font-size: clamp(16px, 2.2vw, 16px); margin-bottom:0px;}
.your_head span {font-size: 16px;}
.your_head sub { font-size: 18px;}
	/*-common css */ 
	a {text-decoration:none;}
 /*- Responsive css */    
	
    
    @media (min-width:992px){
		.guarantee .feature-text {  min-height: 210px;}
        .faq-sidebar-card { position: sticky; top: 93px;}
		.why_agency_sticky { position: sticky; top: 120px;}
        }
  
	
    @media (min-width:1400px){
        .who_step .mb-5 { margin-bottom: 4rem !important;}
	.banner_inner h1.hero-title { font-size: clamp(32px, 4vw, 62px) !important; }
	.who_step { width: 1300px; margin: 0 auto;}
	.who_this .row.g-4 {--bs-gutter-x: 1.9rem;}
   .label-boxes { --bs-gutter-y: 1.8rem; --bs-gutter-x: 1.8rem;}
	.white_label .feature-title {max-width: 50%;}	
    
    }
	@media (min-width:1100px) and (max-width:1400px){
		.faq-sidebar-card h5 {   margin-top: 5.5rem;
}
		.timeline-card {   max-height: 420px;}
		.timeline-sticky { top: 140px;}
		
	}
	@media (max-width:1900px){
		.why_card li { min-height: 123px;}
		
	}
	@media (max-width:1440px){
		.stat-label { font-size: 16px;}
	}
	@media (max-width:1400px){
		.why_card li { min-height: 123px;}
		.why_card h4 { min-height: 110px; font-size:20px;}
		.why_card.white_label h4 {  padding: 25px 20px;}
		
	}
	@media (max-width:1200px){
		.your_head { display: block;}
		.your_head span {font-size: 18px;}
		.desktop_process {display:block;}
		.timeline-section {display:none;}
	}
    @media (max-width:992px){
		.process-slider-wrap { width: 100%;}
		.whycard_main {border:none;}
		.list-content { margin-top: 30px;}
		.why_card { border: solid 1px rgba(1, 140, 255, 0.1);}
		.blog { padding-bottom: 7rem;}
		.why_card li {min-height: 150px; }
		.why_card h4 {min-height: 130px; }
		 .guarantee .feature-card {  background-image: none !important;    border: 1px solid #018cff;     border-radius: 15px;    }
		section.guarantee { padding-bottom: 4rem !important; }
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
 .process-slider-inner{ width:100%; }
	
    }

    @media (max-width:768px){
       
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
       .faq-section .section__head { margin-bottom: 1rem;}
             
    
    }
        @media (max-width:767px){
			.c_content h2 { font-size: 24px; }
			.result_your .your_card p {  display: block; }
            
            
            div#move-btn a {  text-align: center;}
            .car-img { margin-top: 10px;}
            .game-inner small {font-size: 14px;line-height: 1.3; min-height: 30px;  display: inline-block;}
          
            .stack img {height: 64px; }
            .feature-box span {font-size: 16px !important;}
            .box-slide { margin-top: 20px;}
           
            .btn-common {font-size: 14px;}
            h2 {font-size: 23px;}           
           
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
			.why-card h4 { font-size: 16px !important;}
			div#move-btn { text-align: center; display: block;}
			div#move-btn a { margin-top: 15px !important;  display: inline-block !important;}
				
			.testimonial-slider { padding-bottom: 30px;}
			.whycard_main .col {width: 100%; flex: 0 auto;}
			 .why_card h4, .why_card li {min-height: auto; }
			.why_card {border: solid 1px rgba(1, 140, 255, 0.1);}
			.your_card {  padding: 1.5em;}
			.your_card p {display:none;}
			.your_head {display:block;}
			.your_head sub {font-size: 13px;}
			.process-card {text-align: center;}
			
			.process-slider .slick-prev { left: 50%;}
			.process-slider .slick-next { left: 51%;}

			.list-content { margin-top: 30px;}
			.banner-btns.d-flex.gap-4 { display: block !important; text-align: center;}
			.banner_inner{ text-align: center;}
			.white_label .feature-card {  padding: 1rem;}
			section.section.white_label .arrow-icon img { height: 16px;}
			.white_label .title_icon { display: block;}
			.white_label .feature-title { margin-top: 15px;}
			.white_label .feature-text { margin-top: 7px;}
			.white_label .feature-title {  width: 100%;}
			.step-bg { padding: 1.5rem;}
			section.guarantee { padding-bottom: 3.5rem !important;}
		.guarantee .feature-card {border-radius: 10px !important; background-image: none !important; background-color: #000; background: var(--dark-bg); border:1px solid #018cff; padding:1.5rem;}
			.feature-icon img { height: 38px;}
			.white_label .feature-icon {padding:0px;}
			.who_step .row { align-items: stretch; margin-bottom: 0 !important; margin-top: 0;}
			.slick-next:before, .slick-prev:before {  height: 50px !important; width: 50px !important; }
			.reverse { flex-direction: column-reverse;}
			.banner_rank { margin-top: 2rem;  margin-bottom: 1rem;}
		  .brand_get a.learn-more { font-size: 16px;}
			.our_process { padding-bottom: 7rem;}
			.why_card li, .why_card.white_label h4 { padding: 15px 20px;}
			.agency_img { margin-top: 2rem;}
			.hero-section .stat-item {border-right: none;margin-right: 2% !important; margin-left: 2% !important; width: 46%; border-bottom: 1px solid #2c2c2c; padding-bottom: 15px;}
			
			.faq-sidebar-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/mobile-fq.webp") !important;}
			.faq-sidebar-card h5 { margin-top: 5.5rem; }
			.faq-sidebar-card {padding: calc(1.5rem + 1vw);}
			  .faq-answer {font-size:14px !important;}
			 .faq-sidebar-card  a.btn-common { font-size: 14px;}
			.faq-question {font-size: 16px;}
			.faq-space {margin-top:20px;}
			 .faq-icon { font-size: 26px;}
			
			
			.accordion-item .service-box { margin-top: 10px;}
			.your_card { text-align: center;}
			.your_head span {  font-size: 16px; }
			
        }
		

</style>

<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->
<section class="section hero-section dark-bg text-white">
    <div class="container container--narrow">
        <div class="row align-items-center">
            <div class="col-12 col-lg-7 pb-4">
                <div class="banner_inner  pt-0 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                    <h1 class="hero-title mb-lg-3">
                        White-Label Link Building & <span class="accent text-primary">Digital PR for Agencies</span>
                    </h1>
                    <p class="hero-subtitle mt-4 mb-4">Scale your SEO delivery with fully white-label link acquisition and digital PR services built for agencies managing competitive and regulated niches. Trusted fulfillment partner for agencies delivering SEO at scale-without operational risk, vendor visibility, or quality compromise.
</p>
                        <div class="mt-lg-4 d-inline-block">

                            <div class="banner-btns d-flex  gap-4 ">
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
                                    <span>  Explore white label solutions</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>
								 <a href="#process" class="btn-common btn--lg btn-common-primary see_how">
                                    <span> See How It Works</span>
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
									<div class="stat-label">placements delivered</div>								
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
									<div class="stat-num"><span class="plus">DR</span> 40-90</div>
								<div class="stat-label">network (500+ sites)</div>							
								</div>

							</div>
							<div class="col-6 col-md-3 stat-item ">
								<div class="banner_numb">
									<div class="stat-num">100 %</div>
									<div class="stat-label">white-label execution</div>							
								</div>

							</div>
						</div>
					</div>
                </div> 
				
            </div>
             <div class="col-12 col-lg-5 pb-4">
                <div class="banner_img wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">                    
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency_banner.webp" alt="Banner Image">
                </div>
            </div>
           
        </div>
    </div>

</section>

<!-- ═══════════════════════════════════════════════════════
     Brand Get
════════════════════════════════════════════════════════ -->

<section class="section who_this" id="whoThisSection">
		<div class="container container--narrow">
			<div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
				<div class="col-12 col-lg-8 mx-auto  text-center">
					<!-- Heading -->
					<div class="mb-4 mb-lg-5 section-title">
						<h2 class=" fw-bold mb-lg-3">Who This Is For </h2>
						<p >Our white-label link acquisition and digital PR solutions are designed for professionals and teams that need scalable, reliable SEO execution without expanding internal operations.</p>
					</div>
				</div>
			</div>
			<div class="who_this_sticky">
				<div class="sticy_inner"  id="stickyTrack">
				 <div class="who_step">
					<div class="reverse row g-4 mb-5 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
						<div class="col-md-7 ">
							<div class="step-bg s1_bg h-100">
								<div class="step_circle">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step1_icon.svg" alt="icon">
								</div>
								<h4>Marketing Consultants</h4>
								<p>For consultants managing multiple client accounts, we act as your silent execution partner—delivering high-authority backlinks and digital PR under your brand while you focus on strategy and client growth.</p>
							</div>
						</div>

						<div class="col-md-5">
							<div class="h-100 w-100">
								<img class="img-fluid step_img" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who1.webp" alt="Step1">
							</div>
						</div>
					</div>
					<!-- row end here --->
					 <div class="row g-4 mb-5 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
						 <div class="col-md-5">
							<div class="h-100 w-100">
								<img class="img-fluid step_img" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who2.webp" alt="Step2">
							</div>
						</div>

						<div class="col-md-7 ">
							<div class="step-bg s2_bg h-100">
								<div class="step_circle">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step2_icon.svg" alt="icon">
								</div>
								<h4>SEO Agencies</h4>
								<p>Built for agencies handling diverse or regulated portfolios. We provide scalable link building infrastructure, publisher access, and white-label reporting so you can deliver consistent SEO results across multiple clients.</p>
							</div>
						</div>                  
					</div>
					<!-- row end here --->

					<div class="reverse row g-4 mb-5  wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
						<div class="col-md-7 ">
							<div class="step-bg s1_bg h-100">
								<div class="step_circle">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step3_icon.svg" alt="icon">
								</div>
								<h4>Freelancers & Independent SEOs</h4>
								<p>For solo professionals who want to compete with larger agencies. We help you offer enterprise-level link acquisition services without building your own outreach or publisher network.</p>
							</div>
						</div>

						<div class="col-md-5">
							<div class="h-100 w-100">
								<img class="img-fluid step_img" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who3.webp" alt="Step3">
							</div>
						</div>
					</div>
					<!-- row end here --->
					 <div class="row g-4 mb-5 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
						 <div class="col-md-5">
							<div class="h-100 w-100">
								<img class="img-fluid step_img" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who4.webp" alt="Step4">
							</div>
						</div>

						<div class="col-md-7 ">
							<div class="step-bg s2_bg h-100">
								<div class="step_circle">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step4_icon.svg" alt="icon">
								</div>
								<h4>In-House SEO Teams</h4>
								<p>Ideal for internal marketing teams that need additional link building capacity. We seamlessly integrate into your workflow as an external fulfillment layer while maintaining full confidentiality.</p>
							</div>
						</div>                  
					</div>
					<!-- row end here --->

					<!-- row end here --->

					<div class="reverse row g-4  wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="1s">
						<div class="col-md-7 d-flex">
							<div class="step-bg s1_bg h-100">
								<div class="step_circle">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/step5_icon.svg" alt="icon">
								</div>
								<h4>Small, Mid & Enterprise Businesses</h4>
								<p>For companies running competitive SEO campaigns in high-stakes industries, we provide structured, performance-driven link acquisition to strengthen domain authority and organic visibility at scale.</p>
							</div>
						</div>

						<div class="col-md-5">
							<div class="h-100 w-100">
								<img class="img-fluid step_img" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/who5.webp" alt="Step5">
							</div>
						</div>
					</div>
					   <!-- row end here --->


				</div>
			</div>
			</div>
		</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     White label
════════════════════════════════════════════════════════ -->

<section class="section white_label ">
    <div class="container container--narrow">
                     <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-8 col-12">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-5 section__head">                           
                            <h2 class="fw-bold mb-3">
								Why White-Label <span class="text-primary">Link Building & Digital PR</span>
                            </h2>
                            <p class="strategic">Modern SEO agencies operate in highly competitive environments where execution capacity, publisher access, and delivery reliability directly impact client retention.<br>
White-label link building and digital PR solve this gap by allowing agencies to scale authority-building campaigns without expanding internal teams or exposing vendor relationships.</p>                        
                            </div>
                        </div>
                    </div>
                    <!--  row end here -->
                     <div class="row g-4 label-boxes">
                        <!-- Card 1 -->
                        <div class="col-md-6">
                        <div class="feature-card">
                            <div class="arrow-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow_blue.svg" alt="Arrow Icon" class="img-fluid"></div>
                            <div class="title_icon">
                                <div class="feature-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/label1.webp" alt="Icon" class="img-fluid " ></div>
                                <div class="feature-title">Scale Without Increasing Overhead</div>
                            </div>
                            <div class="feature-text">
                            Deliver more campaigns, across more clients, without hiring or building in-house outreach teams.
                            </div>
                        </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-md-6">
                        <div class="feature-card">
                            <div class="arrow-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow_blue.svg" alt="Arrow Icon" class="img-fluid"> </div>
                            <div class="title_icon">
                                 <div class="feature-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/label2.webp" alt="Icon" class="img-fluid" ></div>
                                <div class="feature-title">Maintain Full Brand Ownership</div>
                            </div>
                            <div class="feature-text">
                            All reporting, communication, and deliverables are fully white-labeled—your agency remains the sole client-facing entity.
                            </div>
                        </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-md-6">
                        <div class="feature-card">
                            <div class="arrow-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow_blue.svg" alt="Arrow Icon" class="img-fluid"></div>
                            <div class="title_icon">
                                 <div class="feature-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/label3.webp" alt="Icon" class="img-fluid" ></div>
                                <div class="feature-title">Access Premium Publisher Networks</div>
                            </div>
                            <div class="feature-text">
                            Gain access to vetted, high-authority publishers across competitive and regulated niches.
                            </div>
                        </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="col-md-6">
                        <div class="feature-card">
                            <div class="arrow-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow_blue.svg" alt="Arrow Icon" class="img-fluid"></div>
                            <div class="title_icon">
                                 <div class="feature-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/label4.webp" alt="Icon" class="img-fluid" ></div>
                                <div class="feature-title">Reduce Operational Risk</div>
                            </div>
                            <div class="feature-text">
                            Avoid PBNs, low-quality placements, and unreliable vendors that can damage rankings and client trust.
                            </div>
                        </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="col-md-6">
                        <div class="feature-card">
                            <div class="arrow-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow_blue.svg" alt="Arrow Icon" class="img-fluid"></div>
                             <div class="title_icon">
                                 <div class="feature-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/label5.webp" alt="Icon" class="img-fluid">
                                </div>                           
                                <div class="feature-title">Improve Delivery Consistency</div>
                            </div>
                            <div class="feature-text">
                            Ensure predictable link acquisition velocity across multiple campaigns without bottlenecks or vendor delays.
                            </div>
                        </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="col-md-6">
                        <div class="feature-card">
                            <div class="arrow-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/arrow_blue.svg" alt="Arrow Icon" class="img-fluid"></div>
                            <div class="title_icon">
                                 <div class="feature-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/label6.webp" alt="Icon" class="img-fluid" ></div>
                                <div class="feature-title">Strengthen Client Retention</div>
                            </div>
                            <div class="feature-text">
                            Sustained authority growth leads to improved rankings, better SEO results, and longer client relationships.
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
                            <div class="text-white section__head">                           
                            <h2 class="fw-bold mb-3">
								Our Link Building & Digital PR Service
                            </h2>
                            <p class="strategic">A complete white-label fulfillment suite designed for agencies that need scalable, high-authority link acquisition across competitive and regulated industries. Every service is executed under your brand with strict confidentiality, structured QA, and performance-focused delivery.</p>                        
                            </div>
                        </div>
                    </div>
			<div class="d-none d-sm-block">
                     <div class="agency row g-4 align-items-stretch wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.8s">
                        <!-- Card 1 -->
                        <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency1.webp" alt="Service" class="service-img img-fluid"></div>
                                <h4>Authority Link Building</h4>
                                <p class=" flex-grow-1">We secure high-DR editorial backlinks from manually vetted publishers. Built for sustainable ranking growth, topical authority, and long-term SEO stability across competitive niches.</p>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency2.webp" alt="Service" class="service-img img-fluid"></div>
                                <h4>Digital PR & Media Outreach</h4>
                                <p class="flex-grow-1">We secure high-DR editorial backlinks from manually vetted publishers. Built for sustainable ranking growth, topical authority, and long-term SEO stability across competitive niches.</p>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency3.webp" alt="Service" class="service-img img-fluid"></div>
                                <h4>Niche Edits & Link Insertions</h4>
                                <p class="flex-grow-1">We place contextual backlinks within existing, indexed articles on authoritative domains—accelerating authority transfer and improving relevance for priority keywords.</p>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency4.webp" alt="Service" class="service-img img-fluid"></div>
                                <h4>Thought Leadership & Editorial Contributions</h4>
                                <p class=" flex-grow-1">We develop and place expert commentary, guest articles, & executive bylines in industry publications to build E-E-A-T signals & reinforce brand authority.</p>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency5.webp" alt="Service" class="service-img img-fluid"></div>
                                <h4>Geo-Targeted Authority Campaigns</h4>
                                <p class="flex-grow-1">We execute localized link acquisition across key markets including US, UK, EU, AU, and APAC, ensuring relevance for multi-region SEO strategies and international growth.</p>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency6.webp" alt="Service" class="service-img img-fluid"></div>
                                <h4>SEO Authority Audits</h4>
                                <p class="flex-grow-1">We analyze competitor backlink profiles, DR gaps, anchor distribution, and topical authority to build a data-driven link acquisition strategy before outreach begins.</p>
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
		<div class="d-block d-sm-none ">
					<div class="row g-4 align-items-stretch wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
										<!-- Card 1 -->

										<div class="accordion" id="accordionExample">
												<div class="accordion-item">
													<h2 class="accordion-header" id="headingOne">
													<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
														Authority Link Building
													</button>
													</h2>
													
													<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
													<div class="accordion-body">
														
														<p class=" flex-grow-1">We secure high-DR editorial backlinks from manually vetted publishers. Built for sustainable ranking growth, topical authority, and long-term SEO stability across competitive niches.</p>
                                            <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
                                                <div class="button-icon-container arrow-white">
                                                    <svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                    <svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency1.webp" alt="Service" class="service-img img-fluid"></div>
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
													<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
													<div class="accordion-body">
														
														<p class="flex-grow-1">We secure high-DR editorial backlinks from manually vetted publishers. Built for sustainable ranking growth, topical authority, and long-term SEO stability across competitive niches.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency2.webp" alt="Service" class="service-img img-fluid"></div>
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
													<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													   
														<p class="flex-grow-1">We place contextual backlinks within existing, indexed articles on authoritative domains—accelerating authority transfer and improving relevance for priority keywords.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency3.webp" alt="Service" class="service-img img-fluid"></div>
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
													<div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													   
													   <p class=" flex-grow-1">We develop and place expert commentary, guest articles, & executive bylines in industry publications to build E-E-A-T signals & reinforce brand authority.</p>
                               <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency4.webp" alt="Service" class="service-img img-fluid"></div>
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
													<div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													   
													   <p class="flex-grow-1">We execute localized link acquisition across key markets including US, UK, EU, AU, and APAC, ensuring relevance for multi-region SEO strategies and international growth.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency5.webp" alt="Service" class="service-img img-fluid"></div>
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
													<div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													  <p class="flex-grow-1">We analyze competitor backlink profiles, DR gaps, anchor distribution, and topical authority to build a data-driven link acquisition strategy before outreach begins.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                                    <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency6.webp" alt="Service" class="service-img img-fluid"></div>
													</div>
													</div>
												</div>                        
										</div>                     

					</div>
				</div>
        </div>
</section>
<!-- ═══════════════════════════════════════════════════════
     Our Process
════════════════════════════════════════════════════════ -->

<section class="timeline-section section" id="process">
    <div class="timeline-sticky">
	<div class="container container--narrow">
        <div class="row wow animate__animated animate__fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
            <div class="col-lg-7 col-12">
                <!-- Heading -->
                <div class="section__head">
                    <h2 class="fw-bold mb-2 mb-lg-2">
                               <span class="text-primary">Our Process </span> </h2>
                    <p>Every white-label link building and digital PR campaign follows a structured, approval-driven workflow designed for quality, transparency, and performance-driven SEO delivery. No publisher is contacted without your approval. No invoice
                        is raised before your link is live.</p>
                </div>
            </div>
        </div>
    </div>
        <div class="timeline-scroll-area">
        <div class="timeline-wrapper">

            <div class="timeline-card process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/nda.webp" alt="NDA & Onboarding">
                </div>

                <h3>1. NDA & Onboarding</h3>

                <p>
                    NDA is signed before any client data enters our system. We align with your anchor strategy, quality benchmarks, and publisher exclusions to ensure secure, white-label link acquisition from day one.
                </p>
            </div>

            <div class="timeline-card process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/strategy.webp" alt="Strategy & Authority Audit">
                </div>

                <h3>2. Strategy & Authority Audit</h3>

                <p>
                    NDA is signed before any client data enters our system. We align with your anchor strategy, quality benchmarks, and publisher exclusions to ensure secure, white-label link acquisition from day one.
                </p>
            </div>

            <div class="timeline-card process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/publisher.webp" alt="Publisher Approval">
                </div>

                <h3>3. Publisher Approval</h3>

                <p>
                    You receive a curated publisher shortlist for approval before outreach begins. All outreach is executed through neutral-branded communication while keeping your agency and client identity confidential.
                </p>
            </div>

             <div class="timeline-card process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/content.webp" alt="Content & Link Placement">
                </div>

                <h3>4. Content & Link Placement</h3>

                <p>
                    Content is created to match each publication’s editorial standards, with backlinks placed naturally within context to maintain relevance and avoid unnatural link signals.
                </p>
            </div>

            <div class="timeline-card process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/q_a.webp" alt="QA, Reporting & Billing">
                </div>

                <h3>5. QA, Reporting & Billing</h3>

                <p>
                    Every backlink is QA-verified for live URL, DR accuracy, indexation, and anchor match. You receive unbranded reports ready for client delivery, and billing is completed only after successful placement.
                </p>
            </div>

        </div>
        </div>

    </div>

</section>


<section class="section our_process desktop_process">
    <div class="container container--narrow">
        <div class="row wow animate__animated animate__fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
            <div class="col-lg-7 col-12">
                <!-- Heading -->
                <div class="section__head">
                    <h2 class="fw-bold mb-lg-3">
                               <span class="text-primary">Our Process </span> </h2>
                    <p>Every white-label link building and digital PR campaign follows a structured, approval-driven workflow designed for quality, transparency, and performance-driven SEO delivery. No publisher is contacted without your approval. No invoice
                        is raised before your link is live.</p>
                </div>
            </div>
        </div>
        <div class="process-slider-wrap">
    
    <div class="process-slider">

        <!-- CARD -->
        <div>
            <div class="process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/nda.webp" alt="NDA & Onboarding">
                </div>

                <h3>1. NDA & Onboarding</h3>

                <p>
                    NDA is signed before any client data enters our system. We align with your anchor strategy, quality benchmarks, and publisher exclusions to ensure secure, white-label link acquisition from day one.
                </p>
            </div>
        </div>

        <!-- CARD -->
        <div>
            <div class="process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/strategy.webp" alt="Strategy & Authority Audit">
                </div>

                <h3>2. Strategy & Authority Audit</h3>

                <p>
                    NDA is signed before any client data enters our system. We align with your anchor strategy, quality benchmarks, and publisher exclusions to ensure secure, white-label link acquisition from day one.
                </p>
            </div>
        </div>

        <!-- CARD -->
        <div>
            <div class="process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/publisher.webp" alt="Publisher Approval">
                </div>

                <h3>3. Publisher Approval</h3>

                <p>
                    You receive a curated publisher shortlist for approval before outreach begins. All outreach is executed through neutral-branded communication while keeping your agency and client identity confidential.
                </p>
            </div>
        </div>

        <!-- CARD -->
        <div>
            <div class="process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/content.webp" alt="Content & Link Placement">
                </div>

                <h3>4. Content & Link Placement</h3>

                <p>
                    Content is created to match each publication’s editorial standards, with backlinks placed naturally within context to maintain relevance and avoid unnatural link signals.
                </p>
            </div>
        </div>

        <!-- CARD -->
        <div>
            <div class="process-card">
                <div class="process-image">
                    <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/q_a.webp" alt="QA, Reporting & Billing">
                </div>

                <h3>5. QA, Reporting & Billing</h3>

                <p>
                    Every backlink is QA-verified for live URL, DR accuracy, indexation, and anchor match. You receive unbranded reports ready for client delivery, and billing is completed only after successful placement.
                </p>
            </div>
        </div>
		<div>
            <div class="process-card">
                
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
<!-- ═══════════════════════════════════════════════════════
     Why Agency
════════════════════════════════════════════════════════ -->
<section class="section why_agency text-white dark-bg">
    <div class="container container--narrow">
                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-6 col-12 ">
							<div class="why_agency_sticky">
                            <!-- Heading -->
                            <div class="section__head mb-lg-5">
                            	<h2 class="fw-bold mb-lg-3"> Why Agencies  <span class="text-primary">Choose Us</span> </h2>  
                                <p class="hero-subtitle">We operate with strict standards around transparency, quality, and delivery—giving agencies complete control and confidence across every campaign.</p>         
															
                            </div>
							<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary popupform">
                                    <span>Explore Partnership Solutions</span>
                                    <span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
                                                </span>
                                </a>	
							<div class="agency_img ">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/agency_img.webp" alt="Agency Image">
									
							</div>
							</div>
                        </div>
						<div class="col-lg-6 col-12">
							<div class="list-content">
								<div class="list_sec">
									<span>1</span>
									<h4>Full Publisher Transparency</h4>
									<p>You don’t have to guess where your links are coming from.</p>
<p>Every campaign starts with <strong>a clear publisher shortlist you can review and approve.</strong> Once placements go live, you also see the original publisher invoices - so you know exactly what you’re paying for. No hidden networks. No bundled pricing. Just complete clarity.</p>
									
								</div>
								<div class="list_sec">
									<span>2</span>
									<h4>Built for Regulated & High-Risk Niches</h4>
									<p>If you’ve worked in niches like iGaming, crypto, or finance, you already know how difficult link building gets.</p>

<p>Most vendors either avoid these industries or take shortcuts that put rankings at risk. We focus specifically on these spaces—helping you <strong>secure compliant, authority placements that actually move rankings without creating risk.</strong></p>
									
								</div>
								<div class="list_sec">
									<span>3</span>
									<h4>True White-Label Execution</h4>
									<p>Everything runs in the background—under your brand, not ours.</p>

<p>Your clients never see us, interact with us, or even know we exist. From outreach to reporting, it’s handled as an extension of your team, with full confidentiality from day one.</p>
									
								</div>
								<div class="list_sec">
									<span>4</span>
									<h4>Pay-After-Placement Model</h4>
									<p>You don’t pay for promises or outreach efforts.</p>
<p>You only pay <strong>after links are live, verified, and meet quality checks.</strong> This keeps everything performance-driven and removes the usual risk agencies deal with.</p>
									
								</div>
								<div class="list_sec">
									<span>5</span>
									<h4>Zero PBNs. Guaranteed Quality</h4>
									<p>We don’t rely on shortcuts like PBNs or reseller networks.</p>
<p>Every placement comes from <strong>real websites with genuine traffic and editorial standards,</strong> so your links are built to last—and actually support long-term rankings, not just temporary boosts.
</p>
									
								</div>
								
							</div>
							
                           
                        </div>
                    </div>
	</div>
</section>


<!-- ═══════════════════════════════════════════════════════
     Why Us
════════════════════════════════════════════════════════ -->
<section class="section why_us">
    <div class="container container--narrow">
                    <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <div class="col-lg-7 col-12 ">
                            <!-- Heading -->
                            <div class="section__head mb-lg-5">
                            	<h2 class="fw-bold mb-lg-3"> Why <span class="text-primary">Us vs Other</span> Link Building Options</h2>  
                                <p class="hero-subtitle">Agencies often evaluate multiple execution models—building in-house teams, hiring freelancers, or outsourcing via platforms. Here’s how we compare:</p>         															
                            </div>
						</div>
					</div>
					<div class="whycard_main">						
						<div class=" row row-cols-md-2 row-cols-lg-3 g-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
							<div class="col">
								<div class="why_card">
									<h4>Operational Standard</h4>
									<ul>									
										<li>Approval Before Outreach vs Blind Execution</li>
										<li>Verified Editorial Placements vs PBN Risk</li>
										<li>Pay-After-Placement vs Upfront Payments</li>
										<li>Regulated Niche Expertise vs Generalized Delivery</li>
										<li>Scalable Infrastructure vs Capacity Limits</li>
										<li>Full White-Label Confidentiality vs Vendor Exposure</li>
									</ul>
								</div>
							</div>
							<div class="col">
								<div class="why_card standard card_small">
									<h4>Standard White-Label Vendor</h4>
									<ul>									
										<li>Most freelancers or platforms begin outreach without visibility.</li>
										<li>Freelancers and low-cost vendors often rely on PBNs or reseller networks.</li>
										<li>Typical vendors require advance payments regardless of delivery.</li>
										<li>In-house teams and freelancers often lack access to regulated markets.</li>
										<li>Freelancers and in-house teams struggle to scale across multiple campaigns.</li>
										<li>Freelancers or marketplaces may interact directly or leave identifiable footprints.</li>
									</ul>
								</div>

							</div>
							<div class="col">
								<div class="why_card white_label card_small">
									<h4>viaENS - White-Label Link Acquisition Agency</h4>
									<ul>									
										<li>We provide a full publisher shortlist for approval before any outreach begins.</li>
										<li>We deliver placements only on vetted, real publishers with organic traffic and editorial standards.</li>
										<li>We invoice only after links go live and pass full QA verification.</li>
										<li>We specialize in iGaming, finance, crypto, VPN, and other restricted niches.</li>
										<li>We support multi-client, multi-geo campaigns with consistent delivery timelines.</li>
										<li>We operate fully white-label with NDA-backed confidentiality your brand remains front-facing.</li>
									</ul>
								</div>

							</div>

						</div>
					</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     result_your
════════════════════════════════════════════════════════ -->
<section class="section result_your ">
    <div class="container container--narrow">
            <div class="row mb-2 mb-lg-5">
                <div class="col-12 col-lg-8 mx-auto  text-center section__head mb-1">
					<h2>Measurable Results Your Agency Can Expect to <span class="text-primary">Deliver With viaENS</span></h2>
                    <p >viaENS powers every white-label link acquisition campaign with precision, compliance, and high-authority backlinks, built to outperform standard vendors in regulated industries.</p>
                </div>
            </div>
			<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
				<div class="col">
					<div class="your_card blue-background text-white">
						<div class="your_head">
							<h3>92%	</h3> <span>Client Retention</span>
						</div>
						<p>Agency partners keep clients longer because our high-authority backlinks hold through every Google algorithm update.</p>
					</div>
				</div>
				<div class="col">
					<div class="your_card black-background text-white">
						<div class="your_head">
							<h3>78%	</h3> <span>Keyword Ranking Lift</span>
						</div>
						<p>Target keywords return to Page 1 within 90 days of sustained link acquisition in iGaming, finance, VPN, and SaaS verticals.</p>
					</div>
				</div>
				<div class="col">
					<div class="your_card white-background ">
						<div class="your_head">
							<h3 class="text-primary">3.2 x	</h3> <span>Organic Traffic Growth</span>
						</div>
						<p>Measured at six months across structured, multi-client campaigns executed under agency brands.</p>
					</div>
				</div>
				<div class="col">
					<div class="your_card black-background text-white">
						<div class="your_head">
							<h3>4-8	</h3> <span>Weeks to First Live Placement</span>
						</div>
						<p>From campaign brief approval to confirmed live links, faster when leveraging our pre-vetted regulated niche publishers</p>
					</div>
				</div>
				<div class="col">
					<div class="your_card white-background ">
						<div class="your_head">
							<h3 class="text-primary"><sub>DR</sub>40-90	</h3> <span>Publisher Range</span>
						</div>
						<p>Every publisher manually vetted for relevance, traffic, and editorial standards; no shared PBN databases.</p>
					</div>
				</div>
				<div class="col">
					<div class="your_card blue-background text-white">
						<div class="your_head">
							<h3>500+ </h3> <span>Vetted Publishers</span>
						</div>
						<p>Built over years in regulated verticals. Accessible from one of your white-label partnerships.</p>
					</div>
				</div>
				
			</div>
	</div>
</section>
<!-- ═══════════════════════════════════════════════════════
     gurante
════════════════════════════════════════════════════════ -->


<section class="guarantee section dark-bg text-white ">
    <div class="container container--narrow">
            <div class="row mb-2 mb-lg-5">
                <div class="col-12 col-lg-6 mx-auto  text-center section__head mb-1">
					<h2>Our Guarantee</h2>
                    <p >
                    Every white-label link building and digital PR campaign is backed by strict delivery standards designed to eliminate risk and ensure accountability.</p>
                </div>
            </div>
              <div class="row g-4">

                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3  col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.2s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pay.svg" alt="icon"></div>
                    <div class="feature-title">Pay After Placement</div>
                    <div class="feature-text">
                    We invoice only after your link is live, indexed, and QA-verified. No upfront payments. No pre-billing. Every placement is confirmed against our full performance checklist before billing.

                    </div>
                </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.4s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/six.svg" alt="icon"></div>
                    <div class="feature-title">Six-Month Placement Protection</div>
                    <div class="feature-text">
                    Any link removed within six months is replaced at our cost or credited in full. Every placement is protected under our editorial link acquisition standards.
                    </div>
                </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.6s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/zero.svg" alt="icon"></div>
                    <div class="feature-title">Zero Publisher Invoice Markup</div>
                    <div class="feature-text">
                   You pay publishers directly at the negotiated rate. Our service fee is separate and invoiced only after verified delivery. Full transparency. No hidden markups.

                    </div>
                </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3 col-sm-6 d-flex wow animate__animated animate__fadeInUp"  data-wow-duration="1s"  data-wow-delay="0.8s">
                <div class="feature-card h-100">
                    <div class="feature-icon"><img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/verfied.svg" alt="icon"></div>
                    <div class="feature-title">Verified Quality Before Billing</div>
                    <div class="feature-text">
                    All campaigns are executed under your brand with NDA protection. No client interaction, no visibility, and no footprint outside your agency.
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
                            <h2 class="fw-bold text-center">Testimonials </h2>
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
                            <div class="section__head  mb-2">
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
            Do you operate fully white-label?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. All outreach, content creation, and reporting are executed under neutral branding. Your agency name never appears in publisher communication, and all deliverables are provided unbranded, ready for direct client presentation.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            When is the NDA signed?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">NDA is signed before any client data enters our system. No client or agency name is used in external communication, ensuring complete confidentiality from onboarding through delivery.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Do you use PBNs or reseller networks?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">No. We never use PBNs, expired domains, or reseller networks. Every publisher is manually vetted for organic traffic, editorial standards, and niche relevance to protect long-term SEO performance.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            When do we pay for placements?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">We invoice only after your link is live, indexed, and fully QA-verified. No upfront payments, no pre-billing—ensuring complete accountability and risk-free delivery.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Can we approve publishers before outreach?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. You receive a curated publisher shortlist based on DR, relevance, and geo targeting. Outreach begins only after your approval, with full control retained by your team.</div>
        </div>


        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           What happens if a link is removed?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Any placement removed within six months is replaced at our cost or credited in full. Every link is protected under our placement guarantee framework.</div>
        </div>

        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Do you work with regulated niches?<span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. We specialize in iGaming, finance, crypto, VPN, and other high-competition or restricted industries where link acquisition is difficult to execute safely.
</div>
        </div>

         <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           How are campaigns structured?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Campaigns are built around your client’s DR, competitive gaps, and niche requirements. Each engagement includes defined monthly delivery, publisher range, and strategy alignment.
</div>
        </div>
		  <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Who handles campaign execution?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Every campaign is managed by experienced strategists, outreach specialists, and QA leads with direct experience in regulated verticals and performance-driven SEO.
</div>
        </div>
		   <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           What does reporting include?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Reports include live URLs, DR validation, traffic benchmarks, anchor text, indexation status, and full QA checks—delivered unbranded in your preferred format.</div>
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

<section class="section build authority_gap text-white">
	<div class="container container--narrow">
		<div class="row justify-content-center mb-3 mb-lg-4 wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                  <div class="col-12">
                    <div class="text-center build_box">
                        <div class="row">
                                <div class=" col-xl-8 mx-auto">
                                            <p class="mb-2 ready"><span><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon white-star"> Ready to close the authority gap for your clients.</span></p>
                                            <h2>Scale Your Agency Without Scaling Costs</h2>
                                            <p class="m-4"> Publisher shortlist, white-label scalable link acquisition outline, and clear next steps within 24 business hours. No obligation. NDA available on request.</p>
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
<script>
jQuery(document).ready(function($){
	
	if ($(window).width() < 992) {

        $('.process-slider').children().slice(5).remove();

    }

    $('.process-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        infinite: false,
        autoplay: true,
        autoplaySpeed: 2000,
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


