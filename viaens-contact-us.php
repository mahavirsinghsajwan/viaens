<?php
/**
 * Template Name: Viaens Contact US
 *
 */
?>

<?php get_header('viaens'); ?>
<style>  

	.hero-section{background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/about_us_banner.webp");background-repeat: no-repeat; background-position: center; background-size: cover;padding-bottom:calc(1rem + 1vw);}
	.hero-title{font-weight: normal;}

	.authority-form {width:100%; background:#f5f5f5; border-radius:24px; padding:35px 30px; box-shadow:0 10px 30px rgba(0,0,0,0.15);}
	.authority-form h3 {line-height:1.1; color:#000; margin-bottom:30px;}
	.custom-field {position:relative; margin-bottom:30px;}
	.custom-field label {position:absolute; top:-9px; left:18px; background:#f5f5f5; padding:0 8px; font-size:15px; color:#b0b0b0; z-index:2;}
	.custom-field .form-control, .custom-field .form-select {height:64px; border:1.5px solid #cfcfcf; border-radius:14px; background:transparent; padding:20px 18px 10px; font-size:20px; color:#222; box-shadow:none;}
	.authority-form button.submit-btn {width:100%; justify-content:center;     margin-top: 20px !important;}
	.custom-field .form-select {height:64px; border:1.5px solid #cfcfcf; border-radius:14px; background-color:transparent; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' fill='none' viewBox='0 0 24 24'%3E%3Cpath d='M6 9l6 6 6-6' stroke='%23b3b3b3' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 18px center; background-size:18px; padding:20px 50px 10px 18px; font-size:20px; color:#222; box-shadow:none; appearance:none; -webkit-appearance:none; -moz-appearance:none;}
	.custom-field .form-control:focus, .custom-field .form-select:focus {border-color:#0d6efd; box-shadow:none;}
	.form-note {text-align:center; margin-top:22px; color:#777; font-size:15px; line-height:1.7;}
	.Core_card {border-radius:8.7px; border:solid 2.2px rgba(1, 140, 255, 0.2); background-image:linear-gradient(to bottom, rgba(0, 78, 156, 0.2), rgba(0, 0, 0, 0.4)); text-align:center; padding:calc(1rem + 0.22vw);}
	.card_icon {border-radius:29.2px; border:solid 0.7px #018cff; background-color:rgba(1, 140, 255, 0.11); width:48px; height:48px; justify-content:center; align-items:center; display:inline-flex; margin-bottom:10px;}
	.banner_cards {margin-top: 2rem;}
	.Core_card h4 {font-size:18px;font-weight: normal;}
	.Core_card a {font-size:14px; color:#fff; text-decoration:none;}
	.Core_card p {font-size:14px; color:#fff; margin-bottom:0;}
	.timeline-wrapper {position:relative;}
	.timeline-wrapper::before {content:""; position:absolute; top:6px; left:0; width:100%; height:1px; background:#bcc4cc;}
	.timeline-item {position:relative; padding-top:40px;}
	.timeline-dot {width:30px; height:30px; background:#b3ddff; border-radius:50%; position:absolute; top:-9px; left:0;}
	.timeline-dot::before {content:""; position:absolute; width:9px; height:9px; background:#018cff; border-radius:50%; top:50%; left:50%; transform:translate(-50%, -50%);}
	.timeline-content {font-size:24px; line-height:1.45; font-weight:600; color:#000;}
	.process-section {background:#e0ecf8; overflow:hidden;}
	
	.Delivered-wrapper{background: url("<?php echo get_stylesheet_directory_uri(); ?>/viaens/Delivered_CTA_bg.webp");background-repeat: no-repeat; background-position: center; background-size: cover;display: flex;align-items: center;padding: calc(2rem + 2vw) calc(1.4rem + 1vw);color: #fff;border-radius: 20px;margin-top: calc(3rem + 3vw);column-gap: 1rem;justify-content: space-between;}
	.Delivered-wrapper h2{margin-bottom:0}
	
	@media (min-width:768px){
		.Delivered_head {width: calc(100% - 250px);}

	}
	
	
		@media (min-width:1400px){
		section.process-section {
			margin-top: calc(-8rem - 5rem);
			padding-top: calc(5rem + 5rem);
		}
		.authority-form h3 {font-size:36px;}

	}

		
	@media (max-width:1500px){
		.timeline-content {font-size: 18px;}
		.custom-field .form-control, .custom-field .form-select {
    height: 55px;  font-size: 16px;}
		.form-note { font-size: 14px;}
		    
	}
	


	@media (max-width:767px){
		.authority-form {padding:28px 20px; border-radius:20px;}		
		.custom-field .form-control, .custom-field .form-select {height:58px; font-size:16px;}	
		.Core_card {padding: calc(0.5rem + 0.22vw);}
		.contact_banner_form {margin-top: 2rem;}
		.timeline-content {padding-left: 40px;}
		.timeline-dot {top: 25px;}
		.timeline-item {padding-top: 25px;}
		.Delivered-wrapper {flex-wrap: wrap;row-gap: 1.5rem;padding: calc(1rem + 1vw) calc(1rem + 1vw);}
		.timeline-item:after {content: ""; position: absolute;top: 30px; left: 15px; width: 1px;  height: 100%;  background: #bcc4cc;}
		.timeline-wrapper::before, .no-border:after {display:none;}
		.timeline-dot { z-index: 9;}
		.hero-section { padding-bottom: 3.5rem;}

	}

</style>

<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->
<section class="section hero-section text-white">
	<div class="container container--narrow">
		<div class="row">
			<div class="col-12 col-md-6 col-lg-6 col-xl-6">
				<div class="banner_inner wow animate__animated animate__fadeIn"  data-wow-duration="1s"  data-wow-delay="0.2s">
					<h1 class="hero-title mb-lg-3">Let's Build Your Authority Strategy for <b class="text-primary">Sustainable Organic Growth.</b></h1>	
				</div> 
				<!-- mobile show -->
					<div class="contact_banner_form d-block d-md-none">
					<div class="authority-form">
						<h3>Start Your Authority Strategy</h3>
						<form>
							<div class="custom-field">
								<label>Full Name</label>
								<input type="text" class="form-control" value="Lakhwinder">
							</div>
							<div class="custom-field">
								<label>Work Email</label>
								<input type="email" class="form-control" value="Lakhwinder121@gmail.com">
							</div>
							<div class="custom-field">
								<label>Agency Name</label>
								<input type="text" class="form-control" value="ViaEns">
							</div>
							<div class="custom-field">
								<label>Website URL</label>
								<input type="text" class="form-control" value="www.viqEns.com">
							</div>
							<div class="custom-field">
								<label>Primary Niche</label>
								<select class="form-select">
									<option selected disabled></option>
									<option>SEO</option>
									<option>Marketing</option>
									<option>Development</option>
								</select>
							</div>
							<div class="custom-field">
								<label>How Can We Help You?</label>
								<select class="form-select">
									<option selected disabled></option>
									<option>Consultation</option>
									<option>SEO Services</option>
									<option>Web Development</option>
								</select>
							</div>
							<button type="submit" class="submit-btn btn-common btn--lg btn-common-primary popupform mt-5 mx-auto">
								<span>Submit Enquiry</span>
								<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
								</span>
							</button>
							<div class="form-note">
								NDA available on request · Complete confidentiality guaranteed ·<br>
								All qualified enquiries receive a response within 24 business hours.
							</div>
						</form>

					</div>
				</div>
				<div class="banner_cards">
					<div class="row row-cols-2 row-cols-lg-2 g-3">
						<div class="col">
							<div class="Core_card">
								<div class="card_icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/contact_icon_1.svg" alt="icon">
								</div>
								<h4>Message Us</h4>
								<a href="mailto:business@viaens.com">business@viaens.com</a>
							</div>
						</div>
						<div class="col">
							<div class="Core_card">
								<div class="card_icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/contact_icon_2.svg" alt="icon">
								</div>
								<h4>Call Us!</h4>
								<a href="tell">(01) 0000 0000</a>
							</div>
						</div>
						<div class="col">
							<div class="Core_card">
								<div class="card_icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/contact_icon_3.svg" alt="icon">
								</div>
								<h4>Address</h4>
								<p>Signature Tower, NH 44, Sainik Colony, Jammu, Jammu & Kashmir, India</p>
							</div>
						</div>
						<div class="col">
							<div class="Core_card">
								<div class="card_icon">
									<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/viaens/contact_icon_4.svg" alt="icon">
								</div>
								<h4>Global Reach</h4>
								<p>Serving clients across US, UK, EU, AU, and regulated markets worldwide.</p>
							</div>
						</div>
					</div>
					
					
				</div>
				
			</div>
			<div class="col-12 col-md-6  col-lg-6 col-xl-6 col-xxl-5 offset-xxl-1 d-none d-md-block">
				<div class="contact_banner_form">
					<div class="authority-form">
						<h3>Start Your Authority Strategy</h3>
						<form>
							<div class="custom-field">
								<label>Full Name</label>
								<input type="text" class="form-control" value="Lakhwinder">
							</div>
							<div class="custom-field">
								<label>Work Email</label>
								<input type="email" class="form-control" value="Lakhwinder121@gmail.com">
							</div>
							<div class="custom-field">
								<label>Agency Name</label>
								<input type="text" class="form-control" value="ViaEns">
							</div>
							<div class="custom-field">
								<label>Website URL</label>
								<input type="text" class="form-control" value="www.viqEns.com">
							</div>
							<div class="custom-field">
								<label>Primary Niche</label>
								<select class="form-select">
									<option selected disabled></option>
									<option>SEO</option>
									<option>Marketing</option>
									<option>Development</option>
								</select>
							</div>
							<div class="custom-field">
								<label>How Can We Help You?</label>
								<select class="form-select">
									<option selected disabled></option>
									<option>Consultation</option>
									<option>SEO Services</option>
									<option>Web Development</option>
								</select>
							</div>
							<button type="submit" class="submit-btn btn-common btn--lg btn-common-primary popupform mt-5 mx-auto">
								<span>Submit Enquiry</span>
								<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
								</span>
							</button>
							<div class="form-note">
								NDA available on request · Complete confidentiality guaranteed ·<br>
								All qualified enquiries receive a response within 24 business hours.
							</div>
						</form>

					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section process-section">
	<div class="container container--narrow">
		<div class="section__head">
			<h2>What Happens Next</h2>			
		</div>
	</div>
	<div class="timeline-wrapper">
		<div class="container container--narrow">
			<div class="row">

				<div class="col-lg-3 col-md-3">
					<div class="timeline-item mob-time">
						<div class="timeline-dot"></div>

						<div class="timeline-content">
							Once you submit your enquiry, you receive
						</div>
					</div>
				</div>

				<div class="col-lg-3 col-md-3">
					<div class="timeline-item">
						<div class="timeline-dot"></div>

						<div class="timeline-content">
							A structured authority gap analysis
						</div>
					</div>
				</div>

				<div class="col-lg-3 col-md-3">
					<div class="timeline-item">
						<div class="timeline-dot"></div>

						<div class="timeline-content">
							A preliminary publisher shortlist matched to your niche
						</div>
					</div>
				</div>

				<div class="col-lg-3 col-md-3">
					<div class="timeline-item no-border">
						<div class="timeline-dot"></div>

						<div class="timeline-content">
							A campaign outline with recommended link velocity and geo-targeting for authority-building campaigns
						</div>
					</div>
				</div>

			</div>

		</div>
	</div>
	<div class="container container--narrow">
	<div class="Delivered-wrapper">
		<div class="Delivered_head">
			<h2>Delivered within 24 business hours.</h2>
		</div>
		<button  class=" btn-common btn--lg btn-common-primary popupform">
			<span>Get In Touch</span>
			<span class="button-icon-container arrow-white"><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 fill-btn-hover-content transition-all motion-reduce:transition-none duration-500 ease-in-out group-hover:ml-0 -ml-8 mr-0"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg><svg width="20px" height="20px" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" class="shrink-0 mx-0 fill-btn-content"><g fill="#fff"><path fill-rule="evenodd" clip-rule="evenodd" d="M13.085 10.8333L9.42356 14.5731C9.04929 14.9553 9.04929 15.5667 9.42356 15.949C9.8092 16.3429 10.4433 16.3429 10.8289 15.949L15.965 10.703C16.345 10.3148 16.345 9.68553 15.965 9.29737L10.8289 4.05105C10.4433 3.65715 9.80921 3.65713 9.42356 4.05101C9.04928 4.43328 9.04926 5.04462 9.42352 5.42691L13.0847 9.16666L4.58333 9.16666C4.1231 9.16666 3.75 9.53976 3.75 10C3.75 10.4602 4.1231 10.8333 4.58333 10.8333L13.085 10.8333Z"></path></g></svg>
			</span>
		</button>
		</div>
	</div>
		
</section>


<?php get_footer('viaens'); ?>