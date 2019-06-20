<?php
use app\base\TPageHeader;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\training\models\Session;
use yii\jui\Tabs;
use app\models\User;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Favorite */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', ''),
    'url' => [
        '/'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Favorites'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="favorite-index">

<?=  TPageHeader::widget(); ?>


  </div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
					<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
					<?php
					
					$items = [
					    [
					        'label' => 'Projects',
					        'content' => $this->render('@app/modules/pms/views/project/_grid.php', [
					            'dataProvider' => Project::favoriteProject(),
					            'searchModel' => new \app\modules\pms\models\search\Project()
					        ])
					        
					    ],
					    [
					        'label' => 'Tasks',
					        'content' => $this->render('@app/modules/pms/views/task/_grid.php', [
					            'dataProvider' => Task::favoriteTask(),
					            'searchModel' => new \app\modules\pms\models\search\Task()
					        ])
					    ],
					    [
					        'label' => 'Trainings',
					        'content' => $this->render('@app/modules/training/views/session/_grid.php', [
					            'dataProvider' => Session::favoriteSession(),
					            'searchModel' => new \app\modules\training\models\search\Session()
					        ])
					    ]];
					    
				
					if (User::isAdmin()) {
					    $item =     [
					        'label' => 'Users',
					        'content' => $this->render('@app/modules/training/views/session/_grid.php', [
					            'dataProvider' => Session::favoriteSession(),
					            'searchModel' => new \app\modules\training\models\search\Session()
					        ])
					    ];
					    array_push($items, $item);
					    
					}
					

echo Tabs::widget([
    'items' => $items,
        'options' => [
            'tag' => 'div'
        ],
        'itemOptions' => [
            'tag' => 'div'
        ],
        'headerOptions' => [
            'class' => 'my-class'
        ],
        'clientOptions' => [
            'collapsible' => false
        ]
    ]);
    ?>
		<?php //echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
			</div>
		</div>
	</div>

</div>

