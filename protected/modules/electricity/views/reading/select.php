<?php
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $items array */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Meters'),
    'url' => [
        '/reading'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Meters'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>

<div class="wrapper">
	<div class="card">
		<div class="card-body">
			<div class="page-head">
				<h1 class="float-start"><?php echo Yii::t('app', 'Meters'); ?> </h1>
			</div>
		</div>
	</div>

	<!-- Display Types in Small Boxes -->
	<div class="row">
        <?php foreach ($meters as $meter) { ?>
    <div class="col-sm-3 mb-4">
			<div class="card type-box">
				<div class="card-body">
					<a style="color: #33b5e5;"
						href="<?= Url::toRoute(['reading/add', 'id' => $meter->id]) ?>">
						<div class="text-center">
							<i class="fa fa-tachometer-alt fa-3x mb-3"></i>
							<h5 class="card-title"><?= Html::encode($meter->meter_number) ?></h5>
						</div>
					</a>
				</div>
			</div>
		</div>
<?php } ?>

    </div>
</div>

