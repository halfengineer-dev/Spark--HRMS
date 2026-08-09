<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\pms\models\SettingsForm $model */
/** @var TActiveForm $form */

$this->title = Yii::t('app', 'PMS Settings');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'PMS'), 'url' => ['/pms']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Settings');
?>
<div class="wrapper">
	<div class="card shadow-sm border-0 rounded-lg">
		<div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
			<h5 class="card-title mb-0 font-weight-bold text-dark">
				<i class="fa fa-sliders-h text-primary mr-2" style="color: #4f46e5 !important;"></i>
				<?= Yii::t('app', 'Project Management Settings') ?>
			</h5>
			<span class="badge badge-light text-muted font-weight-normal px-3 py-2">
				<i class="fa fa-cog mr-1"></i> Global Configuration
			</span>
		</div>
		<div class="card-body p-4">	
			<?php
			$form = TActiveForm::begin([
				'id' => 'setting-form',
				'layout' => TActiveForm::LAYOUT_HORIZONTAL,
				'enableAjaxValidation' => false,
				'enableClientValidation' => false
			]);
			?>
			<div class="row g-3">
				<div class="col-md-6 mb-3">
					<div class="p-3 border rounded-lg bg-light h-100 shadow-sm">
						<div class="form-check form-switch mb-0">
							<?php echo $model->getFormField($form, 'enable'); ?>
						</div>
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="p-3 border rounded-lg bg-light h-100 shadow-sm">
						<div class="form-check form-switch mb-0">
							<?php echo $model->getFormField($form, 'allowExtendTaskEndDate'); ?>
						</div>
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="p-3 border rounded-lg bg-light h-100 shadow-sm">
						<div class="form-check form-switch mb-0">
							<?php echo $model->getFormField($form, 'autoApproveStatusIfMerged'); ?>
						</div>
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="p-3 border rounded-lg bg-light h-100 shadow-sm">
						<div class="form-check form-switch mb-0">
							<?php echo $model->getFormField($form, 'autoDeleteUserInProject'); ?>
						</div>
					</div>
				</div>
			</div>

			<div class="text-center mt-4">
				<?= Html::submitButton(Yii::t('app', 'Save Configurations'), ['class' => 'btn btn-primary font-weight-bold px-4 py-2', 'style' => 'background-color: #4f46e5; border-color: #4f46e5;']) ?>
			</div>

			<?php TActiveForm::end(); ?>
		</div>
	</div>
</div>