<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\controllers;

use app\base\TDefaultData;
use app\components\TController;
use app\models\User;
use app\components\filters\AccessControl;
use app\models\Department;
use app\models\Feed;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheet;
use app\modules\attendance\models\LeaveRequest;
use app\models\UserStatus;
use app\modules\pms\models\Task;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\attendance\models\search\LeaveRequest as LeaveRequestSearch;
use app\modules\pms\models\search\ReleaseSheet as ReleaseSheetSearch;
use app\modules\pms\models\search\Task as TaskSearch;
use app\models\search\UserStatus as UserStatusSearch;
use app\modules\asset\models\search\Device as DeviceSearch;

class DashboardController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => [
                            'admin'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                        return User::isAdmin();
                        }
                        ],
                        [
                            'actions' => [
                                'index',
                                'welcome',
                                'default-data',
                                'developer'
                            
                            ],
                            'allow' => true,
                            'roles' => [
                                '@'
                            ]
                        ]
                        
                ]
            ]
        ];
    }

    public function actionWelcome()
    {
        return $this->render('welcome', [
            'user' => \Yii::$app->user->identity
        ]);
    }

    public function actionIndex()
    {
        $this->updateMenuItems();
        if(User::isAdmin()){
            return $this->actionAdmin ();
        }
        return $this->actionDeveloper ();
    }
    
    public function actionDefaultData()
    {
        TDefaultData::data();
        $msg = 'Done !! Add Data for platform , project role,project type and Skill type';
        \Yii::$app->session->setFlash('success', 'Done !!!');
        return $this->redirect(\Yii::$app->request->referrer);
    }
    
    public function actionDeveloper() {

        $searchModel = new ProjectSearch();
        
        $searchModelProject = new ReleaseSheetSearch();
        
        $searchModelLeave = new LeaveRequestSearch();
        $searchModelUserSatus= new UserStatusSearch();
        $searchModelTask = new TaskSearch();
        
        
        $searchModelAsset = new DeviceSearch();
        $dataProviderAsset = $searchModelAsset->search(\Yii::$app->request->queryParams);
        
        $item=[];
        $items = [
            [
                'label' => 'Recent Activities',
                'content' => $this->renderPartial('feeds.php', [
                    'dataProvider' => Feed::getRecentFeeds()
                ])
                
            ]
        ];
        if (\Yii::$app->user->identity->department->title=="IT") {
            $item =     [
                [
                    'label' => 'Assets',
                    'content' => $this->renderPartial('@app/modules/asset/views/device/_grid.php', [
                        'dataProvider' => $dataProviderAsset,
                        'searchModel' => $searchModelAsset
                    ])
                ]
            ];         
        }elseif (\Yii::$app->user->identity->department->title=="Business") {
            $item =     [
                [
                    'label' => 'Todays Release Sheet',
                    'content' => $this->renderPartial('@app/modules/pms/views/release-sheet/_grid.php', [
                        'dataProvider' => ReleaseSheet::getToday(),
                        'searchModel' => $searchModelProject
                    ])
                ]
            ];
        }elseif(\Yii::$app->user->identity->department->title=="HR") {
            $item =     [
                [
                    'label' => 'Tasks',
                    'content' => $this->renderPartial('@app/modules/pms/views/task/_grid.php', [
                        'dataProvider' => Task::getMy(),
                        'searchModel' => $searchModelTask
                    ])
                ],
                [
                    'label' => 'Tickets',
                    'content' => $this->renderPartial('@app/modules/helpdesk/views/ticket/_grid.php', [
                        'dataProvider' => Ticket::getMy(),
                        'searchModel' => $searchModelTask
                    ])
                ],
                [
                    'label' => 'Leave Applications',
                    'content' => $this->renderPartial('@app/modules/attendance/views/leave-request/_grid.php', [
                        'dataProvider' => LeaveRequest::getMy(),
                        'searchModel' => $searchModelLeave
                    ])
                ],
                [
                    'label' => 'User Status',
                    'content' => $this->renderPartial('@app/views/user-status/_grid.php', [
                        'dataProvider' => UserStatus::getMy(),
                        'searchModel' => $searchModelUserSatus
                    ])
                ]
            ];
        }else{
            $item =     [
                [
                    'label' => 'Projects',
                    'content' => $this->renderPartial('@app/modules/pms/views/project/_grid.php', [
                        'dataProvider' => Project::getMy(),
                        'searchModel' => $searchModel
                    ])
                ],
                [
                    'label' => 'Tasks',
                    'content' => $this->renderPartial('@app/modules/pms/views/task/_grid.php', [
                        'dataProvider' => Task::getMy(),
                        'searchModel' => $searchModelTask
                    ])
                ]
            ];

            
        }  
        $type = $this->mergeArrays($items, $item);

        return $this->render ('index',[
            'type' => $type
        ]);
    }
    
    public function mergeArrays($arr1, $arr2) {
        // merges TWO (2) arrays without adding indexing.
        $myArr = $arr1;
        foreach ($arr2 as $arrayItem) {
            $myArr[] = $arrayItem;
        }
        return $myArr;
    }
    
    public function actionAdmin() {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, true);
        
        $searchModelProject = new ReleaseSheetSearch();
        $dataProviderProject = $searchModelProject->search(\Yii::$app->request->queryParams, true);
        $searchModelLeave = new LeaveRequestSearch();
        return $this->render('admin-index',[
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'searchModelProject' => $searchModelProject,
            'dataProviderProject' => $dataProviderProject,
            'searchModelLeave' => $searchModelLeave
            
        ]);
    }
}
