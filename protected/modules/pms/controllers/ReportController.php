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
use app\modules\pms\models\search\Invoice as InvoiceSearch;
use app\modules\pms\models\search\Milestone as MilestoneSearch;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\pms\models\search\Task as TaskSearch;
use app\modules\pms\models\search\Timer as TimerSearch;
use Yii;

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
                            'milestone',
                            'missing',
                            'hold',
                            'incomplete-milestone'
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
                        'ranks' => [
                            '>=10000'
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
                Project::STATE_FAILED,
                Project::STATE_HOLD,
                Project::STATE_MAINTANCE
            ]
        ]);
        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination->pageSize = 100;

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

    public function actionHold($company_id = null, $id = null)
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [

                Project::STATE_DEV,
                Project::STATE_NSY,
                Project::STATE_PLAN,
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

        $dataProvider->pagination->pageSize = 100;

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
     * Lists all Project Summary.
     */
    public function actionMissing($company_id = null, $id = null)
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $queryInvoice = Invoice::find()->alias('i')->cache();

        $date = date('Y-m-d', strtotime('-1 month'));

        $queryInvoice->where([
            '>',
            'i.paid_on',
            $date
        ]);

        $queryInvoice->joinWith('project as p');
        $queryInvoice->select('p.id');
        if ($company_id != null) {
            $queryInvoice->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        $dataProvider->query->andWhere([
            'not in',
            't.id',
            $queryInvoice
        ]);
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

        $dataProvider->pagination->pageSize = 100;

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
        return $this->render('missing', [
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
    public function actionInvoice($duration = "7", $company_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $dates = [];
        for ($i = 0; $i <= $duration; $i ++) {
            $dates[] = date('Y-m-d', strtotime(" -$i day", strtotime($date)));
        }

        $asc_dates = array_reverse($dates);

        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andFilterWhere([
            'in',
            'DATE(i.invoiced_on)',
            $dates
        ]);
        $dataProvider->query->orderBy('paid_on DESC');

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

    public function actionMilestone($duration = "7", $company_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $dates = [];
        for ($i = 0; $i <= $duration; $i ++) {
            $dates[] = date('Y-m-d', strtotime(" -$i day", strtotime($date)));
        }

        $asc_dates = array_reverse($dates);

        $searchModel = new MilestoneSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andFilterWhere([
            'in',
            'DATE(m.created_on)',
            $dates
        ]);

        $data = [];
        foreach ($asc_dates as $d) {
            $data['new'][$d] = (int) Milestone::getNewMilestones($d, $company_id, false);
            $data['extended'][$d] = (int) Milestone::getNewMilestones($d, $company_id, true);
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

    public function actionIncompleteMilestone($duration = "7", $company_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $dates = [];
        for ($i = 0; $i <= $duration; $i ++) {
            $dates[] = date('Y-m-d', strtotime(" -$i day", strtotime($date)));
        }

        $asc_dates = array_reverse($dates);

        $searchModel = new MilestoneSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andFilterWhere([
            'in',
            'DATE(m.created_on)',
            $dates
        ]);

        $data = [];
        foreach ($asc_dates as $d) {
            $data['new'][$d] = (int) Milestone::getNewMilestones($d, $company_id, false);
            $data['extended'][$d] = (int) Milestone::getNewMilestones($d, $company_id, true);
            $data['failed'][$d] = (int) Milestone::getFailedMilestoneAmount($d, $company_id);
        }
        $model = new Milestone();

        return $this->render('incomplete-milestone', [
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
        return $this->render('client', [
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
