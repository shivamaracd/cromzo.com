<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Graphic Design | crmozo</title>
</head>
<body> 

<?php include ('header.php'); ?>
		
		
		<!-- Breadcrumb -->
		<div class="breadcrumbs overlay" style="background: linear-gradient(rgb(140 123 122 / 43%), rgb(80 102 120 / 56%)), url('img/graphicdesign.jpg') fixed center center;">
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
							<div class="bread-title"><h2>Graphic Designing</h2></div>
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
										<h2 class="blog-title text-center">"Attractive and creative design empower your brand"</h2>
										<p>crmozo is providing you the services of graphic designing for many years at a reasonable price. We are making our clients happy with our attractive and creative designs. We always believe in our client’s satisfaction and understand their need. If you’re looking for anything in terms of designing for your company then you are in the right place. Our experts will definitely understand your requirement and give you the best and unexpected outcomes.</p>
										
											<div class="col-12">
												<h5>crmozo work for designing & Implementation</h5>
												<ul>
													<li>Visual identity graphic design</li>
													<li>Marketing & advertising graphic design</li>
													<li>User interface graphic design</li>
													<li>Publication graphic design</li>
													<li>Packaging graphic design</li>
													<li>Motion graphic design</li>
													<li>Environmental graphic design</li>
													<li>Art and illustration for graphic design</li>
													<li>Motion graphics design</li>
													<li>User experience (UX) design</li>
												</ul>
											</div>

									<h2 class="blog-title text-center">“Empathize- Define- Ideate- Prototype – Test”</h2>

										<div class="col-12" style="margin-top: 45px;">
												<p>Empathize is the first stage in the designing part of crmozo by doing this we work for research on engaging people to buy our art methodology. We work on ideas to make the design unique & attentive that terrific stable at the points. By doing this we get to observe real users, also analyze what user’s demand how you approach the interested audience you get to know by Nautics art which already successful our existing clients, also sharing the audience a successful story by art & innovation. Our specialized team is also pivotal to user-centered design and user experience (UX) design. Our design team remains aware of users’ realities and is passionate about helping real people & solves real problems through their arts.</p>


												<p>We have a team of experts in design who use different techniques to develop empathy. They develop an unexpected insight according to the user's needs and choices.</p>
                                                
                                          <h2 class="blog-title text-center">“Our design attract your customer towards your brand”</h2>

												<h5>Our graphic designing services of crmozo includes:</h5>
												<ul>
													<li>Logo Design</li>
													<li>PowerPoint Design</li>
													<li>PDF Design</li>
													<li>Banner Design</li>
													<li>Poster Design</li>
													<li>Business Cards</li>
													<li>Template Designing</li>
													<li>Catalogue Design</li>
													<li>Podcast Design</li>
													<li>InfoGraphic Design</li>
													<li>3D Design</li>
													<li>Vector Design</li>
													<li>Illustration Design</li>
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
												<input type="hidden" name="service" value="Graphic Designing">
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
														<button type="submit"  name="service_data"  class="switch-btn primary effect">Send  Message<i class="fa fa-paper-plane"></i></button>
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
