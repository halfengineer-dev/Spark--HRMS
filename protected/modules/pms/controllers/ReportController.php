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
namespace app\modules\pms\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\attendance\models\Record;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\pms\models\Timer;
use app\modules\pms\models\search\Client as ClientSearch;
use app\modules\pms\models\search\Invoice as InvoiceSearch;
use app\modules\pms\models\search\Milestone as MilestoneSearch;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\pms\models\search\Task as TaskSearch;
use app\modules\pms\models\search\Timer as TimerSearch;
use Yii;
use app\modules\pms\models\Client;

class ReportController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className()
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'project',
                            'task',
                            'invoice',
                            'milestone'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Marketing',
                            'PC'
                        ]
                    ],
                    [
                        'actions' => [
                            'timer'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],
                    [
                        'actions' => [
                            'client',
                            'reminder',
                            'stop-all'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Project Summary.
     */
    public function actionIndex($company_id = null, $id = null)
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);
        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];
        
        $dataProvider->pagination->pageSize=100;
        
        if ($company_id != null) {
            $dataProvider->query->andWhere([
                't.company_id' => $company_id
            ]);
        }
        if ($id != null) {
            $dataProvider->query->andWhere([
                'in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        } else {
            $dataProvider->query->andWhere([
                'not in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'client_id' => $id
        ]);
    }

    /**
     * Displays a Projects Report.
     */
    public function actionProject($company_id = null)
    {
        $searchModel = new ProjectSearch();

        $projects = Project::monthlyReport(null, 'created_on', $company_id);
        $completedProjects = Project::monthlyReport(Project::STATE_CLOSED, 'actual_end_date', $company_id);
        $failedProjects = Project::monthlyReport(Project::STATE_FAILED, 'actual_end_date', $company_id);
        $inprogressProjects = Project::monthlyInprogress($company_id);

        return $this->render('report', [
            'projects' => $projects,
            'inprogressProjects' => $inprogressProjects,
            'failedProjects' => $failedProjects,
            'completedProjects' => $completedProjects,
            'searchModel' => $searchModel,
            'company_id' => $company_id
        ]);
    }

    /**
     * Displays a Tasks Report.
     */
    public function actionTask($company_id = null)
    {
        $searchModel = new TaskSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $get = Yii::$app->request->get();
        if (! empty($get)) {
            $company_id = isset($get['company_id']) ? $get['company_id'] : null;
        }
        $tasks = Task::monthlyReport(null, 'created_on', $company_id);
        $completedTasks = Task::monthlyReport(Task::STATE_UNDERREVIEW, 'end_date');
        $inProgressTasks = Task::monthlyReport(Task::STATE_INPROGRESS, 'start_date');
        $assignedTasks = Task::monthlyReport(Task::STATE_ASSIGNED);

        return $this->render('task', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'tasks' => $tasks,
            'inReviewTasks' => $completedTasks,
            'inProgressTasks' => $inProgressTasks,
            'assignedTasks' => $assignedTasks,
            'company_id' => $company_id
        ]);
    }

    /**
     * Displays a Invoices Report.
     */
    public function actionInvoice($duration = "weekly", $company_id = null)
    {
        $dates = [];
        $get = Yii::$app->request->get();
        if (! empty($get)) {
            $date = isset($get['date']) ? $get['date'] : date('Y-m-d');
            $company_id = isset($get['company_id']) ? $get['company_id'] : null;
        }

        if (isset($date)) {
            $cur_date = $date;
        } else {
            $date = date('Y-m-d');
            $cur_date = date('Y-m-d');
        }
        $dates[] = $cur_date;

        if ($duration == "monthly") {
            for ($i = 1; $i <= 30; $i ++) {
                $prev_date = date('Y-m-d', strtotime($cur_date . ' -1 day'));
                $dates[] = $prev_date;
                $cur_date = $prev_date;
            }
        } else {
            for ($i = 1; $i <= 6; $i ++) {
                $prev_date = date('Y-m-d', strtotime($cur_date . ' -1 day'));
                $dates[] = $prev_date;
                $cur_date = $prev_date;
            }
        }

        $asc_dates = array_reverse($dates);
        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search($dates);

        $data = [];
        foreach ($asc_dates as $d) {
            $data['paid'][$d] = (int) Invoice::getDailyAmount($d, $company_id);
            $data['expected'][$d] = (int) Invoice::getDailyExpected($d, $company_id);
        }
        $model = new Invoice();

        return $this->render('invoice', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'data' => $data,
            'dates' => $asc_dates,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    public function actionMilestone($duration = "weekly", $company_id = null)
    {
        $dates = [];
        $get = Yii::$app->request->get();
        if (! empty($get)) {
            $date = isset($get['date']) ? $get['date'] : date('Y-m-d');
            $company_id = isset($get['company_id']) ? $get['company_id'] : null;
        }

        if (isset($date)) {
            $cur_date = $date;
        } else {
            $date = date('Y-m-d');
            $cur_date = date('Y-m-d');
        }
        $dates[] = $cur_date;

        if ($duration == "monthly") {

            for ($i = 1; $i <= 30; $i ++) {
                $prev_date = date('Y-m-d', strtotime($cur_date . ' -1 day'));
                $dates[] = $prev_date;
                $cur_date = $prev_date;
            }
        } else {
            for ($i = 1; $i <= 6; $i ++) {
                $prev_date = date('Y-m-d', strtotime($cur_date . ' -1 day'));
                $dates[] = $prev_date;
                $cur_date = $prev_date;
            }
        }

        $asc_dates = array_reverse($dates);
        $searchModel = new MilestoneSearch();
        $dataProvider = $searchModel->search($dates);

        $data = [];
        foreach ($asc_dates as $d) {
            $data['new'][$d] = (int) Milestone::getNewMilestones($d, $company_id);
            $data['completed'][$d] = (int) Milestone::getCompletedMilestoneAmount($d, $company_id);
        }
        $model = new Milestone();

        return $this->render('milestone', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'data' => $data,
            'dates' => $asc_dates,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    public function actionTimer()
    {
        $model = new Timer();
        $searchModel = new TimerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $this->updateMenuItems();
        return $this->render('timer', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionReminder($id = null)
    {
        if ($id != null) {
            $model = User::findOne($id);

            if ($model != null) {
                $model->sendTimerReminder();
                Yii::$app->session->setFlash('success', 'Reminder sent successfully.');
            }
        } else {
            $presents = Record::getPresentEmployees();
            if ($presents != null) {
                foreach ($presents as $present) {
                    if ($present->user != null && $present->user->state_id == User::STATE_ACTIVE) {
                        if ($present->user->profile != null && $present->user->todayTimer == null) {

                            $present->user->sendTimerReminder();
                        }
                    }
                }
                Yii::$app->session->setFlash('success', 'Reminders sent successfully.');
            }
        }
        return $this->redirect([
            'timer'
        ]);
    }

    public function actionStopAll()
    {
        $timers = Timer::find()->where([
            'state_id' => Timer::STATE_START
        ]);

        if ($timers != null) {
            foreach ($timers->each() as $timer) {
                $timer->stopTimer();
            }
        }
        return $this->redirect([
            'timer'
        ]);
    }

    public function actionClient($company_id = null)
    {
        $searchModel = new ClientSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->joinWith('invoices as in');

        // $dataProvider->query->select(['SUM(`amount`) as count']);
        // $dataProvider->query->orderBy('count DESC');

        if ($company_id != null) {
            $dataProvider->query->andWhere([
                'company_id' => $company_id
            ]);
        }
        return $this->render('client', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id
        ]);
    }

    /**
     * Lists all Project Summary.
     */
    protected function updateMenuItems($model = null)
    {
        switch (\Yii::$app->controller->action->id) {

            case 'timer':
                {
                    $this->menu['calendar'] = [
                        'label' => '<span class="glyphicon glyphicon-send"></span>',
                        'title' => Yii::t('app', 'Send Reminder'),
                        'url' => [
                            'reminder'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-stop"></span>',
                        'title' => Yii::t('app', 'Stop All'),
                        'url' => [
                            'stop-all'
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;

            default:
            case 'view':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                    ];
                }
        }
    }
}
