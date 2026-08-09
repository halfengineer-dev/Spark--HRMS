<?php
use app\modules\pms\models\Client;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\base\TDashboard;
use yii\helpers\Html;

$this->title = Yii::t('app', 'PMS Dashboard');
$this->params['breadcrumbs'][] = Yii::t('app', 'Project Management');

$activeClientsCount = Client::findActive()->count();
$activeProjectsCount = Project::getActiveQuery()->count();
$pendingTasksCount = Task::getPendingTask()->count();
$pendingTaskTime = Task::getPendingTaskTime();

$tasks = Task::monthly();
$tasksTimeEstimated = Task::monthlyTime();
$tasksTimeActual = Task::monthlyTime('actual_time');
?>

<div class="wrapper pms-dashboard">

	<!-- Header Welcome Banner -->
	<div class="card shadow-sm border-0 rounded-lg mb-4">
		<div class="card-body p-4 bg-white rounded-lg">
			<div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
				<div>
					<h3 class="font-weight-bold mb-1 text-dark d-flex align-items-center">
						<i class="fa fa-project-diagram text-primary mr-2" style="color: #4f46e5 !important;"></i>
						<?= Yii::t('app', 'Welcome back, ') ?> <?= Html::encode(Yii::$app->user->identity->full_name) ?>
					</h3>
					<p class="text-muted small mb-0">
						<?= Yii::t('app', 'Monitor active projects, task deliverables, time estimations, and client statuses.') ?>
					</p>
				</div>
				<div class="d-flex align-items-center gap-2">
					<a href="<?= Url::toRoute(['/pms/project/index']) ?>" class="btn btn-sm btn-outline-primary font-weight-bold px-3 py-2" style="border-color: #4f46e5; color: #4f46e5;">
						<i class="fa fa-cubes mr-1"></i> <?= Yii::t('app', 'Projects') ?>
					</a>
					<a href="<?= Url::toRoute(['/pms/task/index']) ?>" class="btn btn-sm btn-primary font-weight-bold px-3 py-2" style="background-color: #4f46e5; border-color: #4f46e5;">
						<i class="fa fa-tasks mr-1"></i> <?= Yii::t('app', 'Tasks') ?>
					</a>
				</div>
			</div>
		</div>
	</div>

	<!-- Top Metric Cards -->
	<div class="row mb-4">
		<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-3 mb-xl-0">
			<a href="<?= Url::toRoute(['/pms/client/index']) ?>" class="text-decoration-none">
				<div class="pms-stat-card card-clients">
					<div class="stat-icon">
						<i class="fa fa-users"></i>
					</div>
					<div class="stat-value"><?= number_format($activeClientsCount) ?></div>
					<div class="stat-label"><?= Client::label(2) ?></div>
				</div>
			</a>
		</div>

		<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-3 mb-xl-0">
			<a href="<?= Url::toRoute(['/pms/project/index']) ?>" class="text-decoration-none">
				<div class="pms-stat-card card-projects">
					<div class="stat-icon">
						<i class="fa fa-project-diagram"></i>
					</div>
					<div class="stat-value"><?= number_format($activeProjectsCount) ?></div>
					<div class="stat-label"><?= Project::label(2) ?></div>
				</div>
			</a>
		</div>

		<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-3 mb-sm-0">
			<a href="<?= Url::toRoute(['/pms/task/pending']) ?>" class="text-decoration-none">
				<div class="pms-stat-card card-tasks">
					<div class="stat-icon">
						<i class="fa fa-tasks"></i>
					</div>
					<div class="stat-value"><?= number_format($pendingTasksCount) ?></div>
					<div class="stat-label"><?= Yii::t('app', 'Pending Tasks') ?></div>
				</div>
			</a>
		</div>

		<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
			<a href="<?= Url::toRoute(['/pms/task/pending']) ?>" class="text-decoration-none">
				<div class="pms-stat-card card-time">
					<div class="stat-icon">
						<i class="fa fa-clock"></i>
					</div>
					<div class="stat-value"><?= Html::encode($pendingTaskTime) ?></div>
					<div class="stat-label"><?= Yii::t('app', 'Pending Task Time') ?></div>
				</div>
			</a>
		</div>
	</div>

	<!-- Monthly Performance Chart Card -->
	<div class="card shadow-sm border-0 rounded-lg mb-4">
		<div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
			<h5 class="card-title mb-0 font-weight-bold text-dark">
				<i class="fa fa-chart-line text-primary mr-2" style="color: #4f46e5 !important;"></i>
				<?= Yii::t('app', 'Monthly Task Volume & Time Comparison') ?>
			</h5>
			<span class="badge badge-light text-muted font-weight-normal px-3 py-2">
				<i class="fa fa-calendar-alt mr-1"></i> Deliverable Trends
			</span>
		</div>
		<div class="card-body p-4">
			<div class="row">
				<div class="col-md-12">
					<?php
					echo Highcharts::widget([
						'options' => [
							'credits' => [
								'enabled' => false
							],
							'title' => [
								'text' => null
							],
							'chart' => [
								'type' => 'spline',
								'height' => 380,
								'backgroundColor' => 'transparent'
							],
							'tooltip' => [
								'shared' => true,
								'crosshairs' => true
							],
							'xAxis' => [
								'categories' => array_keys($tasks),
								'labels' => [
									'style' => [
										'fontWeight' => '600',
										'color' => '#64748b'
									]
								]
							],
							'yAxis' => [
								'title' => [
									'text' => 'Volume / Hours',
									'style' => [
										'color' => '#64748b',
										'fontWeight' => '600'
									]
								],
								'gridLineDashStyle' => 'Dash'
							],
							'series' => [
								[
									'name' => Yii::t('app', 'Tasks Created'),
									'data' => array_values($tasks),
									'color' => '#4f46e5'
								],
								[
									'name' => Yii::t('app', 'Estimated Time (Hrs)'),
									'data' => array_values($tasksTimeEstimated),
									'color' => '#10b981'
								],
								[
									'name' => Yii::t('app', 'Actual Time Spent (Hrs)'),
									'data' => array_values($tasksTimeActual),
									'color' => '#ef4444'
								]
							]
						]
					]);
					?>
				</div>
			</div>
		</div>
	</div>

	<!-- Assigned My Tasks Grid Card -->
	<div class="card shadow-sm border-0 rounded-lg mb-4">
		<div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
			<h5 class="card-title mb-0 font-weight-bold text-dark">
				<i class="fa fa-list-check text-primary mr-2" style="color: #4f46e5 !important;"></i>
				<?= Yii::t('app', 'My Assigned Tasks') ?>
			</h5>
			<a href="<?= Url::toRoute(['/pms/task/index']) ?>" class="btn btn-sm btn-link text-primary font-weight-bold" style="color: #4f46e5 !important;">
				<?= Yii::t('app', 'View All Tasks') ?> <i class="fa fa-arrow-right ml-1"></i>
			</a>
		</div>
		<div class="card-body p-4">
			<?php
			$searchModel = new \app\modules\pms\models\search\Task();
			$q = Yii::$app->request->queryParams;
			$q['Task[assign_to_id]'] = Yii::$app->user->id;
			$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
			?>
			<?php
			echo $this->render('/task/_grid', [
				'dataProvider' => $dataProvider,
				'searchModel' => $searchModel
			]);
			?>
		</div>
	</div>

	<!-- Recent Activities Card -->
	<div class="card shadow-sm border-0 rounded-lg mb-4">
		<div class="card-body p-4">
			<?php
			echo TDashboard::widget([
				'items' => [
					[
						'label' => 'Recent Activities',
						'url' => Url::toRoute([
							'/feed/module',
							'id' => $this->context->module->id
						])
					]
				]
			]);
			?>
		</div>
	</div>

</div>