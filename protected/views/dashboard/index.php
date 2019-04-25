<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\notice\Notices;
use app\models\EmailQueue;
use app\models\Log;
use app\models\User;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use yii\helpers\Url;

?>
<?=Notices::widget(); ?>
<?php //Workflow::widget(); ?>
	<!-- Page header -->
			<div class="page-header page-header-light">
				<div class="page-header-content header-elements-md-inline">
					<div class="page-title d-flex">
						<h4>
							<i class="icon-home2 mr-2"></i> <span
								class="font-weight-semibold">Home</span> - Dashboard
						</h4>
						<a href="#" class="header-elements-toggle text-default d-md-none"><i
							class="icon-more"></i></a>
					</div>

					<div class="header-elements d-none">
						<div class="d-flex justify-content-center">
							<a
								href="<?php
                                    echo Url::toRoute([
                                        '/calendar/index'
                                    
                                    ]);
                                    ?>"
								class="btn btn-link btn-float text-default"><i
								class="icon-calendar5 text-primary"></i> <span>Calender</span></a>
						</div>
					</div>
				</div>

				<div class="breadcrumb-line breadcrumb-line-light">
					<div class="alert alert-success border-0 alert-dismissible padd7">
						<button type="button" class="close padd7" data-dismiss="alert">
							<span>×</span>
						</button>
						<i class="icon-info22"></i>&nbsp; <span
							class="font-weight-semibold"> Employee Referral </span> Bonus
						Program :: APRIL 2019.
					</div>
					<div class="alert alert-success border-0 alert-dismissible padd7">
						<button type="button" class="close padd7" data-dismiss="alert">
							<span>×</span>
						</button>
						<i class="icon-info22"></i>&nbsp; Tools Training Month.
					</div>
				</div>
			</div>
