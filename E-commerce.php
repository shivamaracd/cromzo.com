<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Ecommerce | crmozo</title>
</head>
<body> 

<?php include ('header.php'); ?>
	
	
		<!-- Breadcrumb -->
		<div class="breadcrumbs overlay" style="background: linear-gradient(rgb(140 123 122 / 43%), rgb(80 102 120 / 56%)), url('img/Ecommerce_Development.jpg') fixed center center; ">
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
							<div class="bread-title"><h2>Ecommerce Development</h2></div>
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
										<h2 class="blog-title text-center">"Make your business more accessible and user friendly"</h2>
										<p>We develop and designs customize the mobile applications for the IOS and Android platforms as per the need of your business. We have developed many applications in different categories.  We have experts in android and IOS application development who have a good number of experiences in application development. We are experts in using AL and ML technologies to develop mobile applications.</p>
										
											<div class="col-12">
												<h5>Reason to have Mobile Application</h5>
												<p>As day by day, everyone is getting more digitally strong, everything is becoming easier and handier. 90% of people who have smartphones spend their maximum time on using the phone and want to everything of use in it. So, we all are very much friendly about the benefits of mobile applications. A few of them are following:</p>
												
												<ul>
													<li>Easy to access</li>
													<li>More reliable</li>
													<li>Engage more customers</li>
													<li>More value to your customers</li>
													<li>Improve customer loyalty</li>
													<li>Utilize Social Media Channels</li>
													<li>Offer Instant and better customer services</li>
													<li>Security and scalability</li>
												</ul>
											</div>

										<div class="col-12" style="margin-top: 45px;">
												
												<p>We develop mobile applications for the two platforms Android Mobile application and IOS Mobile Application. For the better performance of your application and give you a better functionality. We engage experienced developers and good designers for your applications. There will be many reasons to develop the application for the good and experienced company. For the better design of the application.</p>
												
												<ul>
													<li>Better Functionality</li>
													<li>Easy to market</li>
													<li>Good support</li>
													<li>Speedy and simple</li>
													<li>Error-free and reliable</li>
													<li>Fully tested</li>
													<li>Better maintenance</li>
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
												<input type="hidden" name="service" value="E-commerce">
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

