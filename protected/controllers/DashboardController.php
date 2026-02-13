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
use app\modules\finance\models\Forex;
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
                            'default-data'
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

        $items = [];

        $items['pc'] = [
            'label' => 'PC Report',
            'url' => Url::toRoute([
                '/pms/report/pc',
                'duration' => 1
            ]),
            'visible' => User::isAdmin()
        ];
        $items['todo'] = [
            'label' => 'TODO',
            'url' => Url::toRoute('/pms/team/my-todo')
        ];
        $items['releases'] = [
            'label' => 'My Releases',
            'url' => Url::toRoute('/pms/release-sheet-item/my')
        ];
        $items['releases-today'] = [
            'label' => 'My Releases',
            'url' => Url::toRoute('/pms/release-sheet-item/today'),
            'visible' => User::hasRankGreaterThan(9000)
        ];

        if (! User::isAdmin()) {
            $items['leave-request'] = [
                'label' => 'Leave Request',
                'url' => Url::toRoute('attendance/leave-request/pending')
            ];
            $items['Pending On ticket'] = [
                'label' => 'Pending On Tickets',
                'url' => Url::toRoute('helpdesk/ticket/pending-on')
            ];
            $items['ticket'] = [
                'label' => 'Tickets',
                'url' => Url::toRoute('helpdesk/ticket/pending')
            ];
            $items['project-status'] = [
                'label' => 'User Status',
                'url' => Url::toRoute('pms/project-status/pending')
            ];
            $items['user-status'] = [
                'label' => 'User Status',
                'url' => Url::toRoute('/user-status/pending')
            ];
        }
        if (User::hasDepartment("Finance")) {
            $items['forex'] = [
                'label' => 'Pending Forexes',
                'url' => Url::toRoute([
                    '/finance/forex/index',
                    'Forex[state_id]' => Forex::STATE_INACTIVE
                ])
            ];
        }
        
        $items['pending-travel-request'] = [
            'label' => 'Pending Travel Requests',
            'url' => Url::toRoute('travel/request/pending')
        ];
        $items['ongoing-tours'] = [
            'label' => 'Ongoing Tours',
            'url' => Url::toRoute('travel/request/ongoing')
        ];
        $items['feed'] = [
            'label' => 'Recent Activities',
            'url' => Url::toRoute('/feed/more')
        ];

        return $this->render('index', [
            'items' => $items
        ]);
    }

    public function actionDefaultData()
    {
        TDefaultData::data();
        $msg = 'Done !! Add Data for platform , project role,project type and Skill type';

        \Yii::$app->session->setFlash('success', 'Done !!!' . $msg);
        return $this->redirect(\Yii::$app->request->referrer);
    }

    public function actionAdmin()
    {
        $this->updateMenuItems();

        $items = [];

        if (User::isAdmin()) {
            $items['balance-sheet'] = [
                'label' => 'balance-sheet',
                'url' => Url::toRoute('/report/summary/balance-sheet')
            ];
        }

        return $this->render('admin', [
            'items' => $items
        ]);
    }
}