<!-- /page header -->
<div class="content">

				<!-- Quick stats boxes -->
				<div class="row">
					<div class="col-lg-4">

						<!-- Members online -->
						<div class="card bg-indigo-400">
							<div class="card-body">
								<div class="d-flex">
									<h3 class="font-weight-semibold mb-0">3,50</h3>
									<span class="list-icons ml-auto"><i class="icon-task"></i></span>
								</div>

								<div>
									Tasks
									<!-- <div class="font-size-sm opacity-75">489 avg</div> -->
								</div>
							</div>

							<div class="container-fluid">
								<div id="members-online"></div>
							</div>
						</div>
						<!-- /members online -->

					</div>

					<div class="col-lg-4">

						<!-- Current server load -->
						<div class="card bg-pink-400">
							<div class="card-body">
								<div class="d-flex">
									<h3 class="font-weight-semibold mb-0">49</h3>
									<div class="list-icons ml-auto">
										<div class="list-icons-item dropdown">
											<a href="#" class="list-icons-item dropdown-toggle"
												data-toggle="dropdown"><i class="icon-cog3"></i></a>
											<div class="dropdown-menu dropdown-menu-right">
												<a href="#" class="dropdown-item"><i class="icon-sync"></i>OnHold</a>
												<a href="#" class="dropdown-item"><i class="icon-checkmark3"></i>Completed</a>
												<a href="#" class="dropdown-item"><i class="icon-stats-dots"></i>InProgress</a>
												<a href="#" class="dropdown-item"><i class="icon-pencil5"></i>Planning</a>
												<a href="#" class="dropdown-item"><i class="icon-cross3"></i>NotStartedYet</a>
												<a href="#" class="dropdown-item"><i class="icon-file-text2"></i>Maintenance</a>
												<a href="#" class="dropdown-item"><i class="icon-archive"></i>Archived</a>
												<a href="#" class="dropdown-item"><i class="icon-cross2"></i>Failed</a>
											</div>
										</div>
									</div>
								</div>

								<div>All Projects</div>
							</div>

							<div id="server-load"></div>
						</div>
						<!-- /current server load -->

					</div>

					<div class="col-lg-4">

						<!-- Today's revenue -->
						<div class="card bg-blue-400">
							<div class="card-body">
								<div class="d-flex">
									<h3 class="font-weight-semibold mb-0">1</h3>
									<div class="list-icons ml-auto">
										<i class="icon-bubble-lines3"></i>
									</div>
								</div>

								<div>Leave Requests</div>
							</div>

							<div id="today-revenue"></div>
						</div>
						<!-- /today's revenue -->

					</div>
				</div>
				<!-- /quick stats boxes -->



				<!-- Dashboard content -->
				<div class="row">
					<div class="col-xl-8">
						<!-- Support tickets -->
						<div class="card">
							<div class="card-header header-elements-sm-inline">
								<h6 class="card-title">Support tickets</h6>
								<div class="header-elements">
									<a
										class="text-default daterange-ranges font-weight-semibold cursor-pointer dropdown-toggle">
										<i class="icon-calendar3 mr-2"></i> <span></span>
									</a>
								</div>
							</div>

							<div
								class="card-body d-md-flex align-items-md-center justify-content-md-between flex-md-wrap">
								<div class="d-flex align-items-center mb-3 mb-md-0">
									<div id="tickets-status"></div>
									<div class="ml-3">
										<h5 class="font-weight-semibold mb-0">
											14,327 <span
												class="text-success font-size-sm font-weight-normal"><i
												class="icon-arrow-up12"></i> (+2.9%)</span>
										</h5>
										<span class="badge badge-mark border-success mr-1"></span> <span
											class="text-muted">Jun 16, 10:00 am</span>
									</div>
								</div>

								<div class="d-flex align-items-center mb-3 mb-md-0">
									<a href="#"
										class="btn bg-transparent border-indigo-400 text-indigo-400 rounded-round border-2 btn-icon">
										<i class="icon-alarm-add"></i>
									</a>
									<div class="ml-3">
										<h5 class="font-weight-semibold mb-0">1,132</h5>
										<span class="text-muted">total tickets</span>
									</div>
								</div>

								<div class="d-flex align-items-center mb-3 mb-md-0">
									<a href="#"
										class="btn bg-transparent border-indigo-400 text-indigo-400 rounded-round border-2 btn-icon">
										<i class="icon-spinner11"></i>
									</a>
									<div class="ml-3">
										<h5 class="font-weight-semibold mb-0">06:25:00</h5>
										<span class="text-muted">response time</span>
									</div>
								</div>

								<div>
									<a href="#" class="btn bg-indigo-400"><i
										class="icon-ticket mr-2"></i> Create Ticket</a>
								</div>
							</div>
							<div class="table-responsive ticket-table">
								<table class="table text-nowrap">
									<thead>
										<tr>
											<th class="text-center">Active tickets</th>
											<th class="text-center">Resolved tickets</th>
											<th class="text-center">Closed tickets</th>
										</tr>
									</thead>
									<tbody>
										<tr class="table-active table-border-double">
											<td class="text-center">100</td>
											<td class="text-center">99</td>
											<td class="text-center">50</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<!-- /support tickets -->


					<div class="col-xl-4">

						<!-- Progress counters -->
						<div class="row">
							<div class="col-sm-6">

								<!-- Available hours -->
								<div class="card text-center">
									<div class="card-body">

										<!-- Progress counter -->
										<div class="svg-center position-relative"
											id="hours-available-progress"></div>
										<!-- /progress counter -->


										<!-- Bars -->
										<div id="hours-available-bars"></div>
										<!-- /bars -->

									</div>
								</div>
								<!-- /available hours -->

							</div>

							<div class="col-sm-6">

								<!-- Productivity goal -->
								<div class="card text-center">
									<div class="card-body">

										<!-- Progress counter -->
										<div class="svg-center position-relative" id="goal-progress"></div>
										<!-- /progress counter -->

										<!-- Bars -->
										<div id="goal-bars"></div>
										<!-- /bars -->

									</div>
								</div>
								<!-- /productivity goal -->
							</div>
						</div>
						<!-- /progress counters -->
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
						<div class="card">
							<ul
								class="nav nav-tabs nav-tabs-solid nav-justified bg-indigo-400 border-x-0 border-bottom-0 border-top-indigo-300 mb-0">
								<li class="nav-item"><a href="#task"
									class="nav-link font-size-sm text-uppercase active"
									data-toggle="tab"> Tasks (26) </a></li>

								<li class="nav-item"><a href="#project"
									class="nav-link font-size-sm text-uppercase" data-toggle="tab">
										Projects (41) </a></li>

								<li class="nav-item"><a href="#release"
									class="nav-link font-size-sm text-uppercase" data-toggle="tab">
										Today's Release Sheet </a></li>
							</ul>
							<div class="tab-content card-body">
								<div class="tab-pane active fade show" id="task">
									<div class="table-responsive">
										<table class="table table-bordered maintable">
											<thead>
												<tr>
													<th class="small-width">ID</th>
													<th>Title</th>
													<th>Project</th>
													<th>Platform</th>
													<th>Assign To</th>
													<th>Type</th>
													<th>State</th>
													<th>Priority</th>
													<th>Timer Status</th>
													<th>Estimated Time</th>
													<th>Actual Time</th>
													<th>End Date</th>
													<th>Create On</th>
													<th class="text-center" style="width: 100px;">Actions</th>
												</tr>
											</thead>
											<tbody>
												<tr class="odd">
													<td class="small-width">95782</td>
													<td>when modal open then background should be not scroll</td>
													<td>1068-Ayaz App</td>
													<td>Designing</td>
													<td>Manisha Jhandai [ Web Designing/HTML/CSS ]</td>
													<td>Functionality</td>
													<td><span class="badge badge-primary">In Progress</span></td>
													<td>Medium</td>
													<td></td>
													<td>00:30:00</td>
													<td>00:00:00</td>
													<td>2019/04/11</td>
													<td>2019/04/10 11:03:39 AM</td>
													<td class="text-center">
														<div class="list-icons">
															<div class="dropdown">
																<a href="#" class="list-icons-item"
																	data-toggle="dropdown"> <i class="icon-menu9"></i>
																</a>

																<div class="dropdown-menu dropdown-menu-right">
																	<a href="#" class="dropdown-item"><i
																		class="icon-pencil3"></i> Edit</a> <a href="#"
																		class="dropdown-item"><i class="icon-eye"></i> View</a>
																	<a href="#" class="dropdown-item"><i class="icon-trash"></i>
																		Delete</a>
																</div>
															</div>
														</div>
													</td>
												</tr>
												<tr role="row" class="even">
													<td class="small-width">95782</td>
													<td>when modal open then background should be not scroll</td>
													<td>1068-Ayaz App</td>
													<td>Designing</td>
													<td>Manisha Jhandai [ Web Designing/HTML/CSS ]</td>
													<td>Functionality</td>
													<td><span class="badge badge-secondary">Closed</span></td>
													<td>Medium</td>
													<td></td>
													<td>00:30:00</td>
													<td>00:00:00</td>
													<td>2019/04/11</td>
													<td>2019/04/10 11:03:39 AM</td>

													<td class="text-center">
														<div class="list-icons">
															<div class="dropdown">
																<a href="#" class="list-icons-item"
																	data-toggle="dropdown"> <i class="icon-menu9"></i>
																</a>

																<div class="dropdown-menu dropdown-menu-right">
																	<a href="#" class="dropdown-item"><i
																		class="icon-pencil3"></i> Edit</a> <a href="#"
																		class="dropdown-item"><i class="icon-eye"></i> View</a>
																	<a href="#" class="dropdown-item"><i class="icon-trash"></i>
																		Delete</a>
																</div>
															</div>
														</div>
													</td>
												</tr>
												<tr role="row" class="even">
													<td class="small-width">95782</td>
													<td>when modal open then background should be not scroll</td>
													<td>1068-Ayaz App</td>
													<td>Designing</td>
													<td>Manisha Jhandai [ Web Designing/HTML/CSS ]</td>
													<td>Functionality</td>
													<td><span class="badge badge badge-info">Assigned</span></td>
													<td>Medium</td>
													<td></td>
													<td>00:30:00</td>
													<td>00:00:00</td>
													<td>2019/04/11</td>
													<td>2019/04/10 11:03:39 AM</td>

													<td class="text-center">
														<div class="list-icons">
															<div class="dropdown">
																<a href="#" class="list-icons-item"
																	data-toggle="dropdown"> <i class="icon-menu9"></i>
																</a>

																<div class="dropdown-menu dropdown-menu-right">
																	<a href="#" class="dropdown-item"><i
																		class="icon-pencil3"></i> Edit</a> <a href="#"
																		class="dropdown-item"><i class="icon-eye"></i> View</a>
																	<a href="#" class="dropdown-item"><i class="icon-trash"></i>
																		Delete</a>
																</div>
															</div>
														</div>
													</td>
												</tr>

												<tr role="row" class="even">
													<td class="small-width">95782</td>
													<td>when modal open then background should be not scroll</td>
													<td>1068-Ayaz App</td>
													<td>Designing</td>
													<td>Manisha Jhandai [ Web Designing/HTML/CSS ]</td>
													<td>Functionality</td>
													<td><span class="badge badge badge-success">Fixed</span></td>
													<td>Medium</td>
													<td></td>
													<td>00:30:00</td>
													<td>00:00:00</td>
													<td>2019/04/11</td>
													<td>2019/04/10 11:03:39 AM</td>

													<td class="text-center">
														<div class="list-icons">
															<div class="dropdown">
																<a href="#" class="list-icons-item"
																	data-toggle="dropdown"> <i class="icon-menu9"></i>
																</a>

																<div class="dropdown-menu dropdown-menu-right">
																	<a href="#" class="dropdown-item"><i
																		class="icon-pencil3"></i> Edit</a> <a href="#"
																		class="dropdown-item"><i class="icon-eye"></i> View</a>
																	<a href="#" class="dropdown-item"><i class="icon-trash"></i>
																		Delete</a>
																</div>
															</div>
														</div>
													</td>
												</tr>


												<tr role="row" class="even">
													<td class="small-width">95782</td>
													<td>when modal open then background should be not scroll</td>
													<td>1068-Ayaz App</td>
													<td>Designing</td>
													<td>Manisha Jhandai [ Web Designing/HTML/CSS ]</td>
													<td>Functionality</td>
													<td><span class="badge badge-warning">On hold</span></td>
													<td>Medium</td>
													<td></td>
													<td>00:30:00</td>
													<td>00:00:00</td>
													<td>2019/04/11</td>
													<td>2019/04/10 11:03:39 AM</td>

													<td class="text-center">
														<div class="list-icons">
															<div class="dropdown">
																<a href="#" class="list-icons-item"
																	data-toggle="dropdown"> <i class="icon-menu9"></i>
																</a>

																<div class="dropdown-menu dropdown-menu-right">
																	<a href="#" class="dropdown-item"><i
																		class="icon-pencil3"></i> Edit</a> <a href="#"
																		class="dropdown-item"><i class="icon-eye"></i> View</a>
																	<a href="#" class="dropdown-item"><i class="icon-trash"></i>
																		Delete</a>
																</div>
															</div>
														</div>
													</td>
												</tr>

												<tr role="row" class="even">
													<td class="small-width">95782</td>
													<td>when modal open then background should be not scroll</td>
													<td>1068-Ayaz App</td>
													<td>Designing</td>
													<td>Manisha Jhandai [ Web Designing/HTML/CSS ]</td>
													<td>Functionality</td>
													<td><span class="badge badge-dark">Underreview</span></td>
													<td>Medium</td>
													<td></td>
													<td>00:30:00</td>
													<td>00:00:00</td>
													<td>2019/04/11</td>
													<td>2019/04/10 11:03:39 AM</td>

													<td class="text-center">
														<div class="list-icons">
															<div class="dropdown">
																<a href="#" class="list-icons-item"
																	data-toggle="dropdown"> <i class="icon-menu9"></i>
																</a>

																<div class="dropdown-menu dropdown-menu-right">
																	<a href="#" class="dropdown-item"><i
																		class="icon-pencil3"></i> Edit</a> <a href="#"
																		class="dropdown-item"><i class="icon-eye"></i> View</a>
																	<a href="#" class="dropdown-item"><i class="icon-trash"></i>
																		Delete</a>
																</div>
															</div>
														</div>
													</td>
												</tr>
												<tr role="row" class="even">
													<td class="small-width">95782</td>
													<td>when modal open then background should be not scroll</td>
													<td>1068-Ayaz App</td>
													<td>Designing</td>
													<td>Manisha Jhandai [ Web Designing/HTML/CSS ]</td>
													<td>Functionality</td>
													<td><span class="badge badge-danger">Invalid</span></td>
													<td>Medium</td>
													<td></td>
													<td>00:30:00</td>
													<td>00:00:00</td>
													<td>2019/04/11</td>
													<td>2019/04/10 11:03:39 AM</td>

													<td class="text-center">
														<div class="list-icons">
															<div class="dropdown">
																<a href="#" class="list-icons-item"
																	data-toggle="dropdown"> <i class="icon-menu9"></i>
																</a>

																<div class="dropdown-menu dropdown-menu-right">
																	<a href="#" class="dropdown-item"><i
																		class="icon-pencil3"></i> Edit</a> <a href="#"
																		class="dropdown-item"><i class="icon-eye"></i> View</a>
																	<a href="#" class="dropdown-item"><i class="icon-trash"></i>
																		Delete</a>
																</div>
															</div>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>

								<div class="tab-pane" id="project">
									<div class="table-responsive">
										<table class="table table-bordered maintable">
											<thead>
												<tr>
													<th class="small-width">ID</th>
													<th>Title</th>
													<th class="text-center">Platform</th>
													<th>State</th>
													<th>Performance</th>
													<th>Planned End Date</th>
													<th>Company</th>
													<th>Manager</th>
													<th>Releases</th>
													<th>Create On</th>
													<th class="text-center" style="width: 100px;">Actions</th>
												</tr>
											</thead>
											<tbody>
												<tr class="odd">
													<td class="small-width">95782</td>
													<td>Web Design and Graphics Portfolio</td>
													<td class="text-nowrap text-center">
														<button type="button"
															class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round ">
															<i class="icon-earth"></i>
														</button>
														<button type="button"
															class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round">
															<i class="icon-android"></i>
														</button>
														<button type="button"
															class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round">
															<i class="icon-apple2"></i>
														</button>
													</td>
													<td><span class="badge badge-primary">In Progress</span></td>
													<td>80</td>
													<td>about a year from now</td>
													<td>ToXSL</td>
													<td>Shiv Charan Panjeta [ Directors ]</td>
													<td><span class="badge bg-pink badge-pill">1</span></td>
													<td>2019/04/03 10:23:09 AM</td>
													<td class="text-center">
														<button type="button"
															class="btn bg-teal-400 btn-labeled rounded-round btn-sm">
															<i class="icon-eye "></i>
														</button>
													</td>
												</tr>
												<tr class="odd">
													<td class="small-width">95782</td>
													<td>Yumiz: Further work</td>
													<td class="text-nowrap text-center">
														<button type="button"
															class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round ">
															<i class="icon-earth"></i>
														</button>
														<button type="button"
															class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round">
															<i class="icon-android"></i>
														</button>
														<button type="button"
															class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round">
															<i class="icon-apple2"></i>
														</button>
													</td>
													<td><span class="badge badge-primary">In Progress</span></td>
													<td>129</td>
													<td>14 days from now</td>
													<td>OZVID</td>
													<td>Manjot Kaur [ Project Coordinator ]</td>
													<td><span class="badge badge-secondary badge-pill">0</span></td>
													<td>2019/04/03 10:23:09 AM</td>
													<td class="text-center">
														<button type="button"
															class="btn bg-teal-400 btn-labeled rounded-round btn-sm">
															<i class="icon-eye "></i>
														</button>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>

								<div class="tab-pane" id="release">
									<div class="table-responsive">
										<table class="table table-bordered maintable">
											<thead>
												<tr>
													<th>Project</th>
													<th>Manager</th>
													<th>State</th>
													<th>Priority</th>
													<th>Project Tasks</th>
													<th class="text-center">Platform</th>
													<th>Testing Count</th>
													<th>Comment</th>
												</tr>
											</thead>
											<tbody>
												<tr class="odd">
													<td>1085-Arab Designers [Completed]</td>
													<td>Manjot Kaur [ Project Coordinator ]</td>
													<td><span class="badge badge-warning">Pending</span></td>
													<td><span class="badge bg-purple">Medium</span></td>
													<td></td>
													<td class="text-center"><span
														class="badge badge-secondary badge-pill">0</span></td>
													<td></td>
													<td></td>
												</tr>
												<tr class="odd">
													<td class="small-width">1118-Without Scissors [InProgress]</td>
													<td>Manjot Kaur [ Project Coordinator ]</td>
													<td><span class="badge badge-warning">Pending</span></td>
													<td><span class="badge bg-purple">Medium</span></td>
													<td class="width350">
														<ul>
															<li><p>
																	<a href="#">95262 [2019-05-02] [Medium] M7:
																		implementation of text section</a> (Assigned) -
																	Chitresh Goyal [ iOS ]
																</p></li>
															<li><p>
																	<a href="#">95261 [2019-05-01] [Medium] M4:
																		implementation of text section</a> (Assigned) - Kajal
																	Garg [ Android ]
																</p></li>
															<li><p>
																	<a href="#">95259 [2019-04-30] [Medium] M8:
																		implementation image and video section</a> (Assigned)
																	- Chitresh Goyal [ iOS ]
																</p></li>
															<li><p>
																	<a href="#">95258 [2019-04-27] [Medium] M4:
																		implementation image and video section</a> (Assigned)
																	- Kajal Garg [ Android ]
																</p></li>
															<li><p>
																	<a href="#">95257 [2019-04-24] [Medium] M7:
																		implementation of vision board functionality</a>
																	(Assigned) - Chitresh Goyal [ iOS ]
																</p></li>
															<li><p>
																	<a href="#">95256 [2019-04-24] [Medium] M4:
																		implementation of vision board functionality</a>
																	(Assigned) - Kajal Garg [ Android ]
																</p></li>
															<li><p>
																	<a href="#">95254 [2019-04-18] [Medium] M6:
																		Implementing Search Functionality</a> (Assigned) -
																	Chitresh Goyal [ iOS ]
																</p></li>
															<li><p>
																	<a href="#">95252 [2019-04-16] [Medium] M6:
																		implementing home page</a> (Assigned) - Chitresh Goyal
																	[ iOS ]
																</p></li>
															<li><p>
																	<a href="#">95251 [2019-04-15] [Medium] M3:
																		implementing home page</a> (Assigned) - Kajal Garg [
																	Android ]
																</p></li>
															<li><p>
																	<a href="#">95250 [2019-04-16] [Medium] M6:
																		implementing login,signup and forget password
																		functionality - IOS</a> (Assigned) - Chitresh Goyal [
																	iOS ]
																</p></li>
															<li><p>
																	<a href="#">95895 [2019-04-12] [Medium] M7: RnD and
																		checking the 3rd party apis provided by client for
																		images</a> (InProgress) - Kajal Garg [ Android ]
																</p></li>
														</ul>
													</td>
													<td class="text-center"><span
														class="badge badge-secondary badge-pill">0</span></td>
													<td></td>
													<td></td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
						<div class="card border-top-indigo-400">
							<div class="card-header header-elements-sm-inline">
								<h6 class="card-title full-width">
									Recent Feeds <span class="float-right"> <a href="#"
										class="btn bg-indigo-400"> <i class="icon-bubbles8 mr-2"></i>
											See all recent feeds
									</a>
									</span>
								</h6>
							</div>
							<div class="card-body">
								<div class="list-feed list-feed-rhombus">
									<div class="list-feed-item  border-warning-400">
										Updated Task<a href="#"> 96417 [2019-04-17] [Medium] . on
											properties list page >> unit of price should be in EGP.</a>
										<div class="text-muted">
											by <a href="">Alka Sharma [ QA ]</a> Jan 12, 12:47
										</div>
									</div>

									<div class="list-feed-item  border-warning-400">
										Added new Task <a href="#"> 96419 [2019-04-17] [Medium] M5:
											Update user event booking API Implement Print Ticket API </a>
										<div class="text-muted">
											by <a href="">Manjot Kaur [ Project Coordinator ]</a> Jan 10,
											09:37
										</div>
									</div>

									<div class="list-feed-item  border-warning-400">
										Ticket <strong>#43683</strong> has been resolved by <a
											href="#">Victoria Wilson</a>
										<div class="text-muted">
											by <a href="">Manjot Kaur [ Project Coordinator ]</a> Jan 10,
											09:37
										</div>
									</div>

									<div class="list-feed-item  border-warning-400">
										<a href="#">Eugene Kopyov</a> merged <strong>Master</strong>,
										<strong>Demo</strong> and <strong>Dev</strong> branches
										<div class="text-muted">
											by <a href="">Gagan Sharma [ QA ]</a> Jan 9, 08:28
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
				<!-- /dashboard content -->
			</div>