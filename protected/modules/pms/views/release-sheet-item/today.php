<?php
use app\models\User;
use yii\helpers\Url;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\ReleaseSheetItem */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Release Sheet Items'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="release-sheet-item-index">
			<?=  \app\components\PageHeader::widget(['title'=>'Release Sheet Today']); ?>
		 </div>
	</div>

	<div class="card">
		<header class="card-header">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<div class="card-body">
			<?php echo $this->render('_ajax-grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
		<div class="row mt-3">
				<div class="col-md-6">
			<?php
if (User::hasRankGreaterThan('9000') || User::isAdmin()) {
    echo Html::a('Send to Team', Url::toRoute([
        'today',
        'send' => true
    ]), [
        'class' => 'btn-large btn btn-success'
    ]);
}
?>
			</div>
				<div class="col-md-6 text-md-right">
				<?php
    if (User::hasRankGreaterThan('9000') || User::isAdmin()) {
        echo Html::a('Send Report', Url::toRoute([
            'report',
            'send' => true
        ]), [
            'class' => 'btn-large btn btn-danger'
        ]);
    }
    ?>
			</div>
			</div>

		</div>
	</div>
</div>

