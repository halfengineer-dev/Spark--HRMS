<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use app\base\TPageHeader;
   
   /* @var $this yii\web\View */
   /* @var $searchModel app\models\search\Department */
   /* @var $dataProvider yii\data\ActiveDataProvider */
   
   /* $this->title = Yii::t('app', 'Index');*/
   $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Departments'), 'url' => ['index']];
   $this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
   ?>
<div class="wrapper">
      <div class="card">
         <div
            class="department-index">
            <?=  TPageHeader::widget(); ?>
         </div>
      </div>
      <div class="card">
         <header class="card-header head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
         <div class="card-body">
            <div class="content-section clearfix">
               <?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
            </div>
         </div>
      </div>
   </div>
