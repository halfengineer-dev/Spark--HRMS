<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Project */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="card">
		<div class="project-index">
            <?=  \app\components\PageHeader::widget(); ?>
             </div>

	</div>
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Projects'); ?></header>
		<div class="card-body">
			<div class="content-section">
					
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
		</div>
	</div>
</div>





