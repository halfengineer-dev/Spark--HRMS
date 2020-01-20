<?php
   use app\components\TDashBox;
   use yii\helpers\Url;
   use miloschuman\highcharts\Highcharts;
   use app\modules\helpdesk\models\Ticket;
   use app\modules\helpdesk\models\Type;
   use app\modules\helpdesk\models\Permission;
   use app\base\TBaseDashBox;
   ?>
<div class="wrapper">
   <div class="card">
      <div class="card-body pb-0">
         <?php
            echo TBaseDashBox::widget([
                'items' => [
                    [
                        'url' => Url::toRoute([
                            'ticket/index'
                        ]),
            
                        'data' => Ticket::find()->where([
                            'in',
                            'state_id',
                            [
                                Ticket::STATE_NEW,
                                Ticket::STATE_ASSIGNED,
                                Ticket::STATE_INPROGRESS
                           ]
                        ])->count(),  
                        'header' => 'Pending Tickets'
                    ],
                    [
                        'url' => Url::toRoute([
                            'ticket/index'
                        ]),
                        
                        'data' => Ticket::find()->count(),
                        'header' => 'Tickets'
                    ],
                    [
                        'url' => Url::toRoute([
                            'permission/index'
                        ]),
            
                        'data' => Permission::find()->where([
                            'in',
                            'state_id',
                            [
                                Permission::STATE_NEW,
                                Permission::STATE_ASSIGNED,
                                Permission::STATE_INPROGRESS
                            ]
                            
                        ])->count(),
                        'header' => 'Pending Permissions'
                    ],
                    [
                        'url' => Url::toRoute([
                            'permission/index'
                        ]),
                        
                        'data' => Permission::find()->count(),
                        'header' => 'Permissions'
                    ],
                   
                ]
            ]);
            ?>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
         Welcome <strong>
         <?php echo Yii::$app->user->identity->full_name; ?>
         </strong>
      </div>
   </div>
   <div class="card">
      <div class="card-body">
        <div class="row">
        <div class="col-md-6">
            <?php
               $data = Ticket::monthly();
               echo Highcharts::widget([
                   'options' => [
                       'credits' => array(
                           'enabled' => false
                       ),
               
                       'title' => [
                           'text' => 'Monthly  '
                       ],
                       'chart' => [
                           'type' => 'spline'
                       ],
                       'xAxis' => [
                           'categories' => array_keys($data)
                       ],
                       'yAxis' => [
                           'title' => [
                               'text' => 'Count'
                           ]
                       ],
                       'series' => [
                           [
                               'name' => Ticket::label(2),
                               'data' => array_values($data)
                           ]
                       ]
                   ]
               ]);
               ?>
         </div>
         <div class="col-md-6">
            <?php
               $data = Permission::monthly();
               echo Highcharts::widget([
                   'options' => [
                       'credits' => array(
                           'enabled' => false
                       ),
               
                       'title' => [
                           'text' => 'Monthly  '
                       ],
                       'chart' => [
                           'type' => 'spline'
                       ],
                       'xAxis' => [
                           'categories' => array_keys($data)
                       ],
                       'yAxis' => [
                           'title' => [
                               'text' => 'Count'
                           ]
                       ],
                       'series' => [
                           [
                               'name' => Permission::label(2),
                               'data' => array_values($data)
                           ]
                       ]
                   ]
               ]);
               ?>
         </div>
      </div>
  </div>
   </div>
   <div class="clearfix"></div>
   <div class="card">
      <div class="card-body">
         <?php
            $searchModel = new \app\modules\helpdesk\models\search\Ticket();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            // $dataProvider->pagination->pageSize = 5;
            
            echo $this->render('/ticket/_grid', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel
            ]);
            
            ?>
      </div>
   </div>
</div>