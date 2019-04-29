<?php
use app\assets\AppAsset;
use app\components\TActiveForm;
use app\modules\shadow\components\ShadowWidget;
use yii\bootstrap4\Breadcrumbs;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Menu;
use app\components\FlashMessage;

/* @var $this \yii\web\View */
/* @var $content string */
// $this->title = yii::$app->name;

AppAsset::register($this);
?>
<?php

$this->beginPage()?>
<!DOCTYPE html>
<html lang="<?=Yii::$app->language?>">
<head>
<meta charset="<?=Yii::$app->charset?>" />
    <?=Html::csrfMetaTags ()?>
    <title><?=Html::encode ( $this->title )?></title>
    
    
    <?php
    $this->head()?>
    <meta name="viewport"
	content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

<link rel="shortcut icon"
	href="<?=$this->theme->getUrl ( 'img/favicon.ico' )?>" type="image/png">


<!--common style-->
<link
	href="<?php
echo $this->theme->getUrl('vendors/bower_components/animate.css/animate.min.css')?>"
	rel="stylesheet">
<link
	href="<?php
echo $this->theme->getUrl('vendors/bower_components/material-design-iconic-font/dist/css/material-design-iconic-font.min.css')?>"
	rel="stylesheet">

<link
	href="<?php
echo $this->theme->getUrl('vendors/bower_components/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.min.css')?>"
	rel="stylesheet">
<link href="<?php
echo $this->theme->getUrl('css/app.css')?>"
	rel="stylesheet">
<link rel="stylesheet"
	href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
	integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf"
	crossorigin="anonymous">
</head>


<body>

<?php

