<?php
use app\models\Project;
use app\models\Task;
?>
<section class="welcome-page">



	<div class="bg-gray-light padding-all">
		<h1 class="text-center welcome-banner">Welcome to jiPanel</h1>

	</div>


</section>


<div role="tabpanel" class="tab-pane active" id="description">
	<div class="desc-container">
		<div class="desc-inner">
			<div class="row">
				<div class="col-md-4 col-sm-6 col-xs-12">
					<div class="trip-detail bg-white">
						<h1 class="text-center travel-head">User Detail</h1>
						<ul class="list-unstyled">
							<li><label>Id:</label><span><?= $user->id?></span></li>
							<li><label>Full Name:</label><span><?= $user->full_name?></span></li>
							<li><label>Email:</label><span><?= $user->email?></span></li>
							<li><label>Roles:</label><span><?= $user->getRoleOptions($user->role_id)?></span></li>
							<li><label>Created On:</label><span><?= $user->created_on?></span></li>

						</ul>
					</div>
				</div>
				<div class="col-md-8 col-sm-6 col-xs-12">
					<div class="about-trip clearfix">
						<h1 class="text-center travel-head">We Have Completed</h1>
						<div class="counter clearfix">
							<div class="">
								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
									<div class="employees">
										<p class="counter-count"><?php 	echo Project::find ()->count ();?></p>
										<p class="employee-p">Projects</p>
									</div>
								</div>

								<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
									<div class="employees">
										<p class="counter-count"><?= Task::find ()->count ();?></p>
										<p class="customer-p">Task</p>
									</div>
								</div>


							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="trip-desc bg-white">
					<div class="trip-testimonials">
						<h1 class="text-center travel-head">Project Description</h1>

						<p>jiPanel create a wonderful software platform that directly
							promote a commercial message to a group of people using
							email.jiPanel create a wonderful software platform that directly
							promote a commercial message to a group of people using
							email.jiPanel create a wonderful software platform that directly
							promote a commercial message to a group of people using
							email.jiPanel create a wonderful software platform that directly
							promote a commercial message to a group of people using
							email.jiPanel create a wonderful software platform that directly
							promote a commercial message to a group of people using
							email.jiPanel create a wonderful software platform that directly
							promote a commercial message to a group of people using email.</p>


					</div>
				</div>

			</div>
		</div>
	</div>
	</div>
	<script type="text/javascript">
    $('.counter-count').each(function () {
        $(this).prop('Counter',0).animate({
            Counter: $(this).text()
        }, {
            duration: 5000,
            easing: 'swing',
            step: function (now) {
                $(this).text(Math.ceil(now));
            }
        });
    });
  </script>