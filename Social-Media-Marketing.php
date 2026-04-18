<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Social Media Marketing | crmozo</title>
</head>
<body> 

<?php include ('header.php'); ?>
	
	
		<!-- Breadcrumb -->
		<div class="breadcrumbs overlay" style="background: linear-gradient(rgb(140 123 122 / 43%), rgb(80 102 120 / 56%)), url('img/social_media_marketing.jpg') fixed center center;">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="bread-inner">
							<!-- Bread Menu -->
							<div class="bread-menu">
								<ul>
									<li><a href="index">Home</a></li>
									<li><a href="#">Our Services</a></li>
								</ul>
							</div>
							<!-- Bread Title -->
							<div class="bread-title"><h2>Social Media Marketing</h2></div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--/ End Breadcrumb -->



		
		<!--  Single -->
		<section class="news-area archive blog-single section-padding">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-10 offset-lg-1 col-md-10 offset-md-1 col-12">
						<div class="row">
							<div class="col-12">
								<div class="blog-single-main">
									<div class="blog-detail">
										<!-- News meta -->	
										<h2 class="blog-title text-center">“Most of our today’s generation believe in social media platform more than anything. Social media platforms are now a major marketing destination..!”</h2>
										<p>Social Media Marketing is the process where you market and promote your brand on various social media platforms. Social Media marketing services help you to interact with your online community and you can promote your services and products online. Promotions will help you to get thousands of leads from reliable social media marketing services. We have marketing experts who can make your business profile on social media platforms and generate more business, Run qualified ads and promote your business online. Social media marketing helps your business to grow online faster and effectively way.  We have different packages of social media platforms according to the business performance to make the presence of your business on various platforms. Online lead generation, ad creations, and promotions make your business faster growing and generate leads quicker. </p>
										
											
										<div class="col-12" style="margin-top: 45px;">
												
												<p>Follow are the packages of various social media platforms. All plans are depend on the scale of your business.</p>
												
												<ul>
													<li>Facebook  Marketing  Packages</li>
													<li>Instagram  Marketing  Packages</li>
													<li>LinkedIn Marketing Packages</li>
													<li>Twitter Marketing Packages</li>
													<li>Youtube Marketing Packages </li>
												</ul>
											</div>
									</div>
								</div>
							</div>
						</div>



						<div class="row container">
							<div class="col-12">
								<div class="blog-comments-form">
									<div class="bottom-title">
										<h2>CONTACT US</h2>
										<p>All fields marked with an asterisk (*) are required </p>
									</div>
									 <?php

							                   if(isset($_SESSION['mesg'])){

							                   	?>

							                   	<div id="error_message">
				                                     
				                                  <?php echo $_SESSION['mesg']; ?>

							                   	</div>

							                   	<?php

							                        }
							                        else
							                        { 
							                          echo $_SESSION['mesg'] = "";
							                        }
							                      ?> 
								  
								   <form class="form" method="POST" action="manage-data">
											<div class="row">
												<input type="hidden" name="service" value="Social Media Marketing">
												<div class="col-lg-4 col-md-4 col-12">
													<div class="form-group">
														<label>Your Name<span>*</span></label>
														<input type="text" name="name" required="required">
													</div>
												</div>
												<div class="col-lg-4 col-md-4 col-12">
													<div class="form-group">
														<label>Your Email<span>*</span></label>
														<input type="email" name="email" required="required">
													</div>
												</div>
												<div class="col-lg-4 col-md-4 col-12">
													<div class="form-group">
														<label>Your Phone<span>*</span></label>
														<input type="number" name="phone" required="required">
													</div>
												</div>
												<div class="col-12">
													<div class="form-group">
														<label>Your Comment<span>*</span></label>
														<textarea name="comment" rows="6"></textarea>
													</div>
												</div>
												<div class="col-12">
													<div class="form-group button">	
														<button type="submit" name="service_data" class="switch-btn primary effect">Send  Message<i class="fa fa-paper-plane"></i></button>
													</div>
												</div>
											</div>
										</form>
									<!--/ End Comment Form -->
								</div>
							</div>							
						</div>							
					</div>		
				</div>
			</div>
		</section>	
		<!--/ End Services -->


<?php include('footer.php'); ?>
