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
<div class="user-create card">
	  	<?=  TPageHeader::widget(); ?>
   
</div>

	<div class="content-section clearfix card">
		<?= $this->render ( '_form', [ 'model' => $model ] )?></div>
</div>

