<?php
use app\base\TPageHeader;

/* @var $this yii\web\View */
/* @var $model app\models\User */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Users'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>
<div class="wrapper">
<div class="user-create">
	<div class="panel">
    	<?=  TPageHeader::widget(); ?>
    </div>
</div>

	<div class="content-section clearfix panel">
		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>

