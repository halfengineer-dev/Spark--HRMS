<?php
use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Menu;

$user = Yii::$app->user->identity;

/* @var $this \yii\web\View */
/* @var $content string */
// $this->title = yii::$app->name;

AppAsset::register($this);
?>
<?php

$this->beginPage()?>
<html lang="<?=Yii::$app->language?>">
<head>
<meta charset="<?=Yii::$app->charset?>" />
    <?=Html::csrfMetaTags ()?>
   
<script type="text/javascript">

    var base_url = "<?=Url::toRoute("/");?>";

    </script>
    <?php
    
    $this->head()?>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport"
	content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title><?=Html::encode ( $this->title )?></title>

<!-- Global stylesheets -->
<link
	href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900"
	rel="stylesheet" type="text/css">
<link
	href="<?php
echo $this->theme->getUrl('global_assets/css/icons/icomoon/styles.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php
echo $this->theme->getUrl('assets/css/bootstrap.min.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php
echo $this->theme->getUrl('assets/css/bootstrap_limitless.min.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php
echo $this->theme->getUrl('global_assets/css/icons/icomoon/styles.css')?>assets/css/layout.min.css"
	rel="stylesheet" type="text/css">
<link
	href="<?php
echo $this->theme->getUrl('assets/css/components.min.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php
echo $this->theme->getUrl('assets/css/colors.min.css')?>a"
	rel="stylesheet" type="text/css">
<!-- /global stylesheets -->

<!-- Core JS files -->
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/main/jquery.min.js')?>"></script>
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/main/bootstrap.bundle.min.js')?>"></script>
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/plugins/loaders/blockui.min.js')?>"></script>
<!-- /core JS files -->

<!-- Theme JS files -->
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/plugins/visualization/d3/d3.min.js')?>"></script>
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/plugins/visualization/d3/d3_tooltip.js')?>"></script>
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/plugins/forms/styling/switchery.min.js')?>"></script>
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/plugins/forms/selects/bootstrap_multiselect.js')?>"></script>
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/plugins/ui/moment/moment.min.js')?>"></script>
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/plugins/pickers/daterangepicker.js')?>"></script>

<script src="<?php
echo $this->theme->getUrl('assets/js/app.js')?>"></script>
<script
	src="<?php
echo $this->theme->getUrl('global_assets/js/demo_pages/dashboard.js')?>"></script>
<!-- /theme JS files -->

</head>


<body class="navbar-top">
<?php

$this->beginBody()?>
	<!-- Main navbar -->
	<div class="navbar navbar-expand-md navbar-dark fixed-top">
		<div class="navbar-brand">
			<a href="index.html" class="d-inline-block">
				<h3>ProMIS.ONE</h3>
			</a>
		</div>

		<div class="d-md-none">
			<button class="navbar-toggler" type="button" data-toggle="collapse"
				data-target="#navbar-mobile">
				<i class="icon-tree5"></i>
			</button>
			<button class="navbar-toggler sidebar-mobile-main-toggle"
				type="button">
				<i class="icon-paragraph-justify3"></i>
			</button>
		</div>

		<div class="collapse navbar-collapse" id="navbar-mobile">
			<ul class="navbar-nav">
				<li class="nav-item"><a href="#"
					class="navbar-nav-link sidebar-control sidebar-main-toggle d-none d-md-block">
						<i class="icon-paragraph-justify3"></i>
				</a></li>


			</ul>

			<span class=" ml-md-3 mr-md-auto d-flex">
				<div class="input-group  rounded-round mr-5">
					<input type="text" class="form-control" placeholder="Search">
					<div class="input-group-append">
						<button type="button" class="btn btn-light dropdown-toggle"
							data-toggle="dropdown" aria-expanded="false">Catagory</button>
						<div class="dropdown-menu dropdown-menu-right"
							x-placement="bottom-end">
							<a href="#" class="dropdown-item"><label> <input type="checkbox"
									value="" name="Search[option][]" checked=""> <span>Project</span></label></a>
							<a href="#" class="dropdown-item"><label> <input type="checkbox"
									value="" name="Search[option][]" checked=""> <span>Task</span></label></a>
						</div>
					</div>
				</div>

				<div
					class="alert bg-success text-white alert-dismissible padd4 mb-auto full-width">
					<button type="button" class="close padd4">
						<span><i class="icon-stop2"></i></span>
					</button>
					<a href="#" class="alert-link">83067 [2019-01-25] [Medium] New</a>
				</div>

			</span>

			<ul class="navbar-nav">
				<li class="nav-item dropdown"><a href="#"
					class="navbar-nav-link dropdown-toggle caret-0"
					data-toggle="dropdown"> <i class="icon-enter"></i> <span
						class="d-md-none ml-2">Quick Links</span> <span
						class="badge badge-pill bg-warning-400 ml-auto ml-md-0">9</span>
				</a>

					<div class="dropdown-menu dropdown-content wmin-md-350">
						<div class="dropdown-content-header">
							<span class="font-weight-semibold">Quick Links</span> <a href="#"
								class="text-default"><i class="icon-sync"></i></a>
						</div>

						<div class="dropdown-content-body dropdown-scrollable">
							<ul class="media-list">
								<li class="media">
									<div class="mr-3">
										<a href="#"
											class="btn bg-transparent border-primary text-primary rounded-round border-2 btn-icon btn-sm"><i
											class="icon-briefcase "></i></a>
									</div>

									<div class="media-body">
										<a href="#">Webmail</a>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<a href="#"
											class="btn bg-transparent border-warning text-warning rounded-round border-2 btn-icon btn-sm"><i
											class="icon-briefcase "></i></a>
									</div>

									<div class="media-body">
										<a href="#">TMS</a>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<a href="#"
											class="btn bg-transparent border-info text-info rounded-round border-2 btn-icon btn-sm"><i
											class="icon-briefcase "></i></a>
									</div>

									<div class="media-body">
										<a href="#">It Work</a>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<a href="#"
											class="btn bg-transparent border-success text-success rounded-round border-2 btn-icon btn-sm"><i
											class="icon-briefcase "></i></a>
									</div>

									<div class="media-body">
										<a href="#">Hr Project 2018</a>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<a href="#"
											class="btn bg-transparent border-slate-600 text-slate-600 rounded-round border-2 btn-icon btn-sm"><i
											class="icon-briefcase "></i></a>
									</div>

									<div class="media-body">
										<a href="#">Business Project</a>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<a href="#"
											class="btn bg-transparent border-pink-400 text-pink-400 rounded-round border-2 btn-icon btn-sm"><i
											class="icon-briefcase "></i></a>
									</div>

									<div class="media-body">
										<a href="#">Git</a>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<a href="#"
											class="btn bg-transparent border-purple-600  text-purple-600  rounded-round border-2 btn-icon btn-sm"><i
											class="icon-briefcase "></i></a>
									</div>

									<div class="media-body">
										<a href="#">Admin Work</a>
									</div>
								</li>
							</ul>
						</div>

						<div class="dropdown-content-footer bg-light">
							<a href="#" class="text-grey mr-auto">See all quick links</a>
							<div>
								<a href="#" class="text-grey" data-popup="tooltip"
									title="Mark all as read"><i class="icon-radio-unchecked"></i></a>

							</div>
						</div>
					</div></li>
				<li class="nav-item dropdown"><a href="#"
					class="navbar-nav-link dropdown-toggle caret-0"
					data-toggle="dropdown"> <i class="icon-bubble-notification "></i> <span
						class="d-md-none ml-2">Notifications</span> <span
						class="badge badge-pill bg-warning-400 ml-auto ml-md-0">2</span>
				</a>

					<div
						class="dropdown-menu dropdown-menu-right dropdown-content wmin-md-350">
						<div class="dropdown-content-header">
							<span class="font-weight-semibold">Notifications</span> <a
								href="#" class="text-default"><i class="icon-compose"></i></a>
						</div>

						<div class="dropdown-content-body dropdown-scrollable">
							<ul class="media-list">
								<li class="media">
									<div class="mr-3 position-relative">
										<img
											src="<?php
        echo $this->theme->getUrl('global_assets/images/placeholders/placeholder.jpg')?>"
											width="36" height="36" class="rounded-circle" alt="">
									</div>

									<div class="media-body">
										<div class="media-title">
											<a href="#"> <span class="font-weight-semibold">James
													Alexander</span> <span
												class="text-muted float-right font-size-sm">04:58</span>
											</a>
										</div>

										<span class="text-muted">who knows, maybe that would be the
											best thing for me...</span>
									</div>
								</li>

								<li class="media">
									<div class="mr-3 position-relative">
										<img
											src="<?php
        echo $this->theme->getUrl('global_assets/images/placeholders/placeholder.jpg')?>"
											width="36" height="36" class="rounded-circle" alt="">
									</div>

									<div class="media-body">
										<div class="media-title">
											<a href="#"> <span class="font-weight-semibold">Margo Baker</span>
												<span class="text-muted float-right font-size-sm">12:16</span>
											</a>
										</div>

										<span class="text-muted">That was something he was unable to
											do because...</span>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<img
											src="<?php
        echo $this->theme->getUrl('global_assets/images/placeholders/placeholder.jpg')?>"
											width="36" height="36" class="rounded-circle" alt="">
									</div>
									<div class="media-body">
										<div class="media-title">
											<a href="#"> <span class="font-weight-semibold">Jeremy
													Victorino</span> <span
												class="text-muted float-right font-size-sm">22:48</span>
											</a>
										</div>

										<span class="text-muted">But that would be extremely strained
											and suspicious...</span>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<img
											src="<?php
        echo $this->theme->getUrl('global_assets/images/placeholders/placeholder.jpg')?>"
											width="36" height="36" class="rounded-circle" alt="">
									</div>
									<div class="media-body">
										<div class="media-title">
											<a href="#"> <span class="font-weight-semibold">Beatrix Diaz</span>
												<span class="text-muted float-right font-size-sm">Tue</span>
											</a>
										</div>

										<span class="text-muted">What a strenuous career it is that
											I've chosen...</span>
									</div>
								</li>

								<li class="media">
									<div class="mr-3">
										<img
											src="<?php
        echo $this->theme->getUrl('global_assets/images/placeholders/placeholder.jpg')?>"
											width="36" height="36" class="rounded-circle" alt="">
									</div>
									<div class="media-body">
										<div class="media-title">
											<a href="#"> <span class="font-weight-semibold">Richard Vango</span>
												<span class="text-muted float-right font-size-sm">Mon</span>
											</a>
										</div>

										<span class="text-muted">Other travelling salesmen live a life
											of luxury...</span>
									</div>
								</li>
							</ul>
						</div>

						<div class="dropdown-content-footer justify-content-center p-0">
							<a href="#" class="bg-light text-grey w-100 py-2"
								data-popup="tooltip" title="Load more"><i
								class="icon-menu7 d-block top-0"></i></a>
						</div>
					</div></li>

				<li class="nav-item dropdown dropdown-user"><a href="#"
					class="navbar-nav-link dropdown-toggle" data-toggle="dropdown"> <img
						src="<?php
    echo $this->theme->getUrl('global_assets/images/placeholders/placeholder.jpg')?>"
						class="rounded-circle" alt=""> <span>Victoria</span>
				</a>

					<div class="dropdown-menu dropdown-menu-right">
						<a href="#" class="dropdown-item"><i class="icon-user-plus"></i>
							My Profile</a> <a href="#" class="dropdown-item"><i
							class="icon-lock "></i> Change Password</a> <a href="#"
							class="dropdown-item"><i class="icon-help"></i> Help</a> <a
							href="#" class="dropdown-item"><i class="icon-user-lock "></i>
							Privacy</a> <a href="#" class="dropdown-item"><i
							class="icon-trophy3 "></i> My Achievements</a> <a href="#"
							class="dropdown-item"><i class="icon-wrench "></i> Report a
							problem</a> <a href="#" class="dropdown-item"><i
							class="icon-switch2"></i> Logout</a>
					</div></li>
			</ul>
		</div>
	</div>
	<!-- /main navbar -->
	<div class="page-content">

		<!-- Main sidebar -->
		<div
			class="sidebar sidebar-dark sidebar-main sidebar-fixed sidebar-expand-md">

			<!-- Sidebar mobile toggler -->
			<div class="sidebar-mobile-toggler text-center">
				<a href="#" class="sidebar-mobile-main-toggle"> <i
					class="icon-arrow-left8"></i>
				</a> Navigation <a href="#" class="sidebar-mobile-expand"> <i
					class="icon-screen-full"></i> <i class="icon-screen-normal"></i>
				</a>
			</div>
			<!-- /sidebar mobile toggler -->


			<!-- Sidebar content -->
			<div class="sidebar-content ps ps--active-y">

				<!-- User menu -->
				<div class="sidebar-user">
					<div class="card-body">
						<div class="media">
							<div class="mr-3">
								<a href="#"><img
									src="<?php
        echo $this->theme->getUrl('global_assets/images/placeholders/placeholder.jpg')?>"
									width="38" height="38" class="rounded-circle" alt=""></a>
							</div>

							<div class="media-body">
								<div class="media-title font-weight-semibold">Victoria Baker</div>
								<div class="font-size-xs opacity-50">
									<i class="icon-pin font-size-sm"></i> &nbsp;Santa Ana, CA
								</div>
							</div>

							<div class="ml-3 align-self-center">
								<a href="#" class="text-white"><i class="icon-pencil3"></i></a>
							</div>
						</div>
					</div>
				</div>
				<!-- /user menu -->


				<!-- Main navigation -->
				<div class="card card-sidebar-mobile">
					<ul class="nav nav-sidebar" data-nav-type="accordion">
							<?php
    
    if (method_exists($this->context, 'renderNav')) {
        ?>
			<?= Menu::widget ( [ 'encodeLabels' => false,'activateParents' => true,'items' => $this->context->renderNav (),'options' => [ 'class' => 'nav  nav-stacked side-navigation' ],'submenuTemplate' => "\n<ul class='child-list'>\n{items}\n</ul>\n" ] );?>
	<?php
    }
    ?>
						<!-- /page kits -->
					</ul>
				</div>
				<!-- /main navigation -->

			</div>
			<!-- /sidebar content -->

		</div>
		<!-- /main sidebar -->


		<!-- Main content -->
		<div class="content-wrapper">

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
							<a href="#" class="btn btn-link btn-float text-default"><i
								class="icon-calendar5 text-primary"></i> <span>Calender</span></a>
						</div>
					</div>
				</div>

				<div class="breadcrumb-line breadcrumb-line-light"></div>
			</div>
			<!-- /page header -->


			<!-- Content area -->
			<div class="content">
				<!-- dashboard content -->

                <?=$content;?>
					
						<!-- /dashboard content -->
			</div>
			<!-- /content area -->


			<!-- Footer -->
			<div class="navbar navbar-expand-md navbar-light">
				<div class="text-center d-lg-none w-100">
					<button type="button" class="navbar-toggler dropdown-toggle"
						data-toggle="collapse" data-target="#navbar-footer">
						<i class="icon-unfold mr-2"></i> Footer
					</button>
				</div>

				<div class="navbar-collapse collapse " id="navbar-footer">
					<span class="navbar-text text-center full-width">© 2019 ProMIS.ONE
						. All Rights Reserved</span>
				</div>
			</div>
			<!-- /footer -->

		</div>
		<!-- /main content -->

	</div>
	<?php

$this->endBody()?>
	</body>
	<?php

$this->endPage()?>
	</html>


