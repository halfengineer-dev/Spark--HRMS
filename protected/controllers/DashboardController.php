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
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\models\search\UserStatus as UserStatusSearch;
use app\modules\attendance\models\search\LeaveRequest as LeaveRequestSearch;
use app\modules\pms\models\ReleaseSheet;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\pms\models\search\ProjectStatus;
use app\modules\pms\models\search\ReleaseSheet as ReleaseSheetSearch;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

class DashboardController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class
                ],
                'rules' => [
                    [
                        'actions' => [
                            'admin'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>10000'
                        ]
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
        if (! \Yii::$app->user->identity->checkPasswordDuration()) {
            \Yii::$app->session->setFlash('error', 'You must change your password');
            return $this->redirect(\Yii::$app->user->identity->getUrl('changepassword'));
        }
        $this->updateMenuItems();
        if (User::isAdmin()) {
            return $this->actionAdmin();
        }
        return $this->actionDeveloper();
    }

    public function actionDefaultData()
    {
        TDefaultData::data();
        $msg = 'Done !! Add Data for platform , project role,project type and Skill type';
        \Yii::$app->session->setFlash('success', 'Done !!!' . $msg);
        return $this->redirect(\Yii::$app->request->referrer);
    }

    public function actionDeveloper()
    {
        $item = [];

        if (\Yii::$app->user->identity->department->title == "IT") {
            $item = [
                [
                    'label' => 'Assets',
                    'url' => Url::toRoute('/asset')
                ]
            ];
        } elseif (\Yii::$app->user->identity->department->title == "Business") {
            $item = [
                [
                    'label' => 'Todays Release Sheet',
                    'url' => ReleaseSheet::getToday()->getUrl()
                ]
            ];
        } elseif (\Yii::$app->user->identity->department->title == "HR") {
            $item = [
                [
                    'label' => 'Tasks',
                    'url' => Url::toRoute('/pms/task')
                ],
                [
                    'label' => 'Tickets',
                    'url' => Url::toRoute('/helpdesk/ticket')
                ],
                [
                    'label' => 'Leave Applications',
                    'url' => Url::toRoute('/attendance/leave-request')
                ],
                [
                    'label' => 'User Status',
                    'url' => Url::toRoute('/user-status/')
                ]
            ];
        } else {
            $item = [
                [
                    'label' => 'Tasks',
                    'url' => Url::toRoute('/pms/task')
                ],
                [
                    'label' => 'Projects',
                    'url' => Url::toRoute('/pms/project')
                ],
                [
                    'label' => 'Project Status',
                    'url' => Url::toRoute('/pms/project-status')
                ],
                [
                    'label' => 'User Status',
                    'url' => Url::toRoute('user-status')
                ],
                [
                    'label' => 'Todays Release Sheet',
                    'url' => Url::toRoute('/pms/release-sheet')
                ]
            ];
        }

        $items = [
            [
                'label' => 'Recent Activities',
                'url' => Url::toRoute('feed')
                /*
             * ( 'content' => $this->renderPartial('feeds.php', [
             * 'dataProvider' => Feed::getRecentFeeds()
             * ])
             */
            ]
        ];
        $type = ArrayHelper::merge($item, $items);

        return $this->render('index', [
            'type' => $type
        ]);
    }

    public function actionAdmin()
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams, true);
        $searchModelProjectStatus = new ProjectStatus();
        $dataProviderProjectStatus = $searchModelProjectStatus->search(\Yii::$app->request->queryParams, true);
        $searchModelUserStatus = new UserStatusSearch();
        $dataProviderUserStatus = $searchModelUserStatus->search(\Yii::$app->request->queryParams, true);
        $searchModelProject = new ReleaseSheetSearch();
        $dataProviderProject = $searchModelProject->search(\Yii::$app->request->queryParams, true);
        $searchModelLeave = new LeaveRequestSearch();
        return $this->render('admin-index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'searchModelProject' => $searchModelProject,
            'dataProviderProject' => $dataProviderProject,
            'searchModelLeave' => $searchModelLeave,
            'searchModelProjectStatus' => $searchModelProjectStatus,
            'dataProviderProjectStatus' => $dataProviderProjectStatus,
            'searchModelUserStatus' => $searchModelUserStatus,
            'dataProviderUserStatus' => $dataProviderUserStatus
        ]);
    }
}

