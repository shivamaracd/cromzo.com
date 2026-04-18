<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Website Development | crmozo</title>
</head>
<body> 

<?php include ('header.php'); ?>

		<!-- Breadcrumb -->
		<div class="breadcrumbs overlay" style="background: linear-gradient(rgb(140 123 122 / 43%), rgb(80 102 120 / 56%)), url('img/redesign.jpg') fixed center center;">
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
							<div class="bread-title"><h2>Website Development</h2></div>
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
										<h2 class="blog-title text-center">"Whatever aspect of web development attracts you; we have programs that can help you reach your goals"</h2>
										<p>At Company name we develop mobile responsive and SEO-friendly websites to meet your expectations. We are the leading brand for website development in India. We provide you the best structure of development at reasonable rates. We work on your ideas with the help of our innovation.  We build attractive, well-performed, and well-structured websites which help your viewers to stay on the website for a long. Web design determines the look and feels of a website, while web development determines how it functions and its responsiveness it. A good website helps you to generate more revenue.</p>
										<p>A professional website development company knows the value of a user-friendly and mobile responsive website. We have experts of website developers who have good knowledge and experience in developing the website. Along with the developers we have a whole team who help In building website designers, testers, content writers, SEO experts who work together to make your website user-friendly and SEO-friendly. Always go with the professionals for better outcomes.</p>
										
											<div class="col-12">
												<h5>We use the latest technology like- PHP, NET, JSP, HTML, WORDPRESS, MAGENTO, JAVA, JOOMLA, SHOPIFY, ZYRO, ASP.NET. Linux, Apache, MySQL,  etc.</h5>
												<p>A company who understands your business and analysis your need can only develop the website as per your satisfaction. There are many benefits to have a good website Development Company few of them are listed below.</p>
												
												<ul>
													<li>Your online business identity</li>
													<li>Easy to make changes</li>
													<li>User friendly</li>
													<li>Speedy</li>
													<li>Increase revenue</li>
													<li>Increase your market reach</li>
													<li>Reduce offline advertisement cost</li>
													<li>Find your targeted audience</li>
													<li>Display your business online.</li>
												</ul>
											</div>

										<div class="col-12" style="margin-top: 45px;">
												<h5>Choose a website according to your business requirements</h5>
												
												<ul>
													<li>Static/Informative Website</li>
													<li>Responsive Website</li>
													<li>Business website</li>
													<li>Ecommerce Website</li>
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
													<input type="hidden" name="service" value="Website Development">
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
