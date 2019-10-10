<?php
use app\base\TPageHeader;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\favorite\models\Item;
use app\modules\inventory\models\Item as InventoryItem;
use app\modules\pms\models\Agreement;
use app\modules\pms\models\Client;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\review\models\Goal;
use app\modules\training\models\Session;
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Favorite */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Favorites'),
    'url' => [
        '/favorite'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Item'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="favorite-index">

<?=  TPageHeader::widget(['title' => 'All Starred']); ?>


  </div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
					<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
					<?php
    $item = [];
    $items = [
        [
            'label' => 'Projects',
            'content' => $this->render('@app/modules/pms/views/project/_grid.php', [
                'dataProvider' => Project::favorite(),
                'searchModel' => $projectModel
            ])
        ],
        [
            'label' => 'Tasks',
            'content' => $this->render('@app/modules/pms/views/task/_grid.php', [
                'dataProvider' => Task::favorite(),
                'searchModel' => $taskModel
            ])
        ],
        [
            'label' => 'Trainings',
            'content' => $this->render('@app/modules/training/views/session/_grid.php', [
                'dataProvider' => Session::favorite(),
                'searchModel' => $sesssionModel
            ])
        ]
        // [
        // 'label' => 'Documents',
        // 'content' => $this->render('@app/modules/wiki/views/document/_grid.php', [
        // 'dataProvider' => Document::favoriteDocument(),
        // 'searchModel' => $documentModel
        // ])
        // ]
    ];

    if (User::hasRole('Manager')) {
        $item = [
            [
                'label' => 'Users',
                'content' => $this->render('//user/_grid.php', [
                    'dataProvider' => User::favorite(),
                    'searchModel' => $userModel
                ])
            ],
            [
                'label' => 'Clients',
                'content' => $this->render('@app/modules/pms/views/client/_grid.php', [
                    'dataProvider' => Client::favorite(),
                    'searchModel' => $clientModel
                ])
            ],
            [
                'label' => 'Invoices',
                'content' => $this->render('@app/modules/pms/views/invoice/_grid.php', [
                    'dataProvider' => Invoice::favorite(),
                    'searchModel' => $invoiceModel
                ])
            ],
            [
                'label' => 'Agreements',
                'content' => $this->render('@app/modules/pms/views/agreement/_grid.php', [
                    'dataProvider' => Agreement::favorite(),
                    'searchModel' => $agreementModel
                ])
            ],
            [
                'label' => 'Inventory Items',
                'content' => $this->render('@app/modules/inventory/views/item/_grid.php', [
                    'dataProvider' => InventoryItem::favorite(),
                    'searchModel' => $itemModel
                ])
            ],
            [
                'label' => 'Goals',
                'content' => $this->render('@app/modules/review/views/goal/_grid.php', [
                    'dataProvider' => Goal::favorite(),
                    'searchModel' => $goalModel
                ])
            ],
            [
                'label' => 'Companies',
                'content' => $this->render('@app/modules/company/views/company/_grid.php', [
                    'dataProvider' => Company::favorite(),
                    'searchModel' => $companyModel
                ])
            ]
        ];
    }

    echo Tabs::widget([
        'items' => Item::glueArrays($items, $item),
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

