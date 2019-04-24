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

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>
<?=Notices::widget(); ?>
<?php //Workflow::widget(); ?>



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
										<div id="members-online"><svg width="389.65625" height="50"><g width="389.65625"><rect class="d3-random-bars" width="11.224665637860083" x="4.810570987654321" height="25" y="25" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="20.845807613168724" height="27.500000000000004" y="22.499999999999996" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="36.88104423868313" height="30" y="20" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="52.91628086419754" height="42.5" y="7.5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="68.95151748971193" height="45" y="5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="84.98675411522633" height="45" y="5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="101.02199074074075" height="25" y="25" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="117.05722736625515" height="32.5" y="17.5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="133.09246399176956" height="30" y="20" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="149.12770061728398" height="30" y="20" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="165.16293724279836" height="35" y="15" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="181.19817386831278" height="45" y="5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="197.2334104938272" height="45" y="5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="213.26864711934158" height="35" y="15" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="229.303883744856" height="30" y="20" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="245.33912037037038" height="47.5" y="2.5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="261.3743569958848" height="32.5" y="17.5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="277.4095936213992" height="30" y="20" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="293.4448302469136" height="35" y="15" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="309.480066872428" height="50" y="0" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="325.5153034979424" height="32.5" y="17.5" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="341.5505401234568" height="35" y="15" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="357.5857767489712" height="35" y="15" style="fill: rgba(255, 255, 255, 0.5);"></rect><rect class="d3-random-bars" width="11.224665637860083" x="373.62101337448564" height="37.5" y="12.5" style="fill: rgba(255, 255, 255, 0.5);"></rect></g></svg></div>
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
						                			<a href="#" class="list-icons-item dropdown-toggle" data-toggle="dropdown"><i class="icon-cog3"></i></a>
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
					                	
					                	<div>
											All Projects
										</div>
									</div>

									<div id="server-load"><svg width="409.65625" height="50"><g transform="translate(0,0)" width="409.65625"><defs><clipPath id="load-clip-server-load"><rect class="load-clip" width="409.65625" height="50"></rect></clipPath></defs><g clip-path="url(#load-clip-server-load)"><path d="M-15.756009615384617,38.333333333333336L-13.130008012820513,33.22222222222222C-10.50400641025641,28.111111111111114,-5.252003205128205,17.88888888888889,0,15.88888888888889C5.252003205128205,13.888888888888888,10.50400641025641,20.111111111111107,15.756009615384617,23C21.00801282051282,25.888888888888886,26.260016025641026,25.444444444444443,31.51201923076923,21.888888888888886C36.76402243589744,18.333333333333332,42.01602564102564,11.666666666666664,47.26802884615385,13.444444444444443C52.52003205128205,15.222222222222221,57.772035256410255,25.444444444444443,63.02403846153846,26.55555555555555C68.27604166666667,27.666666666666664,73.52804487179488,19.666666666666664,78.78004807692308,14.111111111111109C84.03205128205128,8.555555555555554,89.28405448717949,5.444444444444444,94.5360576923077,6.555555555555555C99.78806089743588,7.666666666666668,105.04006410256409,13.000000000000002,110.29206730769229,15C115.5440705128205,17,120.79607371794872,15.666666666666664,126.04807692307692,18.333333333333332C131.30008012820514,21,136.55208333333334,27.666666666666664,141.80408653846155,29.22222222222222C147.05608974358975,30.77777777777778,152.30809294871796,27.22222222222222,157.56009615384616,25C162.81209935897436,22.77777777777778,168.06410256410257,21.88888888888889,173.31610576923077,18.555555555555554C178.56810897435898,15.222222222222221,183.82011217948718,9.444444444444441,189.07211538461536,8.999999999999996C194.3241185897436,8.555555555555554,199.57612179487177,13.444444444444445,204.82812499999997,17.444444444444443C210.08012820512818,21.444444444444443,215.33213141025638,24.555555555555554,220.58413461538458,21.88888888888889C225.8361378205128,19.22222222222222,231.088141025641,10.777777777777777,236.3401442307692,10.11111111111111C241.5921474358974,9.444444444444445,246.84415064102564,16.555555555555557,252.0961538461538,19.88888888888889C257.34815705128204,23.22222222222222,262.6001602564102,22.77777777777778,267.85216346153845,25C273.10416666666663,27.22222222222222,278.35616987179486,32.11111111111111,283.6081730769231,31.222222222222218C288.86017628205127,30.33333333333333,294.11217948717945,23.666666666666664,299.3641826923077,23.22222222222222C304.61618589743586,22.77777777777778,309.8681891025641,28.555555555555557,315.12019230769226,30.333333333333332C320.3721955128205,32.111111111111114,325.6241987179487,29.888888888888886,330.8762019230769,24.555555555555554C336.1282051282051,19.22222222222222,341.3802083333333,10.777777777777777,346.63221153846155,10.11111111111111C351.8842147435897,9.444444444444445,357.1362179487179,16.555555555555557,362.38822115384613,16.111111111111114C367.6402243589743,15.666666666666668,372.89222756410254,7.666666666666668,378.1442307692307,9.444444444444446C383.396233974359,11.222222222222223,388.6482371794872,22.77777777777778,393.90024038461536,28.555555555555557C399.1522435897436,34.333333333333336,404.40424679487177,34.333333333333336,409.65624999999994,33C414.9082532051282,31.666666666666664,420.1602564102564,29,425.4122596153846,27.666666666666664C430.6642628205128,26.33333333333333,435.916266025641,26.33333333333333,438.5422676282051,26.333333333333332L441.1682692307692,26.333333333333332L441.1682692307692,50L438.5422676282051,49.999999999999986C435.916266025641,49.99999999999999,430.6642628205128,49.99999999999999,425.41225961538464,49.999999999999986C420.1602564102564,49.99999999999999,414.9082532051282,49.99999999999999,409.65625,49.999999999999986C404.40424679487177,49.99999999999999,399.1522435897436,49.99999999999999,393.90024038461536,49.999999999999986C388.6482371794872,49.99999999999999,383.396233974359,49.99999999999999,378.1442307692308,49.999999999999986C372.89222756410254,49.99999999999999,367.6402243589743,49.99999999999999,362.38822115384613,49.999999999999986C357.1362179487179,49.99999999999999,351.8842147435897,49.99999999999999,346.6322115384615,49.999999999999986C341.3802083333333,49.99999999999999,336.1282051282051,49.99999999999999,330.8762019230769,49.999999999999986C325.6241987179487,49.99999999999999,320.3721955128205,49.99999999999999,315.1201923076923,49.999999999999986C309.8681891025641,49.99999999999999,304.61618589743586,49.99999999999999,299.3641826923077,49.999999999999986C294.11217948717945,49.99999999999999,288.86017628205127,49.99999999999999,283.60817307692304,49.999999999999986C278.35616987179486,49.99999999999999,273.10416666666663,49.99999999999999,267.85216346153845,49.999999999999986C262.6001602564102,49.99999999999999,257.34815705128204,49.99999999999999,252.09615384615387,49.999999999999986C246.84415064102564,49.99999999999999,241.5921474358974,49.99999999999999,236.3401442307692,49.999999999999986C231.088141025641,49.99999999999999,225.8361378205128,49.99999999999999,220.58413461538458,49.999999999999986C215.33213141025638,49.99999999999999,210.08012820512818,49.99999999999999,204.82812499999997,49.999999999999986C199.57612179487177,49.99999999999999,194.3241185897436,49.99999999999999,189.0721153846154,49.999999999999986C183.82011217948718,49.99999999999999,178.56810897435898,49.99999999999999,173.31610576923077,49.999999999999986C168.06410256410257,49.99999999999999,162.81209935897436,49.99999999999999,157.56009615384616,49.999999999999986C152.30809294871796,49.99999999999999,147.05608974358975,49.99999999999999,141.80408653846155,49.999999999999986C136.55208333333334,49.99999999999999,131.30008012820514,49.99999999999999,126.04807692307692,49.999999999999986C120.79607371794872,49.99999999999999,115.5440705128205,49.99999999999999,110.29206730769229,49.999999999999986C105.04006410256409,49.99999999999999,99.78806089743588,49.99999999999999,94.5360576923077,49.999999999999986C89.28405448717949,49.99999999999999,84.03205128205128,49.99999999999999,78.78004807692308,49.999999999999986C73.52804487179488,49.99999999999999,68.27604166666667,49.99999999999999,63.02403846153846,49.999999999999986C57.772035256410255,49.99999999999999,52.52003205128205,49.99999999999999,47.26802884615385,49.999999999999986C42.01602564102564,49.99999999999999,36.76402243589744,49.99999999999999,31.51201923076923,49.999999999999986C26.260016025641026,49.99999999999999,21.00801282051282,49.99999999999999,15.756009615384617,49.999999999999986C10.50400641025641,49.99999999999999,5.252003205128205,49.99999999999999,0,49.999999999999986C-5.252003205128205,49.99999999999999,-10.50400641025641,49.99999999999999,-13.130008012820513,49.999999999999986L-15.756009615384617,50Z" class="d3-area" style="fill: rgba(255, 255, 255, 0.5); opacity: 1;" transform="translate(-15.756010055541992,0)"></path></g></g></svg></div>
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
					                	
					                	<div>
											Leave Requests
										</div>
									</div>

									<div id="today-revenue"><svg width="409.65625" height="50"><g transform="translate(0,0)" width="409.65625"><defs><clipPath id="clip-line-small"><rect class="clip" width="409.65625" height="50"></rect></clipPath></defs><path d="M20,8.46153846153846L81.609375,25.76923076923077L143.21875,5L204.828125,15.384615384615383L266.4375,5L328.046875,36.15384615384615L389.65625,8.46153846153846" clip-path="url(#clip-line-small)" class="d3-line d3-line-medium" style="stroke: rgb(255, 255, 255);"></path><g><line class="d3-line-guides" x1="20" y1="50" x2="20" y2="8.46153846153846" style="stroke: rgba(255, 255, 255, 0.3); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="81.609375" y1="50" x2="81.609375" y2="25.76923076923077" style="stroke: rgba(255, 255, 255, 0.3); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="143.21875" y1="50" x2="143.21875" y2="5" style="stroke: rgba(255, 255, 255, 0.3); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="204.828125" y1="50" x2="204.828125" y2="15.384615384615383" style="stroke: rgba(255, 255, 255, 0.3); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="266.4375" y1="50" x2="266.4375" y2="5" style="stroke: rgba(255, 255, 255, 0.3); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="328.046875" y1="50" x2="328.046875" y2="36.15384615384615" style="stroke: rgba(255, 255, 255, 0.3); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line><line class="d3-line-guides" x1="389.65625" y1="50" x2="389.65625" y2="8.46153846153846" style="stroke: rgba(255, 255, 255, 0.3); stroke-dasharray: 4, 2; shape-rendering: crispedges;"></line></g><g><circle class="d3-line-circle d3-line-circle-medium" cx="20" cy="8.46153846153846" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="81.609375" cy="25.76923076923077" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="143.21875" cy="5" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="204.828125" cy="15.384615384615383" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="266.4375" cy="5" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="328.046875" cy="36.15384615384615" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle><circle class="d3-line-circle d3-line-circle-medium" cx="389.65625" cy="8.46153846153846" r="3" style="stroke: rgb(255, 255, 255); fill: rgb(41, 182, 246); opacity: 1;"></circle></g></g></svg></div>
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
									<a class="text-default daterange-ranges font-weight-semibold cursor-pointer dropdown-toggle">
										<i class="icon-calendar3 mr-2"></i>
										<span>March 26 - April 24</span>
									</a>
			                	</div>
							</div>

							<div class="card-body d-md-flex align-items-md-center justify-content-md-between flex-md-wrap">
								<div class="d-flex align-items-center mb-3 mb-md-0">
									<div id="tickets-status"><svg width="42" height="42"><g transform="translate(21,21)"><g class="d3-arc" style="stroke: rgb(255, 255, 255); cursor: pointer;"><path style="fill: rgb(41, 182, 246);" d="M1.1634144591899855e-15,19A19,19 0 0,1 -12.326087772183463,-14.459168725498339L-6.163043886091732,-7.229584362749169A9.5,9.5 0 0,0 5.817072295949927e-16,9.5Z"></path></g><g class="d3-arc" style="stroke: rgb(255, 255, 255); cursor: pointer;"><path style="fill: rgb(102, 187, 106);" d="M-12.326087772183463,-14.459168725498339A19,19 0 0,1 14.331188229058796,-12.474656065130077L7.165594114529398,-6.237328032565038A9.5,9.5 0 0,0 -6.163043886091732,-7.229584362749169Z"></path></g><g class="d3-arc" style="stroke: rgb(255, 255, 255); cursor: pointer;"><path style="fill: rgb(239, 83, 80);" d="M14.331188229058796,-12.474656065130077A19,19 0 0,1 5.817072295949928e-15,19L2.908536147974964e-15,9.5A9.5,9.5 0 0,0 7.165594114529398,-6.237328032565038Z"></path></g></g></svg></div>
									<div class="ml-3">
										<h5 class="font-weight-semibold mb-0">14,327 <span class="text-success font-size-sm font-weight-normal"><i class="icon-arrow-up12"></i> (+2.9%)</span></h5>
										<span class="badge badge-mark border-success mr-1"></span> <span class="text-muted">Jun 16, 10:00 am</span>
									</div>
								</div>

								<div class="d-flex align-items-center mb-3 mb-md-0">
									<a href="#" class="btn bg-transparent border-indigo-400 text-indigo-400 rounded-round border-2 btn-icon">
										<i class="icon-alarm-add"></i>
									</a>
									<div class="ml-3">
										<h5 class="font-weight-semibold mb-0">1,132</h5>
										<span class="text-muted">total tickets</span>
									</div>
								</div>

								<div class="d-flex align-items-center mb-3 mb-md-0">
									<a href="#" class="btn bg-transparent border-indigo-400 text-indigo-400 rounded-round border-2 btn-icon">
										<i class="icon-spinner11"></i>
									</a>
									<div class="ml-3">
										<h5 class="font-weight-semibold mb-0">06:25:00</h5>
										<span class="text-muted">response time</span>
									</div>
								</div>

								<div>
									<a href="#" class="btn bg-indigo-400"><i class="icon-ticket mr-2"></i> Create Ticket</a>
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
										<div class="svg-center position-relative" id="hours-available-progress"><svg width="76" height="76"><g transform="translate(38,38)"><path class="d3-progress-background" d="M0,38A38,38 0 1,1 0,-38A38,38 0 1,1 0,38M0,36A36,36 0 1,0 0,-36A36,36 0 1,0 0,36Z" style="fill: rgb(238, 238, 238);"></path><path class="d3-progress-foreground" filter="url(#blur)" d="M2.326828918379971e-15,-38A38,38 0 1,1 -34.38342799370878,16.179613079472677L-32.57377388877674,15.328054496342538A36,36 0 1,0 2.204364238465236e-15,-36Z" style="fill: rgb(240, 98, 146); stroke: rgb(240, 98, 146);"></path><path class="d3-progress-front" d="M2.326828918379971e-15,-38A38,38 0 1,1 -34.38342799370878,16.179613079472677L-32.57377388877674,15.328054496342538A36,36 0 1,0 2.204364238465236e-15,-36Z" style="fill: rgb(240, 98, 146); fill-opacity: 1;"></path></g></svg><h2 class="pt-1 mt-2 mb-1">68%</h2><i class="icon-watch text-pink-400 counter-icon" style="top: 22px"></i><div>Total Working Hours</div><div class="font-size-sm text-muted mb-3">7 Hours</div></div>
										<!-- /progress counter -->


										<!-- Bars -->
										<div id="hours-available-bars"><svg width="153.828125" height="40"><g width="153.828125"><rect class="d3-random-bars" width="4.431262860082303" x="1.8991126543209873" height="37.89473684210526" y="2.10526315789474" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="8.229488168724279" height="35.78947368421053" y="4.210526315789473" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="14.55986368312757" height="27.36842105263158" y="12.631578947368421" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="20.89023919753086" height="33.68421052631579" y="6.315789473684212" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="27.220614711934154" height="40" y="0" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="33.55099022633745" height="25.263157894736842" y="14.736842105263158" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="39.88136574074073" height="33.68421052631579" y="6.315789473684212" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="46.21174125514403" height="29.473684210526315" y="10.526315789473685" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="52.54211676954732" height="35.78947368421053" y="4.210526315789473" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="58.87249228395061" height="25.263157894736842" y="14.736842105263158" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="65.2028677983539" height="37.89473684210526" y="2.10526315789474" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="71.5332433127572" height="37.89473684210526" y="2.10526315789474" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="77.86361882716048" height="23.157894736842106" y="16.842105263157894" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="84.19399434156378" height="27.36842105263158" y="12.631578947368421" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="90.52436985596707" height="23.157894736842106" y="16.842105263157894" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="96.85474537037037" height="25.263157894736842" y="14.736842105263158" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="103.18512088477365" height="40" y="0" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="109.51549639917694" height="40" y="0" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="115.84587191358024" height="29.473684210526315" y="10.526315789473685" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="122.17624742798353" height="25.263157894736842" y="14.736842105263158" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="128.50662294238683" height="27.36842105263158" y="12.631578947368421" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="134.8369984567901" height="40" y="0" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="141.1673739711934" height="35.78947368421053" y="4.210526315789473" style="fill: rgb(236, 64, 122);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="147.4977494855967" height="25.263157894736842" y="14.736842105263158" style="fill: rgb(236, 64, 122);"></rect></g></svg></div>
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
										<div class="svg-center position-relative" id="goal-progress"><svg width="76" height="76"><g transform="translate(38,38)"><path class="d3-progress-background" d="M0,38A38,38 0 1,1 0,-38A38,38 0 1,1 0,38M0,36A36,36 0 1,0 0,-36A36,36 0 1,0 0,36Z" style="fill: rgb(238, 238, 238);"></path><path class="d3-progress-foreground" filter="url(#blur)" d="M2.326828918379971e-15,-38A38,38 0 1,1 -34.3834279937087,-16.179613079472855L-32.573773888776664,-15.328054496342704A36,36 0 1,0 2.204364238465236e-15,-36Z" style="fill: rgb(92, 107, 192); stroke: rgb(92, 107, 192);"></path><path class="d3-progress-front" d="M2.326828918379971e-15,-38A38,38 0 1,1 -34.3834279937087,-16.179613079472855L-32.573773888776664,-15.328054496342704A36,36 0 1,0 2.204364238465236e-15,-36Z" style="fill: rgb(92, 107, 192); fill-opacity: 1;"></path></g></svg><h2 class="pt-1 mt-2 mb-1">82%</h2><i class="icon-trophy3 text-indigo-400 counter-icon" style="top: 22px"></i><div>Total Achievements</div><div class="font-size-sm text-muted mb-3">2 Awards</div></div>
										<!-- /progress counter -->

										<!-- Bars -->
										<div id="goal-bars"><svg width="153.828125" height="40"><g width="153.828125"><rect class="d3-random-bars" width="4.431262860082303" x="1.8991126543209873" height="36" y="4" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="8.229488168724279" height="36" y="4" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="14.55986368312757" height="22" y="18" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="20.89023919753086" height="40" y="0" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="27.220614711934154" height="34" y="6" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="33.55099022633745" height="34" y="6" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="39.88136574074073" height="36" y="4" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="46.21174125514403" height="26" y="14" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="52.54211676954732" height="22" y="18" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="58.87249228395061" height="26" y="14" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="65.2028677983539" height="38" y="2" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="71.5332433127572" height="20" y="20" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="77.86361882716048" height="38" y="2" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="84.19399434156378" height="30" y="10" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="90.52436985596707" height="30" y="10" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="96.85474537037037" height="28" y="12" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="103.18512088477365" height="24" y="16" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="109.51549639917694" height="26" y="14" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="115.84587191358024" height="36" y="4" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="122.17624742798353" height="26" y="14" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="128.50662294238683" height="30" y="10" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="134.8369984567901" height="28" y="12" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="141.1673739711934" height="32" y="8" style="fill: rgb(92, 107, 192);"></rect><rect class="d3-random-bars" width="4.431262860082303" x="147.4977494855967" height="22" y="18" style="fill: rgb(92, 107, 192);"></rect></g></svg></div>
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
								<ul class="nav nav-tabs nav-tabs-solid nav-justified bg-indigo-400 border-x-0 border-bottom-0 border-top-indigo-300 mb-0">
								<li class="nav-item">
									<a href="#task" class="nav-link font-size-sm text-uppercase active" data-toggle="tab">
										Tasks (26)
									</a>
								</li>

								<li class="nav-item">
									<a href="#project" class="nav-link font-size-sm text-uppercase" data-toggle="tab">
										Projects (41)
									</a>
								</li>

								<li class="nav-item">
									<a href="#release" class="nav-link font-size-sm text-uppercase" data-toggle="tab">
										Today's Release Sheet
									</a>
								</li>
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
																	<a href="#" class="list-icons-item" data-toggle="dropdown">
																		<i class="icon-menu9"></i>
																	</a>

																	<div class="dropdown-menu dropdown-menu-right">
																		<a href="#" class="dropdown-item"><i class="icon-pencil3"></i> Edit</a>
																		<a href="#" class="dropdown-item"><i class="icon-eye"></i> View</a>
																		<a href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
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
																	<a href="#" class="list-icons-item" data-toggle="dropdown">
																		<i class="icon-menu9"></i>
																	</a>

																	<div class="dropdown-menu dropdown-menu-right">
																		<a href="#" class="dropdown-item"><i class="icon-pencil3"></i> Edit</a>
																		<a href="#" class="dropdown-item"><i class="icon-eye"></i> View</a>
																		<a href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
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
																	<a href="#" class="list-icons-item" data-toggle="dropdown">
																		<i class="icon-menu9"></i>
																	</a>

																	<div class="dropdown-menu dropdown-menu-right">
																		<a href="#" class="dropdown-item"><i class="icon-pencil3"></i> Edit</a>
																		<a href="#" class="dropdown-item"><i class="icon-eye"></i> View</a>
																		<a href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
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
																	<a href="#" class="list-icons-item" data-toggle="dropdown">
																		<i class="icon-menu9"></i>
																	</a>

																	<div class="dropdown-menu dropdown-menu-right">
																		<a href="#" class="dropdown-item"><i class="icon-pencil3"></i> Edit</a>
																		<a href="#" class="dropdown-item"><i class="icon-eye"></i> View</a>
																		<a href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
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
																	<a href="#" class="list-icons-item" data-toggle="dropdown">
																		<i class="icon-menu9"></i>
																	</a>

																	<div class="dropdown-menu dropdown-menu-right">
																		<a href="#" class="dropdown-item"><i class="icon-pencil3"></i> Edit</a>
																		<a href="#" class="dropdown-item"><i class="icon-eye"></i> View</a>
																		<a href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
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
																	<a href="#" class="list-icons-item" data-toggle="dropdown">
																		<i class="icon-menu9"></i>
																	</a>

																	<div class="dropdown-menu dropdown-menu-right">
																		<a href="#" class="dropdown-item"><i class="icon-pencil3"></i> Edit</a>
																		<a href="#" class="dropdown-item"><i class="icon-eye"></i> View</a>
																		<a href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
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
																	<a href="#" class="list-icons-item" data-toggle="dropdown">
																		<i class="icon-menu9"></i>
																	</a>

																	<div class="dropdown-menu dropdown-menu-right">
																		<a href="#" class="dropdown-item"><i class="icon-pencil3"></i> Edit</a>
																		<a href="#" class="dropdown-item"><i class="icon-eye"></i> View</a>
																		<a href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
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
														<th>Planned End Date </th>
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
																<button type="button" class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round "><i class="icon-earth"></i></button>
																<button type="button" class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round"><i class="icon-android"></i></button>
																<button type="button" class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round"><i class="icon-apple2"></i></button>
															</td>
															<td><span class="badge badge-primary">In Progress</span></td>
															<td>80</td>
															<td>about a year from now</td>
															<td>ToXSL</td>
															<td>Shiv Charan Panjeta [ Directors ]</td>
															<td><span class="badge bg-pink badge-pill">1</span></td>
															<td>2019/04/03 10:23:09 AM</td>
															<td class="text-center">
																<button type="button" class="btn bg-teal-400 btn-labeled rounded-round btn-sm"><i class="icon-eye "></i></button>
															</td>
														</tr>
														<tr class="odd">
															<td class="small-width">95782</td>
															<td>Yumiz: Further work</td>
															<td class="text-nowrap text-center">
																<button type="button" class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round "><i class="icon-earth"></i></button>
																<button type="button" class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round"><i class="icon-android"></i></button>
																<button type="button" class="btn btn-outline bg-pink-400 text-pink-800 btn-icon rounded-round"><i class="icon-apple2"></i></button>
															</td>
															<td><span class="badge badge-primary">In Progress</span></td>
															<td>129</td>
															<td>14 days from now</td>
															<td>OZVID</td>
															<td>Manjot Kaur [ Project Coordinator ]</td>
															<td><span class="badge badge-secondary badge-pill">0</span></td>
															<td>2019/04/03 10:23:09 AM</td>
															<td class="text-center">
																<button type="button" class="btn bg-teal-400 btn-labeled rounded-round btn-sm"><i class="icon-eye "></i></button>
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
															<th>Project </th>
															<th>Manager</th>
															<th>State</th>
															<th>Priority </th>
															<th>Project Tasks</th>
															<th class="text-center">Platform</th>
															<th>Testing Count</th>
															<th>Comment </th>
														</tr>
													</thead>
													<tbody>
														<tr class="odd">
																<td>1085-Arab Designers [Completed]</td>
																<td>Manjot Kaur [ Project Coordinator ]</td>
																<td><span class="badge badge-warning">Pending</span></td>
																<td><span class="badge bg-purple">Medium</span></td>
																<td></td>
																<td class="text-center"><span class="badge badge-secondary badge-pill">0</span></td>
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
																		<li><p><a href="#">95262 [2019-05-02] [Medium]  M7: implementation of text section</a> (Assigned) - Chitresh Goyal [ iOS ]</p></li>
																		<li><p><a href="#">95261 [2019-05-01] [Medium] M4: implementation of text section</a> (Assigned) - Kajal Garg [ Android ]</p></li>
																		<li><p><a href="#">95259 [2019-04-30] [Medium] M8: implementation image and video section</a> (Assigned) - Chitresh Goyal [ iOS ]</p></li>
																		<li><p><a href="#">95258 [2019-04-27] [Medium] M4: implementation image and video section</a> (Assigned) - Kajal Garg [ Android ]</p></li>
																		<li><p><a href="#">95257 [2019-04-24] [Medium] M7: implementation of vision board functionality</a> (Assigned) - Chitresh Goyal [ iOS ]</p></li>
																		<li><p><a href="#">95256 [2019-04-24] [Medium] M4: implementation of vision board functionality</a> (Assigned) - Kajal Garg [ Android ]</p></li>
																		<li><p><a href="#">95254 [2019-04-18] [Medium] M6: Implementing Search Functionality</a> (Assigned) - Chitresh Goyal [ iOS ]</p></li>
																		<li><p><a href="#">95252 [2019-04-16] [Medium] M6:  implementing home page</a> (Assigned) - Chitresh Goyal [ iOS ]</p></li>
																		<li><p><a href="#">95251 [2019-04-15] [Medium] M3: implementing home page</a> (Assigned) - Kajal Garg [ Android ]</p></li>
																		<li><p><a href="#">95250 [2019-04-16] [Medium] M6: implementing login,signup and forget password functionality  - IOS</a> (Assigned) - Chitresh Goyal [ iOS ]</p></li>
																		<li><p><a href="#">95895 [2019-04-12] [Medium] M7: RnD and checking the 3rd party apis provided by client for images</a> (InProgress) - Kajal Garg [ Android ]</p></li>
																	</ul>
																</td>
																<td class="text-center"><span class="badge badge-secondary badge-pill">0</span></td>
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
											<h6 class="card-title full-width">Recent Feeds 
												<span class="float-right">
													<a href="#" class="btn bg-indigo-400">
														<i class="icon-bubbles8 mr-2"></i>
														See all recent feeds
													</a>
												</span>
											</h6>
										</div>
										<div class="card-body">
											<div class="list-feed list-feed-rhombus">
												<div class="list-feed-item  border-warning-400">
													Updated Task<a href="#"> 96417 [2019-04-17] [Medium] . on properties list page &gt;&gt; unit of price should be in EGP.</a>
													<div class="text-muted">by <a href="">Alka Sharma [ QA ]</a>  Jan 12, 12:47</div>
												</div>

												<div class="list-feed-item  border-warning-400">
														Added new Task <a href="#"> 96419 [2019-04-17] [Medium] M5: Update user event booking API Implement Print Ticket API </a>
														<div class="text-muted">by  <a href="">Manjot Kaur [ Project Coordinator ]</a>  Jan 10, 09:37</div>
												</div>

												<div class="list-feed-item  border-warning-400">
														Ticket <strong>#43683</strong> has been resolved by <a href="#">Victoria Wilson</a>
														<div class="text-muted">by  <a href="">Manjot Kaur [ Project Coordinator ]</a>  Jan 10, 09:37</div>
												</div>

												<div class="list-feed-item  border-warning-400">
														<a href="#">Eugene Kopyov</a> merged <strong>Master</strong>, <strong>Demo</strong> and <strong>Dev</strong> branches
														<div class="text-muted">by <a href="">Gagan Sharma [ QA ]</a>  Jan 9, 08:28</div>
												</div>
											</div>
										</div>

									</div>
								</div>
							</div>
						<!-- /dashboard content -->
			

