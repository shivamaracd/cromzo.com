<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Business Strategy | crmozo</title>
</head>
<body> 

<?php include ('header.php'); ?>
		
	
		<!-- Breadcrumb -->
		<div class="breadcrumbs overlay" style="background: linear-gradient(rgb(140 123 122 / 43%), rgb(80 102 120 / 56%)), url('img/business.jpg') fixed center center;">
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
							<div class="bread-title"><h2>Business Stratrgy</h2></div>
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
											<h2 class="blog-title text-center">"A tactic refers to the specific actions taken to reach the set goals in line with the strategy."</h2>
											<p>The success of any business is determined by the effectiveness of the strategy it follows. A strategy explains how a company plans to compete in a market and how it intends to grow at a profit.</p>
											
												<div class="col-12">
													<h5>Levels of business strategies</h5>
													<ul>
														<li>Corporate Level</li>
														<li>Business Level</li>
														<li>Functional Level</li>
													</ul>
												</div>

											<div class="col-12" style="margin-top: 45px;">
											<p>Why is having a business strategy important?</p>
											<p>The existence of a strategy is a critical success factor for any business.</p>
											<p>Essentially, it reflects the strengths and weaknesses of the company and answers how the company plans to respond to the threats and opportunities in the market in which it operates.</p>
										    <p>A strategy takes into account the resources at hand and how to best deploy them to achieve its set objectives.</p>
										    <p>That’s why a strategy is often called the lighthouse for a company’s management: It aligns the efforts of all functional departments and gives its employees a Northstar that guides their daily decision making.</p>
										    <p>The absence of such a blueprint would lead to disordered actions in each department, limiting the organisation’s effectiveness as a whole. This incoherence always results in a loss of competitive power that will be exploited in the market.</p>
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
						
										
										<!-- Comment Form -->
										<form class="form" method="POST" action="manage-data">
											<div class="row">
												<input type="hidden" name="service" value="Business Strategy">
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

