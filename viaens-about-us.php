<?php
/**
 * Template Name: Viaens About US
 *
 */
?>

<?php get_header('viaens'); ?>
<style>  

	.hero-section{ background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/about_us_banner.webp");background-repeat: no-repeat; background-position: center; background-size: cover;padding-bottom:calc(1rem + 1vw);}
	.hero-title{font-weight: 300;}
	.Core_card {border-radius:20px; border:solid 1px #dce7f1; background-color:#f2f9ff; height:100%; padding:calc(1rem + 0.3vw);}
	.Core_card .card_icon {margin-bottom:1.5rem;}
	.Core_card p {font-size:18px; margin-bottom:0;}
	.Core_Principles h3 {text-align:center; margin-bottom:calc(1rem + 1vw);}
	.focus_content {border-radius:80px; background-color:#f2f9ff; display:inline-flex; padding:calc(1rem + 0.3vw) calc(1rem + 0.3vw); margin-top:calc(1rem + 0.3vw);}
	.focus_content h5 {margin-bottom:0;}
	.section-Results {background:#00040c; color:#fff;}
	.Results_card {border-radius:20px; border:solid 1px rgba(255, 255, 255, 0.5); background-color:#000; height:100%; padding:calc(1rem + 1vw); text-align:center;}
	.Results_card h3 {background:linear-gradient(to bottom, #ffff, #0085ff); background-clip:text; -webkit-background-clip:text; color:transparent; -webkit-text-fill-color:transparent; font-size:calc(2rem + 2vw);     font-family: 'Satoshi-Black';}
	.Results_card h3 sup {font-size:30px; vertical-align:super; background:linear-gradient(to bottom, #ffff, #fff); background-clip:text; -webkit-background-clip:text; color:transparent; -webkit-text-fill-color:transparent; top:-0.4rem;}
	.Results_card p {margin-bottom:0; font-size:18px;}
	.section-meet_team {color:#fff; background:url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/team_section_bg.webp"); background-repeat:no-repeat; background-position:center; background-size:cover;}
	.team_details {position:absolute; bottom:10px; left:30px; z-index:9;}
	.team_card:after { content: "";  width: 100%;  height: 227px;  padding: 125px 129.7px 26.7px 33.7px;  background-image: linear-gradient(to bottom, rgba(8, 18, 39, 0) 0%, #081227 65%, #081227 100%);
    position: absolute;  bottom: 0;}
	.team_card {position:relative; overflow:hidden; border-radius:15px;}
	.team_card img { border-radius:20px;}
	
	.authority_gap	{background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/authority_gap.webp"); background-size: 100% 100%; background-position: top right;  background-repeat: no-repeat;}	
.ready span { background:#fff; box-shadow: 0px 4.91px 9.81px 0px rgba(20, 27, 52, 0.04);  border-radius: 24px;  padding: 9px 18px;
    font-size: 18px; font-weight: 500; margin-bottom: 5px;  display: inline-block;  margin-top: 6px;}
	
	.section-About_viaENS .card_icon { background: #018CFF;  width: 40px; height: 40px; display: inline-flex;  justify-content: center;  align-items: center;  border-radius: 4px;}
	
	@media (min-width:992px){

	}
	
	@media (min-width:1200px){
		

	}
	@media (min-width:1400px){

	}
	@media (min-width:1600px){
		p.hero-subtitle {max-width: 85%;margin-left: auto;margin-right: auto;}

	}

	
	@media (max-width:1400px){
		.Results_card h3 {font-size:calc(2rem + 1vw);}
		.Results_card h3 sup {font-size:20px;}
		.Core_card {padding:calc(1rem + 0.3vw) calc(0.5rem + 0.3vw);}
		.Core_card p {font-size:16px;}

	}

	@media (max-width:1200px){


	}
	@media (max-width:1024px){


	}
	@media (max-width:991px){


	}


	@media (max-width:767px){
		.ready span { font-size: 13px;}
		img.star_icon { max-width: 100%; height: 9px; position: relative;  top: -1px;}
		.testimonial-slider { padding-bottom: 30px;}
		.process-section .section__head { margin-bottom: 0;}
		.mobile_scroll .Core_card { padding: 12px; border-radius: 10px; display: flex !important; align-items: center; flex-direction: inherit !important; gap: 10px;}
		.mobile_scroll .Core_card h4 { margin-top: 0; margin-bottom:0px; width: calc(100% - 36px); margin-bottom: 0; font-size:clamp(18px, calc(1rem + 0.6vw), 24px) !important; }
		.mobile_scroll p {display: none;    }
		.mobile_scroll .card_icon {width: 30px; height: 30px; margin-bottom:0px;}
		.Results_card p {  font-size: 16px;}
		.hero-section h5 {font-size: 16px; margin-top: 15px;}
		.focus_content h5 { margin-bottom: 0; font-size: 16px;}
		.authority_gap h2 {margin-top: 15px;}
		.authority_gap .ready { margin-top: 0;}
		

	}

</style>

<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->
<section class="section hero-section text-white">
	<div class="container container--narrow">
		<div class="row align-items-center justify-content-center">
			<div class="col-12 col-xl-11 col-xxl-10">
				<div class="banner_inner  text-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
					<h1 class="hero-title mb-lg-3 mt-lg-4">Welcome to <b>viaENS</b></h1>
<!-- 					<p class="hero-subtitle">viaENS helps brands in regulated and high-competition markets earn high-authority editorial backlinks that improve search visibility, organic traffic, and rankings — with fully transparent execution and no upfront service fees.</p>
					 -->
					<a href="<?php echo home_url('/viaens-contact-us'); ?>" class="btn-common btn--lg btn-common-primary popupform mt-5 mx-auto">
						<span>Book a call with us</span>
											<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
											</span>
				</a>
				</div> 
				<div class="banner_image mt-5">
					 <img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/about_us_banner_1.webp" alt="Banner Image">
				</div>
				<h5 class="text-center"><span style="color: #0085ff">Trusted by</span> iGaming, fintech, SaaS, VPN, and global digital markets.</h5>
			</div>
		</div>
	</div>
</section>
<section class="section section-About_viaENS">
	<div class="container container--narrow">
		<div class="section__head text-center">
			<h2><span class="text-primary">About viaENS</span></h2>
			<p>viaENS is a digital PR and authority link building partner focused on helping brands grow in highly competitive and regulated industries.
				We build authority through high-quality editorial placements on trusted publishers, using transparent, white-hat outreach systems designed for long-term SEO performance.</p>
			<div class="focus_content">
				<h5><span style="color: #0085ff">Our focus is simple</span> — stronger rankings, higher authority, and sustainable organic growth.</h5>
			</div>
		</div>
		<div class="Core_Principles">
			<h3>Our Core Principles</h3>
			<div class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-3 mobile_scroll">
				<div class="col">
					<div class="Core_card">
						<div class="card_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/principal1.webp" alt="icon">
						</div>
						<h4>Accountability</h4>
						<p>Every campaign starts with a competitive SEO authority audit.</p>
					</div>
				</div>
				<div class="col">
					<div class="Core_card">
						<div class="card_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/principal2.webp" alt="icon">
						</div>
						<h4>Empathy</h4>
						<p>Placements come from direct outreach to real publications, not marketplaces</p>
					</div>
				</div>
				<div class="col">
					<div class="Core_card">
						<div class="card_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/principal3.webp" alt="icon">
						</div>
						<h4>Relationship</h4>
						<p>No PBNs. No link farms. Only trusted editorial publishers.</p>
					</div>
				</div>
				<div class="col">
					<div class="Core_card">
						<div class="card_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/principal4.webp" alt="icon">
						</div>
						<h4>Transparency</h4>
						<p>You see original publisher invoices with zero hidden markup</p>
					</div>
				</div>
				<div class="col col-12">
					<div class="Core_card">
						<div class="card_icon">
							<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/pri_5.svg" alt="icon">
						</div>
						<h4>ROI</h4>
						<p>Link velocity is built for stable, long-term ranking growth.</p>
					</div>
				</div>
			</div>
		</div>
		
	</div>
</section>
<section class="section section-Results">
	<div class="container container--narrow">
		<div class="section__head text-center">
			<h2>Results We’re Proud Of</h2>
		</div>
		<div class="Core_Results">
			<div class="row row-cols-1 row-cols-lg-3 row-cols-xl-4 g-4 justify-content-center">
				<div class="col">
					<div class="Results_card">
						<h3>100 <sup>+</sup></h3>
						<p>Industries served including regulated and high-CPC niches</p>
					</div>
				</div>
				<div class="col">
					<div class="Results_card">
						<h3>4-8 <sup>Weeks</sup></h3>
						<p>Average time to first live editorial placement</p>
					</div>
				</div>
				<div class="col">
					<div class="Results_card">
						<h3>500 <sup>+</sup></h3>
						<p>SEO & Digital PR campaigns delivered globally</p>
					</div>
				</div>
				<div class="col">
					<div class="Results_card">
						<h3>50M <sup>+</sup></h3>
						<p>Estimated organic visits influenced through campaigns</p>
					</div>
				</div>
				<div class="col">
					<div class="Results_card">
						<h3>10K <sup>+</sup></h3>
						<p>Editorial backlinks secured across vetted publishers</p>
					</div>
				</div>
				<div class="col">
					<div class="Results_card">
						<h3>2500 <sup>+</sup></h3>
						<p>Verified publisher domains</p>
					</div>
				</div>
				<div class="col">
					<div class="Results_card">
						<h3>92 <sup>%</sup></h3>
						<p>Client retention rate</p>
					</div>
				</div>
				
			</div>
		</div>
		
	</div>
</section>

<section class="section section-meet_team">
	<div class="container container--narrow">
		<div class="row">
			<div class="col-12 col-xl-7">
				<div class="section__head">
					<h2>Meet the Team</h2>
					<p>A specialist team of SEO strategists, outreach experts, and campaign managers focused on one goal - building real authority for competitive brands.</p>
				</div>
			</div>
		</div>
		<div class="meet-team">
			<div class="row g-3">
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Kanav.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Kanav</h4>
							<p>CEO</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Jatin.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Jatin</h4>
							<p>CRO</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Pankaj.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Pankaj</h4>
							<p>Head of Publisher Partnerships</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Lokesh.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Lokesh</h4>
							<p>Head of Customer Success</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Rahul_kumar.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Rahul Kumar</h4>
							<p>Co-founder</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Arush.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Arush Mahajan</h4>
							<p>Co-founder</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Vatsal.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Vatsal</h4>
							<p>Head of SEO</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Sahil.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Sahil</h4>
							<p>Sr Outreach Specialist	</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Arushi.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Arushi</h4>
							<p>Outreach Specialist</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Manas.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Manas</h4>
							<p>Outreach Specialist</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Srishti.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Srishti</h4>
							<p>Outreach Specialist</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Alok.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Alok</h4>
							<p>SEO Specialist</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Simar.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Simar</h4>
							<p>Delivery Manager</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Silvi.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Silvi</h4>
							<p>HR Manager</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Taran.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Taran</h4>
							<p>Sr Customer Success Specialist</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Rahul.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Rahul Bhat</h4>
							<p>Customer Success Associate</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Ritik.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Ritik</h4>
							<p>Accounts</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Taranpreet.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Taranpreet</h4>
							<p>Outreach Associate</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Abhishek.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Abhishek Kundan</h4>
							<p>Publisher Relations Associate </p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Akhil.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Akhil Sambyal</h4>
							<p>Project Manager</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/anmol.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Anmol</h4>
							<p>Developer</p>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/deepak.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Deepak</h4>
							<p>Outreach Associate</p>
						</div>
					</div>
				</div>
				
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Nischal.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Nischal</h4>
							<p>Outreach Associate</p>
						</div>
					</div>
				</div>
				
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/Varun.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Varun</h4>
							<p>Outreach Associate</p>
						</div>
					</div>
				</div>
				
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/divyadeep.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Divyadeep</h4>
							<p>Outreach Associate</p>
						</div>
					</div>
				</div>
				
				<div class="col-12 col-lg-4 col-xl-3">
					<div class="team_card">
						<div class="card_image">
							<img class="img-fluid w-100" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/neeraj.webp" alt="team">
						</div>
						<div class="team_details">
							<h4>Neeraj</h4>
							<p>Outreach Associate</p>
						</div>
					</div>
				</div>
				
			</div>
		</div>
			 
	</div>
</section>
<section class="section build authority_gap">
	<div class="container container--narrow">
		<div class="row justify-content-center wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
			<div class="col-12">
				<div class="text-center build_box">
					<div class="row">
						<div class="col-12 col-xl-12 col-xxl-8 mx-auto ">
							<div class="section__head mb-3">
								<p class="text-primary mb-2 ready"><span><img src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/star.webp" alt="Star" class="star_icon"> No upfront fees. Pay only for verified live editorial placements</span></p>
								<h2>Ready to Build Real Authority?</h2>
								<p class="m-4">Tell us about your goals and get a structured authority plan within 24 hours.</p>
							</div>
						
							<a href="https://codebrewdev.wpengine.com/viaens-contact-us/" class="btn-common btn--lg btn-common-primary mb-lg-2 mx-auto mt-lg-1">
											<span>Start your Link-building journey</span>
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
