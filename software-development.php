<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Software Development | crmozo</title>

</head>
<body> 

<?php include ('header.php'); ?>
	
		<!-- Breadcrumb -->
		<div class="breadcrumbs overlay" style="background: linear-gradient(rgb(140 123 122 / 43%), rgb(80 102 120 / 56%)), url('img/software_develop.jpg') fixed center center;">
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
							<div class="bread-title"><h2>Software Development</h2></div>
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
										<h2 class="blog-title text-center">"On the contrary, coding is far from that!"</h2>
										<p>Software development refers to a set of computer science activities dedicated to the process of creating, designing, deploying and supporting software.</p>
										<p>Software development methodology implies dividing the workload into specific segments for its faster management. It also describes management methods used to increase the delivery efficiency, cooperation between development, design, testing, and other teams, as well as the product owner. Methodologies also regulate the participation of involved parties outside of the team, like clients and stakeholders. Project participants know how and when to control the project without interfering with the team.</p>
										<p>Software itself is the set of instructions or programs that tell a computer what to do. It is independent of hardware and makes computers programmable. There are three basic types:</p>
											<div class="col-12">
												<h5>Some Notes:</h5>
												<ul>
													<li>Requirements analysis and specification</li>
													<li>Design and development</li>
													<li>Testing</li>
													<li>Deployment</li>
													<li>Maintenance and support</li>
												</ul>
											</div>


									<div class="col-12" style="margin-top: 45px;">
										<p>Software development process steps can be grouped into the phases of the lifecycle, but the importance of the lifecycle is that it recycles to enable continuous improvement. For example, user issues that surface in the maintenance and support phase can become requirements at the beginning of the next cycle.</p>
        
												<h5>Key features of effective software development</h5>
												<ul>
													<li>Artificial intelligence (AI)</li>
													<li>Cloud-native development</li>
													<li>Cloud-based development</li>
													<li>Blockchain</li>
													<li>Low code</li>
													<li>Analytics</li>
													<li>Model Based Systems Engineering (MBSE)</li>
													<li>Mobile</li>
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
													<input type="hidden" name="service" value="Software Development">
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