$this->beginBody()?>

       <header id="header" class="clearfix" data-spy="affix"
		data-offset-top="65">
		<ul class="header-inner">

			<!-- Logo -->
			<li class="logo"><a href="<?= Url::home();?>"><h3><?= Yii::$app->name ?></h3></a>
			</li>

			<!-- Messages -->
			<li class="dropdown"><a href="#" data-toggle="dropdown"
				class="hi-messages"> <i class="zmdi zmdi-email"></i> <i
					class="hi-count">6</i>
			</a>

				<div class="dropdown-menu hi-dropdown">
					<div class="dropdown-header bg-green m-b-15">
						MESSAGES

						<ul class="actions a-alt">
							<li><a href="#"><i class="zmdi zmdi-plus"></i></a></li>
						</ul>
					</div>

					<div class="list-group lg-alt">
						<a class="list-group-item media" href="#">
							<div class="pull-left">
								<img class="img-avatar" src="img/profile-pics/1.jpg" alt=""
									width="40" height="40">
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">
									David Villa Jacobs <small>3 Hours ago</small>
								</div>
								<small class="list-group-item-text c-gray">Sorem ipsum dolor sit
									amet, consectetur adipiscing elit. Etiam mattis lobortis sapien
									non posuere</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-left">
								<img class="img-avatar" src="img/profile-pics/5.jpg" alt=""
									width="40" height="40">
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">
									Candice Barnes <small>5 Hours ago</small>
								</div>
								<small class="list-group-item-text c-gray">Quisque non tortor
									ultricies, posuere elit id, lacinia purus curabitur.</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-left">
								<img class="img-avatar" src="img/profile-pics/2.jpg" alt=""
									width="40" height="40">
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">
									Jeannette Lawson <small>Yesterday</small>
								</div>
								<small class="list-group-item-text c-gray">Donec congue tempus
									ligula, varius hendrerit mi hendrerit sit amet. Duis ac quam
									sit amet leo feugiat iaculis</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-left">
								<img class="img-avatar" src="img/profile-pics/4.jpg" alt=""
									width="40" height="40">
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">
									Darla Mckinney <small>05/06/2014</small>
								</div>
								<small class="list-group-item-text c-gray">Duis tincidunt augue
									nec sem dignissim scelerisque. Vestibulum rhoncus sapien sed
									nulla aliquam lacinia</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-left">
								<img class="img-avatar" src="img/profile-pics/2.jpg" alt=""
									width="40" height="40">
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">
									Rudolph Perez <small>08/06/2014</small>
								</div>
								<small class="list-group-item-text c-gray">Phasellus a
									ullamcorper lectus, sit amet viverra quam. In luctus tortor vel
									nulla pharetra bibendum</small>
							</div>
						</a> <a class="view-more" href="#">View more</a>
					</div>
				</div></li>


			<!-- Notifications -->
			<li class="dropdown"><a href="#" data-toggle="dropdown"
				class="hi-notifications"> <i class="zmdi zmdi-notifications"></i> <i
					class="hi-count">9</i>
			</a>
				<div class="dropdown-menu hi-dropdown">
					<div class="dropdown-header bg-orange m-b-15">
						Notifications
						<ul class="actions a-alt">
							<li><a href="#"><i class="zmdi zmdi-check-all"></i></a></li>
						</ul>
					</div>
					<div class="list-group lg-alt">
						<a class="list-group-item media" href="#">
							<div class="pull-right">
								<img class="img-avatar" src="img/profile-pics/1.jpg" alt=""
									width="40" height="40">
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">
									David Villa Jacobs <small>3 Hours ago</small>
								</div>
								<small class="list-group-item-text c-gray">Sorem ipsum dolor sit
									amet, consectetur adipiscing elit. Etiam mattis lobortis sapien
									non posuere</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="media-body">
								<div class="list-group-item-heading">
									Candice Barnes <small>5 Hours ago</small>
								</div>
								<small class="list-group-item-text c-gray">Quisque non tortor
									ultricies, posuere elit id, lacinia purus curabitur.</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="media-body">
								<div class="list-group-item-heading">
									Jeannette Lawson <small>Yesterday</small>
								</div>
								<small class="list-group-item-text c-gray">Donec congue tempus
									ligula, varius hendrerit mi hendrerit sit amet. Duis ac quam
									sit amet leo feugiat iaculis</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-right">
								<img class="img-avatar" src="img/profile-pics/4.jpg" alt=""
									width="40" height="40">
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">
									Darla Mckinney <small>05/06/2014</small>
								</div>
								<small class="list-group-item-text c-gray">Duis tincidunt augue
									nec sem dignissim scelerisque. Vestibulum rhoncus sapien sed
									nulla aliquam lacinia</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-right">
								<img class="img-avatar" src="img/profile-pics/2.jpg" alt=""
									width="40" height="40">
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">
									Rudolph Perez <small>08/06/2014</small>
								</div>
								<small class="list-group-item-text c-gray">Phasellus a
									ullamcorper lectus, sit amet viverra quam. In luctus tortor vel
									nulla pharetra bibendum</small>
							</div>
						</a> <a class="view-more" href="#">View more</a>
					</div>
				</div></li>

			<!-- Ongoing Projects -->
			<li class="dropdown"><a data-toggle="dropdown" href="#"
				class="hi-projects"> <i class="zmdi zmdi-format-subject"></i>
			</a>
				<div class="dropdown-menu hi-dropdown">
					<div class="dropdown-header bg-red m-b-15">
						ONGOING PROJECTS
						<ul class="actions a-alt">
							<li><a class="" href="#"><i class="zmdi zmdi-plus"></i></a></li>
						</ul>
					</div>
					<div class="list-group lg-alt">
						<div class="list-group-item">
							<div class="list-group-item-heading m-b-5">HTML5 Validation
								Report</div>

							<div class="progress">
								<div class="progress-bar" role="progressbar" aria-valuenow="95"
									aria-valuemin="0" aria-valuemax="100" style="width: 95%">
									<span class="sr-only">95% Complete (success)</span>
								</div>
							</div>
						</div>
						<div class="list-group-item">
							<div class="list-group-item-heading m-b-5">Google Chrome
								Extension</div>

							<div class="progress">
								<div class="progress-bar progress-bar-success"
									role="progressbar" aria-valuenow="80" aria-valuemin="0"
									aria-valuemax="100" style="width: 80%">
									<span class="sr-only">80% Complete (success)</span>
								</div>
							</div>
						</div>
						<div class="list-group-item">
							<div class="list-group-item-heading m-b-5">Social Intranet
								Projects</div>

							<div class="progress">
								<div class="progress-bar progress-bar-info" role="progressbar"
									aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
									style="width: 20%">
									<span class="sr-only">20% Complete</span>
								</div>
							</div>
						</div>
						<div class="list-group-item">
							<div class="list-group-item-heading m-b-5">Bootstrap Admin
								Template</div>

							<div class="progress">
								<div class="progress-bar progress-bar-warning"
									role="progressbar" aria-valuenow="60" aria-valuemin="0"
									aria-valuemax="100" style="width: 60%">
									<span class="sr-only">60% Complete (warning)</span>
								</div>
							</div>
						</div>
						<div class="list-group-item">
							<div class="list-group-item-heading m-b-5">Youtube Client App</div>

							<div class="progress">
								<div class="progress-bar progress-bar-danger" role="progressbar"
									aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"
									style="width: 80%">
									<span class="sr-only">80% Complete (danger)</span>
								</div>
							</div>
						</div>

						<a class="view-more" href="#">View more</a>
					</div>
				</div></li>

			<!-- Events -->
			<li class="dropdown hidden-xs"><a href="#" data-toggle="dropdown"
				class="hi-events"> <i class="zmdi zmdi-calendar"></i>
			</a>
				<div class="dropdown-menu hi-dropdown">
					<div class="dropdown-header bg-blue m-b-15">
						UPCOMING EVENTS
						<ul class="actions a-alt">
							<li><a class="" href="#"><i class="zmdi zmdi-plus"></i></a></li>
						</ul>
					</div>

					<div class="list-group lg-alt">
						<a class="list-group-item media" href="#">
							<div class="pull-left">
								<div class="event-time bg-cyan">
									<h2>16/07</h2>
									<small>11:30 AM</small>
								</div>
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">ICCSSR Annual Meeting</div>
								<small class="list-group-item-text c-gray">Sorem ipsum dolor sit
									amet, consectetur adipiscing elit. Etiam mattis lobortis sapien
									non posuere</small> <small
									class="list-group-item-text c-gray f-11">10 Days to go</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-left">
								<div class="event-time bg-green">
									<h2>20/7</h2>
									<small>11:30 AM</small>
								</div>
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">Outsourcing in Clinical
									Trials Europe 2014</div>
								<small class="list-group-item-text c-gray">Vestibulum ut auctor
									est. Proin euismod semper tortor id egestas</small> <small
									class="list-group-item-text c-gray f-11">20 Days to go</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-left">
								<div class="event-time bg-orange">
									<h2>2/8</h2>
									<small>11:30 AM</small>
								</div>
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">Biomarkers World Congress
									2014</div>
								<small class="list-group-item-text c-gray">Phasellus luctus
									commodo augue, at posuere augue. Sed pellentesque libero vel
									dapibus placerat</small> <small
									class="list-group-item-text c-gray f-11">31 Days to go</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-left">
								<div class="event-time bg-red">
									<h2>30/10</h2>
									<small>11:30 AM</small>
								</div>
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">August Flavors Cooking</div>
								<small class="list-group-item-text c-gray">Quisque magna tellus,
									vulputate a faucibus at, rhoncus vitae est. Nulla scelerisque
									sollicitudin mollis</small> <small
									class="list-group-item-text c-gray f-11">55 Days to go</small>
							</div>
						</a> <a class="list-group-item media" href="#">
							<div class="pull-left">
								<div class="event-time bg-blue">
									<h2>23/11</h2>
									<small>11:30 AM</small>
								</div>
							</div>
							<div class="media-body">
								<div class="list-group-item-heading">Beach Party 2104</div>
								<small class="list-group-item-text c-gray">Etiam dolor diam,
									pulvinar nec vehicula id, sodales sagittis libero. Maecenas
									cursus varius libero et eleifend</small> <small
									class="list-group-item-text c-gray f-11">64 Days to go</small>
							</div>
						</a>
					</div>

					<a class="view-more" href="#">View more</a>
				</div></li>


			<!-- Search -->
			<li class="top-search"><input class="ts-input"
				placeholder="Search..." type="text"> <i
				class="ts-reset zmdi zmdi-close"></i></li>

			<!-- Settings -->
			<li class="pull-right dropdown hidden-xs"><a href="#"
				data-toggle="dropdown"> <i class="zmdi zmdi-profile"></i> <span
					class="d-block"><?php echo Yii::$app->user->identity->full_name;?></span>
			</a>
				<ul class="dropdown-menu">
					<li><a href="<?php echo Yii::$app->user->identity->getUrl()?>">View
							Profile</a></li>
					<li><a
						href="<?php echo Yii::$app->user->identity->getUrl('changepassword')?>">Change
							Password</a></li>
					<li><a
						href="<?php echo Yii::$app->user->identity->getUrl('settings')?>">Settings</a></li>
					<li><a data-toggle="fullscreen" href="#">Toggle Fullscreen</a></li>
					<li><a data-toggle="localStorage" href="#">Clear Local Storage</a></li>
					<li><a
						href="<?php echo Yii::$app->user->identity->getUrl('logot')?>">Logout</a></li>
				</ul></li>

			<!-- Quick Apps -->
			<li class="hidden-xs dropdown pull-right"><a href="#"
				data-toggle="dropdown"> <i class="zmdi zmdi-apps"></i>
			</a>

				<div class="dropdown-menu pull-right" id="launch-apps">
					<div class="dropdown-header bg-teal">APPS</div>

					<div class="la-body">
						<div class="lab-item">
							<a href="/calendar" class="bg-red"> <i class="zmdi zmdi-calendar"></i>
							</a> <small>Calendar</small>
						</div>

						<div class="lab-item">
							<a href="/file" class="bg-green"> <i class="zmdi zmdi-file-text"></i>
							</a> <small>Files</small>
						</div>

						<div class="lab-item">
							<a href="/webmail" class="bg-blue"> <i class="zmdi zmdi-email"></i>
							</a> <small>Email</small>
						</div>

						<div class="lab-item">
							<a href="http://192.168.10.22" class="bg-orange"> <i
								class="zmdi zmdi-trending-up"></i>
							</a> <small>Git-22</small>
						</div>

						<div class="lab-item">
							<a href="http://192.168.10.24" class="bg-cyan"> <i
								class="zmdi zmdi-view-headline"></i>
							</a> <small>IT Helpdesk</small>
						</div>

						<div class="lab-item">
							<a href="#" class="bg-teal"> <i class="zmdi zmdi-image"></i>
							</a> <small>Gallery</small>
						</div>
					</div>
				</div></li>
			<!-- Time -->
			<li class="pull-right hidden-xs">
				<div id="time">
					<span id="t-hours"></span> <span id="t-min"></span> <span
						id="t-sec"></span>
				</div>
			</li>
		</ul>
	</header>

	<aside id="sidebar">
     <?= Menu::widget ( [ 'encodeLabels' => false,'activateParents' => true,'items' => $this->context->renderNav (),'options' => [ 'class' => 'side-menu' ] ] );?>

         
            <!--| MAIN MENU |-->
		<ul class="side-menu">
			<li class="active"><a href="index-2.html"> <i class="zmdi zmdi-home"></i>
					<span>Home</span>
			</a></li>
			<li><a href="typography.html"> <i class="zmdi zmdi-format-underlined"></i>
					<span>Typography<span class="label label-danger">New</span></span>
			</a></li>
			<li><a href="widgets.html"> <i class="zmdi zmdi-widgets"></i> <span>Widgets</span>
			</a></li>
			<li class="sm-sub"><a href="#"> <i class="zmdi zmdi zmdi-view-list"></i>
					<span>Tables</span>
			</a>
				<ul>
					<li><a href="normal-tables.html">Normal Tables</a></li>
					<li><a href="data-tables.html">Data Tables</a></li>
				</ul></li>
			<li class="sm-sub"><a href="#"> <i class="zmdi zmdi-collection-text"></i>
					<span>Forms <span class="label label-warning">New</span></span>
			</a>
				<ul>
					<li><a href="form-elements.html">Basic Form Elements</a></li>
					<li><a href="form-components.html">Form Components</a></li>
					<li><a href="form-examples.html">Form Examples</a></li>
					<li><a href="form-validation.html">Form Validation</a></li>
				</ul></li>
			<li class="sm-sub"><a href="#"> <i class="zmdi zmdi-swap-alt"></i> <span>User
						Interface</span>
			</a>
				<ul>
					<li><a href="colors.html">Colors</a></li>
					<li><a href="animations.html">Animations</a></li>
					<li><a href="buttons.html">Buttons</a></li>
					<li><a href="icons.html">Icons</a></li>
					<li><a href="alerts.html">Alerts</a></li>
					<li><a href="notification-dialog.html">Notifications & Dialogs</a></li>
					<li><a href="media.html">Media</a></li>
					<li><a href="components.html">Components</a></li>
					<li><a href="other-components.html">Others</a></li>
				</ul></li>
			<li><a href="charts.html"> <i class="zmdi zmdi-trending-up"></i> <span>Charts</span>
			</a></li>
			<li><a href="calendar.html"> <i class="zmdi zmdi-calendar"></i> <span>Calendar
						<span class="label label-primary">12</span>
				</span>
			</a></li>
			<li class="sm-sub"><a href="#"> <i class="zmdi zmdi-image"></i> <span>Photo
						Gallery</span>
			</a>
				<ul>
					<li><a href="photos.html">Default</a></li>
					<li><a href="photo-timeline.html">Timeline</a></li>
				</ul></li>
			<li><a href="generic-classes.html"> <i class="zmdi zmdi-layers"></i>
					<span>Generic Classes</span>
			</a></li>
			<li class="sm-sub sms-bottom"><a href="#"> <i
					class="zmdi zmdi-collection-item"></i> <span>Sample Pages</span>
			</a>
				<ul>
					<li><a href="profile-about.html">Profile</a></li>
					<li><a href="list-view.html">List View</a></li>
					<li><a href="messages.html">Messages</a></li>
					<li><a href="pricing-table.html">Pricing Table</a></li>
					<li><a href="contacts.html">Contacts</a></li>
					<li><a href="invoice.html">Invoice</a></li>
					<li><a href="login.html">Login and Sign Up</a></li>
					<li><a href="lockscreen.html">Lockscreen</a></li>
					<li><a href="404.html">Error 404</a></li>
				</ul></li>

		</ul>
	</aside>
			 <?=Breadcrumbs::widget ( [ 'links' => isset ( $this->params ['breadcrumbs'] ) ? $this->params ['breadcrumbs'] : [ ] ] )?>

	<!--body wrapper start-->
	<section id="content" class="main_wrapper">
			<?= FlashMessage::widget()?>
			<?= ShadowWidget::widget ()?>
                <?=$content;?>

			</section>

	<footer id="footer">

		<div class="row text-center">
			<p>&copy; 2016-<?php echo date('Y')?>  <a target="_blank"
					href="<?= Url::home();?>"><?= Yii::$app->name ?></a> | All Rights
				Reserved. Powered By <a target="_blank"
					href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
			</p>

		</div>


	</footer>



	<!-- body content end-->

	<!-- Javascript Libraries  -->
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/jquery/dist/jquery.min.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/bootstrap/dist/js/bootstrap.min.js' )?>"></script>

	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/flot/jquery.flot.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/flot/jquery.flot.resize.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/flot-orderBars/js/jquery.flot.orderBars.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/flot.curvedlines/curvedLines.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/flot-orderBars/js/jquery.flot.orderBars.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/sparklines/jquery.sparkline.min.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js' )?>"></script>

	<script
		src="<?php echo $this->theme->getUrl ('vendors/bootstrap-growl/bootstrap-growl.min.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/moment/min/moment.min.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('vendors/bower_components/fullcalendar/dist/fullcalendar.min.js' )?>"></script>

	<!-- Charts - Please read the read-me.txt inside the js folder-->
	<script
		src="<?php echo $this->theme->getUrl ('js/flot-charts/curved-line-chart.js' )?>"></script>
	<script
		src="<?php echo $this->theme->getUrl ('js/flot-charts/bar-chart.js' )?>"></script>
	<script src="<?php echo $this->theme->getUrl ('js/charts.js' )?>"></script>

	<!-- Placeholder for IE9 -->
	<!--[if IE 9 ]>
            <script src="<?php echo $this->theme->getUrl ('vendors/bower_components/jquery-placeholder/jquery.placeholder.min.js' )?>"></script>
        <![endif]-->

	<script src="<?php echo $this->theme->getUrl ('js/functions.js' )?>"></script>


<?php

$this->endBody()?>

</body>
<?php

$this->endPage()?>

</html>

