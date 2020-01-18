<?php
   use app\components\TActiveForm;
   use app\components\TGridView;
   use app\modules\company\models\Company;
   use miloschuman\highcharts\Highcharts;
   use yii\helpers\ArrayHelper;
   use yii\helpers\Html;
   use yii\helpers\Url;
   use yii\jui\DatePicker;
   use yii\widgets\Pjax;
   use app\modules\pms\models\Milestone;
   
   /* @var $this yii\web\View */
   /* @var $searchModel app\modules\pms\models\search\Task */
   /* @var $dataProvider yii\data\ActiveDataProvider */
   
   /* $this->title = Yii::t('app', 'Index'); */
   $this->params['breadcrumbs'][] = [
       'label' => Yii::t('app', 'Report'),
       'url' => [
           'index'
       ]
   ];
   $this->params['breadcrumbs'][] = Yii::t('app', 'Milestone');
   ;
   ?>
<div class="wrapper">
      <div class="card">
         <header class="card-header head-border"> <?php echo Yii::t('app','Milestone Report').' : '. current( $dates ).' to '. end( $dates );?> </header>
         <div class="task-index card-body">
           
            <?php
               TActiveForm::begin([
                   'id' => 'milestone-form',
                   'options'=>[
                       'class'=>'row'
                   ],
                   'method' => "GET",
                   'action' => Url::to([
                       '/pms/report/milestone'
                   ])
               ]);
               ?>
            <div class="col-sm-3">
               <label>Company&nbsp;&nbsp;</label>
               <?php
                  echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                      'prompt' => '---Select Company---',
                      'class' => 'form-control'
                  ]);
                  ?>
            </div>
            <div class="col-sm-3">
               <label>Month&nbsp;&nbsp;</label> <br>
               <?php
                  echo DatePicker::widget([
                      'name' => 'date',
                      'attribute' => 'date',
                      'value' => $date,
                      // 'dateFormat' => 'yyyy-MM',
                      'options' => [
                          'autoclose' => true,
                          'endDate' => date("Y-m-d"),
                          'minViewMode' => 'months'
                      ],
                      'clientOptions' => [
                          'maxDate' => 'yyyy-MM',
                          'changeYear' => true
                      ]
                  ]);
                  ?>
            </div>
            <div class="col-sm-2">
               <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'milestone-form-submit','class' =>  'btn btn-success mt-20' ]) ?>
            </div>
          
            <div class="col-sm-4">
               <div class="well extended-summary float-right">
                  Total Amount : <?php echo Milestone::getNewMilestones( $dates,$company_id); ?> ( USD ) <br>
                  New Amount : <?php echo Milestone::getNewMilestones( $dates,$company_id, false); ?> ( USD ) <br>
                  Extened Amount : <?php echo Milestone::getNewMilestones( $dates,$company_id, true); ?> ( USD ) <br>
               </div>
            </div>

              <?php TActiveForm::end(); ?>
               <ul class="nav nav-tabs">
               <li <?php if($duration == '7'){?> class="active" <?php }?>><a
                  href="<?=Url::to(['milestone', 'duration' => '7','company_id'=> $company_id])?>">Weekly</a></li>
               <li <?php if($duration == '30'){?> class="active" <?php }?>><a
                  href="<?=Url::to(['milestone', 'duration' => '30','company_id'=> $company_id])?>">Monthly</a></li>
            </ul>
            <?php
               echo Highcharts::widget([
                   'options' => [
                       'credits' => array(
                           'enabled' => false
                       ),
               
                       'title' => [
                           'text' => 'Milestone Report'
                       ],
                       'chart' => [
                           'type' => 'spline'
                       ],
                       'xAxis' => [
                           'categories' => array_values($dates)
                       ],
                       'yAxis' => [
                           'title' => [
                               'text' => 'Amount (USD)'
                           ]
                       ],
                       'series' => [
                           [
                               'name' => 'New',
                               'data' => array_values($data['new'])
                           ],
                           [
                               'name' => 'Extended',
                               'data' => array_values($data['extended'])
                           ],
                           [
                               'name' => 'Completed',
                               'data' => array_values($data['completed'])
                           ]
                       ]
                   ]
               ]);
               
               ?>
            <div class="row">
              <div class="col-md-12">
               <?php echo $this->render('/milestone/_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
            </div>
          </div>
         </div>
      </div>
   </div>
