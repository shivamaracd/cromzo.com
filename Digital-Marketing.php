<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Digital Marketing | crmozo</title>
</head>
<body> 

<?php include ('header.php'); ?>
		
		
		<!-- Breadcrumb -->
		<div class="breadcrumbs overlay" style="background: linear-gradient(rgb(140 123 122 / 43%), rgb(80 102 120 / 56%)), url('img/digital_market.jpg') fixed center center;">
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
							<div class="bread-title"><h2>Digital Marketing</h2></div>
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
										<h2 class="blog-title text-center">"We introduce your targeted audience to explore your business & generate revenue for you"</h2>

											<div class="col-12">
												<h5>Why Digital Marketing Services are important for the company?</h5>
												<p>As Compared to traditional advertising services, digital marketing services are much more effective in helping businesses to reach their target audience. </p>
												
												<ul>
													<li>Digital Marketing is Cost Effective</li>
													<li>Better Lead Generation</li>
													<li>Highly Responsive</li>
													<li>Digital Marketing is Measurable</li>
													<li>Target exact Audience</li>
													<li>Maximum reach to customers in less time.</li>
													<li>Make your company a brand</li>
													<li>Explore your business on online platforms</li>
													<li>We introduce your targeted audience to you</li>
												</ul>
											</div>

											<p class="mt-3">Company name is one of the biggest & finest digital marketing companies that helped more than 400 companies worldwide to meet their best suitable clients. Our strategies are to meet your business to the online world are remarkable. We work step by step as per our plan and commitments. We try out best to meet with your audience at minimal prices. Our team of experts provides you the timely analytical updates on your work as per the packages. We are helping our clients with the best marketing plans and quality of work worldwide. </p>

											<p class="mt-3">Our company can innovate and execute the best suitable designs for the different marketing platforms like Facebook, Twitter, LinkedIn, YouTube, Pinterest, Instagram, and many more. </p>

                                        <h2 class="blog-title text-center">"Result-oriented SEO service in India & Abroad"</h2>

										<div class="col-12" style="margin-top: 45px;">
												
												<p>Now, you can introduce more organic traffic on your website to get targeted customers and helps you to grow your business immensely.  We are continuously growing with well-experienced teams and a better approach to walk ahead step by step with every solution. We continuously work on your website to keep it on top Google ranking. If you want to grow online then get ready to start with our minimal plan of SEO to grow on Google ranking, get more calls and views of your website. We will that a better website is the strength of any type of business and reaching to your targeted audience is one of the achievements of any company. </p>

												<h2 class="blog-title text-center mb-5">“Don’t wait to introduce your company to the world.’ Let’s get started now..!”</h2>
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
												<input type="hidden" name="service" value="Digital marketing">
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
