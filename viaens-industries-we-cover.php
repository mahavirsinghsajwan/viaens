<?php
/**
 * Template Name: Viaens Industries We Cover
 *
 */
?>

<?php get_header('viaens'); ?>
<style>  

/*---------bannner sec -----*/
.hero-section {  background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/we_work_bg.webp") !important; background-size: cover !important;
    background-position: center center !important; padding-bottom:0px;}
.industry_text { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/industry_cardbg.webp") !important; background-size: cover !important;
    background-position: center center !important; border-radius: 16px; border: solid 1px rgba(255, 255, 255, 0.1); background-color: rgba(255, 255, 255, 0.05);
    padding: 20px;  background-repeat: no-repeat;}
.industry_text h3 { font-size: clamp(28px, 6vw, 80px); margin-bottom:0px; }
.industry_text p { margin-bottom: 0;}
.banner_inner { margin-bottom: calc(1.7rem + 1vw);}	
	
/*--- seeindustry--*/		
.see_industry { background: #dff0ff;}
.why-card {position:relative;  background: #fff;  border-radius: 12px;  padding: 1.5rem; border: 1px solid #0000001A}	
.why-card h4 { font-size: clamp(18px, calc(1rem + 0.6vw), 24px) ; margin-top: 2rem;  font-weight: 600; margin-bottom:0px;}
img.img-fluid.arrow_icon { position: absolute; right: 20px;top: 20px;}
.see_industry .why-icon {border: none;}	
	
/*-----service we offcer  --*/	
img.star_icon.white-star { filter: brightness(0) invert(1);}	
.service-card { border-radius: 20px;}
.service-card h5 { font-size: clamp(18px, calc(1rem + 0.6vw), 24px) !important; margin-top: 2rem;  margin-bottom: 0.8rem; color:#171717; font-weight:600;}
.services-card p.text-muted {color: #737373;}
a.learn-more {font-size: 18px; font-weight: 600; text-decoration: none;}
.learn-more:hover .transition-all {margin-left:0px; }
.service .accordion-header button { background-color: #fff !important; font-weight: bold; box-shadow:none; font-size: 16px;}
.accordion {margin-top: 10px;}	

/*--- type brands ----*/	
.type-brand_card img {border-radius: 20px;}
.type-brand_img { margin-bottom: calc(1rem + 1vw);}
.type-brand_card li { font-size: 18px;  font-weight: 300;}
.type-brand_content li { position: relative; padding-left: 27px; margin-bottom: 10px;}	
.type-brand_content h4 { margin-bottom: 12px;}
.type-brand_content li:before {content: url(<?php echo get_stylesheet_directory_uri(); ?>/viaens/icon_a.webp);  position: absolute;  left: 0;  top: 20%;}	
	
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
/*----gurantee ---- */
.gurantee {background-image: linear-gradient(113deg, #fff -3%, rgba(1, 140, 255, 0.2) 100%);}
.guarantee .feature-card { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/frame-bg.webp") !important; background-size: 100% 100% !important; background-position: top center !important; padding: 2rem; border: none; background-color: transparent; background-repeat:no-repeat;}
.feature-title { font-size: clamp(18px, calc(1rem + 0.6vw), 20px);  padding-top: 1rem;  padding-bottom: 0.6rem;}
.feature-text {font-weight: 300 !important; font-size: clamp(16px, calc(1rem + 0.6vw), 18px) ; color: #dbdbdb;}
section.guarantee { padding-bottom: 0 !important; overflow:hidden;}
.guarantee .feature-title { font-weight: 600;}
	
/*---- strenth ---*/
.strengthen { background-image: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/strengthen_bg.webp") !important;    background-size: cover !important;
    background-position: center center !important;   }	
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
	@media (min-width: 1024px) {
		.type-brand_content li { width: 95%;}
		
		}
   
		@media (min-width:992px){
			.position_sticky {  position: sticky;    top: 100px; }
			.type-brand_content p { width: 77%;}
		}		
	
	
		@media (min-width:1400px){		

		}
	

		@media (max-width:992px){
		.industry_text { padding: 11px; font-size: 11px;}				
		.blog { padding-bottom: 7rem;}
			
		.guarantee .feature-card { background-image: none !important; border: 1px solid #018cff;  border-radius: 15px;}
		section.guarantee { padding-bottom: 3.6rem !important;}

		}
	
    
      @media (max-width:767px){
		  .hero-section { padding-bottom: 1.5rem;}
		  
		  .industry_card .industry_text { display: flex; flex-direction: column; min-height: 110px; align-items: center;  justify-content: center;}
		  .industry_text {  padding: 14px 6px;   text-align: center;  font-size: 12px;  }
		  .testimonial-slider { padding-bottom: 30px;}	
		  
		  section.guarantee .feature-text {font-size: 16px !important;  }
		  
		  .service-box { margin-top: 15px;}
		  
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
		  
		  .type-brand_card li { font-size: 16px; font-weight: 300; }
		  
		  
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
        <div class=" wow  animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="row g-4 align-items-center ">
				<!-- Center Image -->
				<div class="col-12 col-lg-8 text-center mx-auto">
					<div class="banner_inner">
						<h1 class="hero-title mb-lg-3">We Work <span class="text-primary">Across 10+</span> <br> High-Growth Industries </h1>
						<p class="hero-subtitle mt-4 mb-4">Drive authority, rankings, and visibility with SEO-focused Digital PR and high-quality editorial backlinks built for competitive markets. viaENS helps brands secure trusted media placements that strengthen domain authority and improve search visibility across global industries.</p>
						<div class="mt-lg-5">
                            <div class="banner-btns d-flex  gap-4 ">								
								
								<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mx-auto popupform">
									<span>Get a Free Authority Audit</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
								
                            </div>
                    </div>
						
					</div>
				</div>
			</div>
			
			<div class="row g-4 align-items-lg-center ">
				

				<!-- Left Card -->
				<div class="col-6 col-md-3">
					<div class="industry_card  mb-4">						
						<div class="industry_text">
							<h3>10K+</h3>
							<p>Links Secured</p>
						</div>
					</div>
					<div class="industry_card  mb-4">						
						<div class="industry_text">
							<h3>500+</h3>
							<p>Campaigns delivered</p>
						</div>
					</div>
				</div>

				<!-- Center Image -->
				<div class="col-12 col-md-6 text-center d-none d-md-block">
					<img 
						src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/industry_img.webp"
						alt="Do Not Pay A Penny Until"
						class="img-fluid">
				</div>

				<!-- Right Cards -->
				<div class="col-6 col-md-3">

					<div class="industry_card   mb-4">						

						<div class="industry_text">
							<h3>50M+</h3>
							<p>organic visibility influenced</p>
						</div>
					</div>

					<div class="industry_card   mb-4">
						<div class="industry_text">
							<h3>100+</h3>
							<p>industries served</p>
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
                               We Have Expertise Across These Industries </h2>  
                                <p>We build authority-driven SEO and Digital PR campaigns for highly competitive and regulated sectors where visibility directly impacts revenue.</p>                      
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
     Type Brand
════════════════════════════════════════════════════════ -->

<section class="section section-type-brand dark-bg text-white">
    <div class="container container--narrow">
        <div class="row wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">          
            <div class="col-12 col-md-12 col-xl-7">
                <div class="section__head mb-lg-5 mb-3">
                    <h2>Type of Brands We Work With</h2>
                    <p>viaENS partners with brands across all stages of growth—from early-stage startups to enterprise-level companies operating in highly competitive and regulated markets. Our strategies are tailored based on business size, competition level, and authority-building needs.</p>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-12 col-lg-4">
                <div class="type-brand_card">
                    <div class="type-brand_img">
                        <img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/startup.webp" alt="Startups & Small Businesses">
                    </div>                  
                    <div class="type-brand_content">
                        <h4>Startups & Small Businesses</h4>
                        <p>Early-stage brands building online visibility and search presence</p>
                        <ul>
                            <li><span class="text-primary">Focus on:</span> foundational authority, initial backlinks, and brand discovery</li>
                            <li><span class="text-primary">Goal:</span> establish trust and start ranking in niche search results</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="type-brand_card">
                    <div class="type-brand_img">
                        <img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/midsize.webp" alt="Mid-Sized & Scaling Companies">
                    </div>                  
                    <div class="type-brand_content">
                        <h4>Mid-Sized & Scaling Companies</h4>
                        <p>Growing brands competing actively in organic search</p>
                        <ul>
                            <li><span class="text-primary">Focus on:</span> consistent authority building, topical relevance, & keyword expansion</li>
                            <li><span class="text-primary">Goal:</span> improve rankings, increase organic traffic, and strengthen domain authority</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="type-brand_card">
                    <div class="type-brand_img">
                        <img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/enterprise.webp" alt="Enterprise & High-Competition Brands">
                    </div>                  
                    <div class="type-brand_content">
                        <h4>Enterprise & High-Competition Brands</h4>
                          <p>Established or global brands in competitive industries</p>
                        <ul>
                            <li><span class="text-primary">Focus on:</span> Digital PR, editorial links & scalable SEO backlinks</li>
                            <li><span class="text-primary">Goal:</span> dominate search visibility and maintain long-term authority leadership</li>
                        </ul>
                    </div>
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
                        <div class="col-lg-8">
                            <!-- Heading -->
                            <div class="mb-4 mb-lg-5 text-white section__head">
                            <h2>
                                Services We Offer
                            </h2>
								<p>
									viaENS delivers SEO-focused Digital PR and authority link building services designed to improve rankings, build trust, and strengthen brand visibility across competitive search markets. We focus on securing high-quality editorial backlinks, niche placements, and brand mentions on trusted, high-authority publications that drive measurable SEO growth.
								</p>
                        
                            </div>
                        </div>
                    </div>
				<div class="d-none d-sm-block">
                     <div class="row g-4 align-items-stretch wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
                        <!-- Card 1 -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s1.webp" alt="Service" class="service-img img-fluid"></div>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s2.webp" alt="Service" class="service-img img-fluid"></div>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s3.webp" alt="Service" class="service-img img-fluid"></div>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s4.webp" alt="Service" class="service-img img-fluid"></div>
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
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s5.webp" alt="Service" class="service-img img-fluid"></div>
                                <h5>AI SEO</h5>
                                <p class="text-muted flex-grow-1">AI-powered SEO systems that enhance content strategy, keyword targeting, and authority building for scalable organic growth.</p>
                                <a href="https://codebrewdev.wpengine.com/viaens-ai-seo/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
									<div class="button-icon-container arrow-white">
										<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
										<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
									</div></a>
                            </div>
                        </div>

                        <!-- Card 6 -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card service-card p-4 h-100 d-flex flex-column">
                                <div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s6.webp" alt="Service" class="service-img img-fluid"></div>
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
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s1.webp" alt="Service" class="service-img img-fluid"></div>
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
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s2.webp" alt="Service" class="service-img img-fluid"></div>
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
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s3.webp" alt="Service" class="service-img img-fluid"></div>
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
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s4.webp" alt="Service" class="service-img img-fluid"></div>
													</div>
													</div>
												</div>  
											<!-- Card 5 -->

												<div class="accordion-item">
													<h2 class="accordion-header" id="headingFive">
													<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
														AI SEO
													</button>
													</h2>
													<div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
													<div class="accordion-body">
													   
													   <p class="text-muted flex-grow-1">AI-powered SEO systems that enhance content strategy, keyword targeting, and authority building for scalable organic growth.</p>
												<a href="https://codebrewdev.wpengine.com/viaens-ai-seo/" class="learn-more text-primary mt-auto d-inline-flex align-items-center">Learn More 
													<div class="button-icon-container arrow-white">
														<svg class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
														<svg class="shrink-0 mx-0 fill-btn-content" width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#018cff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
													</div></a>
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s5.webp" alt="Service" class="service-img img-fluid"></div>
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
														<div class="service-box"><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/s6.webp" alt="Service" class="service-img img-fluid"></div>
													</div>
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
     Strengthen Your SEO Authority
════════════════════════════════════════════════════════ -->

<section class="section strengthen ">
	<div class="container container--narrow">
		<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12">
				<div class="text-center build_box">
					<div class="row">
						<div class="col-12 col-xl-12 col-xxl-9 mx-auto ">
							<div class="section__head text-white mb-5">
								<h2>Strengthen Your SEO Authority</h2>
								<p class="m-4" >Get contextual backlinks placed on trusted, high-ranking <br>industry websites.</p>
							</div>
							
							<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2 mx-auto mt-lg-1">
								<span>Get High-Authority Niche Edits</span>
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
          Which industries does viaENS work with?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">viaENS works with high-CPC, regulated, and competitive industries including iGaming, Finance, SaaS, Crypto, VPN, CBD, Forex, Healthcare, and more. We focus on sectors where authority and trust directly impact rankings and visibility.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Why do different industries need different link-building strategies?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Each industry has different levels of competition, compliance rules, and search intent. Finance and iGaming require stronger authority signals, while SaaS and tech rely more on topical relevance and content depth.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
            Do you provide backlinks for all industries listed?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. We provide contextual, editorial backlinks and Digital PR placements across all supported industries, depending on relevance and SEO goals.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           How does link building help these industries grow?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">It improves rankings, increases domain authority, builds trust, strengthens SERP visibility, and drives long-term organic traffic growth.</div>
        </div> 
		  
		  <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
          Are your link placements safe for regulated industries?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. We use only editorial, contextual placements on real websites with strict quality checks. No PBNs, spam, or low-quality networks.</div>
        </div>
		  
		   <div class="faq-item">
          <div class="faq-question" onclick="toggleFaq(this)">
           Can one strategy work across all industries?
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">No. Each campaign is custom-built based on niche, competition level, and search behavior to ensure maximum SEO impact.</div>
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
                            <div class="section__head mb-2 ">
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
