<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\electricity\models\Reading */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Electricities'),
    'url' => [
        '/electricity'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Readings'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="reading-create">
			<?=\app\components\PageHeader::widget();?>
		</div>
	</div>

	<div class="content-section clearfix card">
		<?=$this->render('_form', ['model' => $model])?>
	</div>
</div>


