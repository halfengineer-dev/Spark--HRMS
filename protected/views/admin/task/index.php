<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index');*/
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tasks'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
    <div class="user-index">
        <div class="panel panel-info">
            <div class="panel-heading">
                <?=\ app\components\PageHeader::widget(); ?>

                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
            </div>

        
        
                    <div class="panel-body">
                        <?php // echo strtoupper(Yii::$app->controller->action->id); ?>
                    <?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
                </div>
            </div>
           </div>
           </div>