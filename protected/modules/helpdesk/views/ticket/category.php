<?php
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\helpdesk\models\search\Type */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Category'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>

<div class="wrapper">
	<div class="card">

		<div class="card-body">

			<h2>
			<?php echo Yii::t('app','Category')?>
			
			</h2>

		</div>
	</div>
	<div class="card">
		<div class="card-body">
		<a href="<?= Url::toRoute(['permission/add', 'id' => $model->id])?>">
			<div class="row mr0 green">
				<div class="left-section col-sm-2 text-center">
					<h3>Permission</h3>
				</div>
				<div class="right-section col-sm-10">
					<p>Permission based tickets are used for permissions like git
						access, db access, bday celebration, parties, trips etc.</p>
				</div>
			</div>
		</a>
	</div>
</div>
	<div class="card">
		<div class="card-body">
		<a href="<?= Url::toRoute(['ticket/add', 'id' => $model->id])?>">
			<div class="row mr0 green">
				<div class="left-section col-sm-2 text-center">
					<h3>Ticket</h3>
				</div>
				<div class="right-section col-sm-10">
					<p>Report based ticket are used for daily issues tickets like->
						internet problem, credential, server problem, stationary etc.</p>
				</div>
			</div>
		</a>
	</div>
	</div>

</div>