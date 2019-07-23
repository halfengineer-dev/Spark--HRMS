<?php
use app\components\TActiveForm;
use app\modules\attendance\models\LeaveRequest;
use yii\helpers\Html;
use yii\helpers\Url;

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Records'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Todays Attendance Report');;
?>

<div class="wrapper">
	<div class="vd_content-section clearfix">
		<div class="row">
			<div class="col-md-12">
				<div class=" panel ">
				<div class="panel-heading head-border">Attendance Sheet</div>
					<div class=" panel-body ">
					<a
						href="<?php echo Url::toRoute(['today','id'=>$id,'email'=>Yii::$app->user->identity->email])?>"
						class="btn btn-xs btn-success pull-right"><i
						class="fa fa-envelope"></i> Email
					</a>  

						 <?php echo $output; ?>
					</div>
				</div>



			</div>
		</div>
	</div>
</div>