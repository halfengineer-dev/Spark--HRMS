<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Document */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Documents'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
    <div class="card">

        <div class="document-create">
            <?= \app\components\PageHeader::widget(); ?>
        </div>

    </div>

    <div class="content-section clearfix card">

        <?= $this->render('_form', ['model' => $model]) ?></div>
</div>