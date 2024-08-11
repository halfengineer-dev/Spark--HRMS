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
use app\models\Department;
use app\models\User;
use app\modules\attendance\models\Record;
use app\modules\finance\models\Currency;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectPlatform;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\Task;
use app\modules\pms\models\Timer;
use app\modules\pms\models\search\Invoice as InvoiceSearch;
use app\modules\pms\models\search\Milestone as MilestoneSearch;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\pms\models\search\Task as TaskSearch;
use app\modules\pms\models\search\Timer as TimerSearch;
use app\modules\qa\models\Request;
use Yii;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;
use yii\helpers\VarDumper;
use yii\web\NotFoundHttpException;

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
                            'missing-invoices',
                            'pc',
                            'effort',
                            'milestone',
                            'missing',
                            'hold',
                            'performance',
                            'work',
                            'assignment',
                            'assignment-status',
                            'team'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=9000'
                        ]
                    ],
                    [
                        'actions' => [
                            'missing-release',
                            'missing-work',
                            'timer',
                            'qa',
                            'status',
                            'bugs'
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
                            '>10000'
                        ]
                    ],

                    [
                        'actions' => [
                            'assignment'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=5000'
                        ]
                    ]
                ]
            ]
        ];
    }

    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            Yii::$app->getView()->registerMetaTag([
                'content' => "60",
                'name' => 'refresh'
            ]);
            return true;
        }
        return false;
    }

    /**
     * Lists all Project Summary.
     */
    public function actionIndex($id = null, $platform_id = null, $priority_id = null, $manager_id = null, $milestone_type = null, $is_lock = null)
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED,
                Project::STATE_HOLD
                // Project::STATE_MAINTANCE
            ]
        ]);
        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination = false;

        if ($platform_id) {
            $dataProvider->query->joinWith('projectPlatforms as pl');
            $dataProvider->query->andFilterWhere([
                'pl.type_id' => $platform_id
            ]);
            $dataProvider->query->andFilterWhere([
                'pl.state_id' => ProjectPlatform::STATE_ACTIVE
            ]);
        }

        $dataProvider->query->andFilterWhere([
            't.priority_id' => $priority_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.is_lock' => $is_lock
        ]);

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);

        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);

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
            'client_id' => $id,
            'platform_id' => $platform_id,
            'priority_id' => $priority_id,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type,
            'is_lock' => $is_lock,
            'hideCost' => \Yii::$app->session->get('hide-cost', 0)
        ]);
    }

    public function actionHold($id = null, $platform_id = null, $priority_id = null, $manager_id = null, $milestone_type = null, $is_lock = null)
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
                Project::STATE_MAINTANCE,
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

        $dataProvider->pagination = false;
        if ($platform_id) {
            $dataProvider->query->joinWith('projectPlatforms as pl');
            $dataProvider->query->andFilterWhere([
                'pl.type_id' => $platform_id
            ]);
            $dataProvider->query->andFilterWhere([
                'pl.state_id' => ProjectPlatform::STATE_ACTIVE
            ]);
        }

        $dataProvider->query->andFilterWhere([
            't.priority_id' => $priority_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);

        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);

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
        return $this->render('hold', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'client_id' => $id,
            'platform_id' => $platform_id,
            'priority_id' => $priority_id,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type,
            'is_lock' => $is_lock,
            'hideCost' => \Yii::$app->session->get('hide-cost', 0)
        ]);
    }

    /**
     * Lists all Project Summary.
     */
    public function actionMissing($duration = "30", $id = null, $platform_id = null, $manager_id = null, $milestone_type = null, $is_lock = null)
    {
        $company_id = Yii::$app->user->company;

        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $queryInvoice = Invoice::find()->alias('i');

        $startDate = date('Y-m-d', strtotime('-' . $duration . ' days'));

        $queryInvoice->where([
            '>',
            'i.paid_on',
            $startDate
        ]);

        $queryInvoice->joinWith('project as p');
        $queryInvoice->select('p.id');

        $queryInvoice->andFilterWhere([
            'i.company_id' => $company_id
        ]);
        if ($platform_id != null) {
            $dataProvider->query->joinWith('projectPlatforms as pl');
            $dataProvider->query->andFilterWhere([
                'pl.type_id' => $platform_id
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

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);
        $dataProvider->query->andFilterWhere([
            't.is_lock' => $is_lock
        ]);
        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);

        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination = false;

        $dataProvider->query->andFilterWhere([
            't.company_id' => $company_id
        ]);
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
            'client_id' => $id,
            'duration' => $duration,
            'platform_id' => $platform_id,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type,
            'company_id' => $company_id,
            'is_lock' => $is_lock
        ]);
    }

    /**
     * Displays a Projects Report.
     */
    public function actionProject($years = 0)
    {
        $company_id = \Yii::$app->user->company;

        $searchModel = new ProjectSearch();

        $projects = Project::monthlyReport(null, 'created_on', $company_id, $years);
        $completedProjects = Project::monthlyReport(Project::STATE_CLOSED, 'actual_end_date', $company_id, $years);
        $failedProjects = Project::monthlyReport(Project::STATE_FAILED, 'actual_end_date', $company_id, $years);
        $inprogressProjects = Project::monthlyInprogress($company_id, $years);

        return $this->render('project', [
            'projects' => $projects,
            'inprogressProjects' => $inprogressProjects,
            'failedProjects' => $failedProjects,
            'completedProjects' => $completedProjects,
            'searchModel' => $searchModel,
            'company_id' => $company_id,
            'years' => $years
        ]);
    }

    public function actionWork($date = null, $id = null)
    {
        if (! isset($date)) {
            $date = date('Y-m-d');
        }

        $models = [
            'New' => 'New',
            'Pending' => 'Pending',
            'Completed' => 'Completed',
            'Project Status' => 'Project Status',
            'Cost' => 'Cost'
        ];
        $currency_model = Currency::getByType('INR');
        $dataArray = [];
        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {
                case 'New':
                    $q = Task::getTaskSummaryQuery($date, null, 0);
                    $ct = $q->count();
                    $t = floor($q->sum('estimated_time') / 3600);
                    $columns['Technical'] = $t . ' Hours [ ' . $ct . ' ]';
                    $q = Task::getTaskSummaryQuery($date, null, 1);
                    $cn = $q->count();
                    $n = floor($q->sum('estimated_time') / 3600);
                    $columns['Non-Technical'] = $n . ' Hours [ ' . $cn . ' ]';
                    $columns['Total'] = ($n + $t) . ' Hours [ ' . ($cn + $ct) . ' ]';
                    break;
                case 'Pending':

                    $q = Task::getTaskSummaryQuery($date, Task::STATE_INPROGRESS, 0);
                    $ct = $q->count();
                    $t = floor($q->sum('estimated_time') / 3600);
                    $columns['Technical'] = $t . ' Hours [ ' . $ct . ' ]';
                    $q = Task::getTaskSummaryQuery($date, Task::STATE_INPROGRESS, 1);
                    $cn = $q->count();
                    $n = floor($q->sum('estimated_time') / 3600);
                    $columns['Non-Technical'] = $n . ' Hours [ ' . $cn . ' ]';
                    $columns['Total'] = ($n + $t) . ' Hours [ ' . ($cn + $ct) . ' ]';
                    break;
                case 'Completed':

                    $q = Task::getTaskSummaryQuery($date, Task::STATE_UNDERREVIEW, 0);
                    $ct = $q->count();
                    $t = floor($q->sum('actual_time') / 3600);
                    $columns['Technical'] = $t . ' Hours [ ' . $ct . ' ]';
                    $q = Task::getTaskSummaryQuery($date, Task::STATE_UNDERREVIEW, 1);
                    $cn = $q->count();
                    $n = floor($q->sum('actual_time') / 3600);
                    $columns['Non-Technical'] = $n . ' Hours [ ' . $cn . ' ]';
                    $columns['Total'] = ($n + $t) . ' Hours [ ' . ($cn + $ct) . ' ]';
                    break;
                case 'Project Status':
                    $q = ProjectStatus::getDailyTimeQuery($date, 0);
                    $ct = $q->count();
                    $ht = floor($q->sum('work_time') / 3600);
                    $columns['Technical'] = $ht . ' Hours [ ' . $ct . ' ]';
                    $q = ProjectStatus::getDailyTimeQuery($date, 1);
                    $cn = $q->count();
                    $hn = floor($q->sum('work_time') / 3600);
                    $columns['Non-Technical'] = $hn . ' Hours [ ' . $cn . ' ]';
                    $columns['Total'] = ($hn + $ht) . ' Hours [ ' . ($cn + $ct) . ' ]';
                    break;
                case 'Cost':
                    $q = ProjectStatus::getDailyTimeQuery($date, 0);
                    $ct = $q->count();
                    $amount = floor(! empty($q->sum('rate')));
                    if ($currency_model) {
                        $amount = $currency_model->getExchanged($amount);
                    }
                    $columns['Technical'] = $amount . ' USD[ ' . $ct . ' ]';
                    $q = ProjectStatus::getDailyTimeQuery($date, 1);
                    $cn = $q->count();
                    $amountn = floor(! empty($q->sum('rate')));
                    if ($currency_model) {
                        $amountn = $currency_model->getExchanged($amountn);
                    }
                    $columns['Non-Technical'] = $amountn . ' USD [ ' . $cn . ' ]';
                    $columns['Total'] = ($amount + $amountn) . ' USD [ ' . ($cn + $ct) . ' ]';
                    break;
            }
            $dataArray[] = $columns;
        }
        Project::log('report work:' . VarDumper::dumpAsString($dataArray));
        return $this->render('work', [
            'items' => $dataArray,
            'date' => $date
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
        $completedTasks = Task::monthlyReport([
            Task::STATE_UNDERREVIEW,
            Task::STATE_FIXED,
            Task::STATE_CLOSED
        ], 'end_date');

        return $this->render('task', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'tasks' => $tasks,
            'inReviewTasks' => $completedTasks,
            'company_id' => $company_id
        ]);
    }

    /**
     * Displays a Invoices Report.
     */
    public function actionInvoice($duration = "7", $date = null, $company_id = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-' . $duration . ' days'));
        }
        $d_start = new \DateTime(date('Y-m-d'));
        $d_end = new \DateTime($date);
        $duration = date_diff($d_end, $d_start)->format('%a');

        $dates = [];
        for ($i = 0; $i <= $duration; $i ++) {
            $dates[] = date('Y-m-d', strtotime(" +$i day", strtotime($date)));
        }
        $asc_dates = $dates;

        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andFilterWhere([
            'in',
            'DATE(i.paid_on)',
            $dates
        ]);
        $dataProvider->query->andFilterWhere([
            'like',
            'i.company_id',
            $company_id
        ]);
        $dataProvider->query->orderBy('paid_on DESC');

        $data = [];
        foreach ($asc_dates as $d) {
            $data['paid'][$d] = (int) Invoice::getDailyAmount($d);
            $data['expected'][$d] = (int) Invoice::getDailyExpected($d);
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

    /**
     * Displays a Invoices Report.
     */
    public function actionMissingInvoices($duration = "30", $date = null)
    {
        $company_id = Yii::$app->user->company;
        if ($date == null) {
            $date = date('Y-m-d');
        }

        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'in',
            'i.state_id',
            [
                Invoice::STATE_DRAFT,
                Invoice::STATE_SUBMITTED
            ]
        ]);

        $dateStart = '2010-01-01';

        if ($duration != 'all') {

            $dateStart = date('Y-m-d', strtotime(" -$duration day", strtotime($date)));

            $dataProvider->query->andFilterWhere([
                'between',
                'DATE(i.created_on)',
                $dateStart,
                $date
            ]);
        }
        $dataProvider->query->andFilterWhere([
            'p.company_id' => $company_id
        ]);
        $dataProvider->query->orderBy('created_on ASC');

        return $this->render('missing-invoices', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'duration' => $duration,
            'date' => $date,
            'dateStart' => $dateStart
        ]);
    }

    public function actionStatus($id = null, $company_id = null, $client = null)
    {
        $query = ProjectStatus::find()->alias('s')
            ->joinWith('project as p')
            ->joinWith('createdBy as c');

        $query->andFilterWhere([
            's.project_id' => $id
        ]);
        $query->select([
            's.created_by_id',
            's.project_id',
            'SUM(s.work_time) as user_work_time',
            'SUM(s.rate) as avg_rate'
        ]);
        $query->groupBy('created_by_id');
        $query->orderBy('avg_rate DESC');
        $data = [];
        $dataTable = [];
        $total = 0;
        foreach ($query->each() as $status) {
            $hours = (int) floor($status->user_work_time / 3600);
            $total = $total + $hours;
            $data[] = [
                'name' => (string) $status->createdBy,
                'y' => $hours
            ];

            $dataTable[] = [
                'name' => (string) $status->createdBy,
                'time' => $hours,
                'cost' => (int) $status->avg_rate
            ];
        }
        Project::log('report status:' . VarDumper::dumpAsString($dataTable));
        $dataProvider = new ArrayDataProvider([
            'allModels' => $dataTable,
            'sort' => [
                'attributes' => [
                    'modified_time' => SORT_ASC
                ]
            ]
        ]);
        $dataProvider->pagination = false;
        return $this->render('status', [
            'id' => $id,
            'data' => $data,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'client' => $client,
            'total' => $total
        ]);
    }

    public function actionBugs($id = null, $company_id = null, $client = null)
    {
        $query = Task::find()->alias('t')->joinWith('responsibleUser as r');
        $query->andFilterWhere([
            't.project_id' => $id
        ]);
        $query->select([
            'r.full_name as user',
            't.project_id',
            'COUNT(t.id) as total_bugs'
        ]);
        $query->groupBy('t.responsible_user_id');
        $data = [];
        $total = 0;

        foreach ($query->each() as $items) {
            $total = (int) $total + $items->total_bugs;
            $data[] = [
                'name' => (string) $items->user,
                'y' => $items->total_bugs
            ];
        }

        return $this->render('bugs', [
            'id' => $id,
            'data' => $data,
            'total' => $total
        ]);
    }

    public function actionEffort($id = null, $duration = 1, $date = null, $client = null)
    {
        $company_id = Yii::$app->user->company;

        if ($date == null) {
            $date = date('Y-m-d');
        }
        $dates = [];
        $startTime = strtotime($date);
        if ($duration == 1) {
            for ($i = 6; $i >= 0; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i day", $startTime));
                $betDates[] = date('Y-m-d', strtotime(" -$i day", $startTime));
                $dates[] = $betDates;
            }
        } elseif ($duration == 7) {
            for ($i = 7; $i >= - 1; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i week", $startTime));
                $j = $i - 1;
                $betDates[] = date('Y-m-d', strtotime(" -$j week", $startTime));
                $dates[] = $betDates;
            }
        } elseif ($duration == 30) {
            for ($i = 11; $i >= - 1; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-01', strtotime(" -$i month ", $startTime));
                $betDates[] = date('Y-m-t', strtotime(" -$i month ", $startTime));
                $dates[] = $betDates;
            }
        } else {
            for ($i = 3; $i >= - 1; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i year", $startTime));
                $j = $i - 1;
                $betDates[] = date('Y-m-d', strtotime(" -$j year", $startTime));
                $dates[] = $betDates;
            }
        }
        $currency_model = Currency::getByType('INR');
        $data = [];
        foreach ($dates as $d) {

            $d0 = $d[0];

            $qTask = Task::getTasksPerUsersQuery($d, Task::STATE_UNDERREVIEW, $company_id, $client);

            if (! empty($id)) {
                $qTask->andWhere([
                    't.project_id' => $id
                ]);
            }
            $data['tc'][$d0] = $qTask->count();
            $data['tasks'][$d0] = floor($qTask->sum('actual_time') / 3600);

            $q = ProjectStatus::getDailyTimeQuery($d, $company_id, $client);
            if (! empty($id)) {
                $q->andWhere([
                    's.project_id' => $id
                ]);
            }

            $data['a'][$d0] = floor($q->sum('work_time') / 3600);

            $amountn = $q->sum('rate');
            if ($currency_model) {
                $amountn = $currency_model->getExchanged($amountn);
            }
            $data['cost'][$d0] = $amountn;

            $q->andWhere([
                's.type_id' => ProjectStatus::TYPE_MAINTENANCE
            ]);
            $data['m'][$d0] = floor($q->sum('work_time') / 3600);
            $data['d'][$d0] = $data['a'][$d0] - $data['m'][$d0];
        }
        Project::log('report effort:' . VarDumper::dumpAsString($data));

        return $this->render('effort', [
            'id' => $id,
            'data' => $data,
            'duration' => $duration,
            'date' => $date,
            'client' => $client,
            'company_id' => $company_id
        ]);
    }

    public function actionTeam($id = null, $duration = 1, $date = null, $client = null)
    {
        $company_id = Yii::$app->user->company;
        $teamUsers = null;

        if ($date == null) {
            $date = date('Y-m-d');
        }
        $team = Department::findOne($id);
        if ($team) {
            $teamUsers = $team->getUserIds();
        }
        $dates = [];
        $startTime = strtotime($date);
        if ($duration == 1) {
            for ($i = 6; $i >= 0; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i day", $startTime));
                $betDates[] = date('Y-m-d', strtotime(" -$i day", $startTime));
                $dates[] = $betDates;
            }
        } elseif ($duration == 7) {
            for ($i = 7; $i >= - 1; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i week", $startTime));
                $j = $i - 1;
                $betDates[] = date('Y-m-d', strtotime(" -$j week", $startTime));
                $dates[] = $betDates;
            }
        } elseif ($duration == 30) {
            for ($i = 11; $i >= - 1; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-01', strtotime(" -$i month ", $startTime));
                $betDates[] = date('Y-m-t', strtotime(" -$i month ", $startTime));
                $dates[] = $betDates;
            }
        } else {
            for ($i = 3; $i >= - 1; $i --) {
                $betDates = [];
                $betDates[] = date('Y-m-d', strtotime(" -$i year", $startTime));
                $j = $i - 1;
                $betDates[] = date('Y-m-d', strtotime(" -$j year", $startTime));
                $dates[] = $betDates;
            }
        }
        $currency_model = Currency::getByType('INR');
        $data = [];
        foreach ($dates as $d) {

            $d0 = $d[0];

            $qTask = Task::getTasksPerUsersQuery($d, Task::STATE_UNDERREVIEW, $company_id, $client, $teamUsers, false);

            $data['tc'][$d0] = $qTask->count();
            $data['tasks'][$d0] = floor($qTask->sum('actual_time') / 3600);

            $q = ProjectStatus::getDailyTimeQuery($d, $company_id, $client, null, $teamUsers);

            $data['a'][$d0] = floor($q->sum('work_time') / 3600);

            $amountn = $q->sum('rate');
            if ($currency_model) {
                $amountn = $currency_model->getExchanged($amountn);
            }
            $data['cost'][$d0] = $amountn;

            $q->andWhere([
                's.type_id' => ProjectStatus::TYPE_MAINTENANCE
            ]);
            $data['m'][$d0] = floor($q->sum('work_time') / 3600);
            $data['d'][$d0] = $data['a'][$d0] - $data['m'][$d0];
        }
        Project::log('report effort:' . VarDumper::dumpAsString($data));

        return $this->render('team', [
            'id' => $id,
            'data' => $data,
            'duration' => $duration,
            'date' => $date,
            'client' => $client,
            'company_id' => $company_id
        ]);
    }

    public function actionPc($duration = 1, $date = null)
    {
        $company_id = Yii::$app->user->company;

        if ($date == null) {
            $date = date('Y-m-d', strtotime('-' . ($duration - 1) . ' days'));
        }

        $d_end = new \DateTime($date);

        // Cannot add +1 day in end_date for daily record
        if ($duration > 1) {
            $d_end->modify('+' . $duration . ' day');
        }
        $asc_dates = [];

        $asc_dates[] = $date;
        $asc_dates[] = $d_end->format('Y-m-d');
        $dep = Department::findByTitle('PC');
        if ($dep == null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        $pcs = $dep->getUsers();

        $series = [];

        $states = [
            Invoice::STATE_SUBMITTED,
            Invoice::STATE_PAID
        ];

        foreach ($pcs->each() as $pc) {
            $series[$pc->id]['id'] = $pc->id;
            $series[$pc->id]['name'] = $pc->linkify() . $pc->getCurrentlyStatus();
            $series[$pc->id]['projects'] = $pc->getProjectsManagedActive()->count();
            $series[$pc->id]['releases'] = $pc->myReleases($asc_dates)->count();
            $series[$pc->id]['TR'] = Request::getManaged($pc->id, $asc_dates)->count();
            $series[$pc->id]['new'] = Invoice::getExpectedTotal($asc_dates, $company_id, $pc->id, $states);
            $series[$pc->id]['paid'] = Invoice::totalPaidonDays($asc_dates, $company_id, $pc->id);

            $q = Task::getTasksPerUsersQuery($asc_dates, null, $company_id, $pc->id);
            // $cn = $q->count();
            $hn = floor($q->sum('estimated_time') / 3600);

            // $series[$pc->id]['New (Count)'] = $cn;
            $series[$pc->id]['New (Hours)'] = $hn;

            // Completed
            $q = Task::getTasksPerUsersQuery($asc_dates, Task::STATE_UNDERREVIEW, $company_id, $pc->id);
            // $cn = $q->count();
            $hn = floor($q->sum('actual_time') / 3600);

            // $series[$pc->id]['Completed (Count)'] = $cn;
            $series[$pc->id]['Completed (Hours)'] = $hn;

            $series[$pc->id]['hourly'] = $hn ? round($series[$pc->id]['paid'] / $hn, 2) : 0;

            $q = ProjectStatus::getDailyTimeQuery($asc_dates, $company_id, null, $pc->id);

            // $cn = $q->count();
            $hn = floor($q->sum('work_time') / 3600);

            // $series[$pc->id]['Status (Count)'] = $cn;
            $series[$pc->id]['Status (Hours)'] = $hn;

            // Pending
            $q = Task::getTasksPerUsersQuery($asc_dates, Task::STATE_INPROGRESS, $company_id, $pc->id);
            // $cn = $q->count();
            $hn = floor($q->sum('estimated_time') / 3600);
            $hnd = floor($q->sum('actual_time') / 3600);

            // $series[$pc->id]['Pending (Count)'] = $cn;
            $series[$pc->id]['Pending (Hours)'] = $hn - $hnd;
        }
        $pcInvoiceData = new ArrayDataProvider([
            'allModels' => $series
        ]);

        return $this->render('pc', [
            'series' => $pcInvoiceData,
            'dates' => $asc_dates,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    public function actionQa($duration = '1', $date = null, $company_id = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }

        $days = ($duration - 1);
        $asc_dates = [];

        $asc_dates[] = date('Y-m-d', strtotime("-$days days", strtotime($date)));
        $asc_dates[] = $date;

        $qas = Department::findByTitle('QA')->getUsers();

        $series = [];

        foreach ($qas->each() as $qa) {
            $series[$qa->id]['id'] = $qa->id;
            $series[$qa->id]['name'] = $qa->linkify() . $qa->isPresent;

            $q = Request::getTestRequestPerUsersQuery($asc_dates, null, $company_id, $qa->id);
            $cn = $q->count();
            $hn = floor($q->sum('actual_time') / 3600);

            $series[$qa->id]['New (Count)'] = $cn;
            $series[$qa->id]['New (Hours)'] = $hn;

            // Completed
            $q = Request::getTestRequestPerUsersQuery($asc_dates, Request::STATE_COMPLETED, $company_id, $qa->id);
            $cn = $q->count();
            $hn = floor($q->sum('actual_time') / 3600);

            $series[$qa->id]['Completed (Count)'] = $cn;
            $series[$qa->id]['Completed (Hours)'] = $hn;

            $q = ProjectStatus::getDailyTimeQuery($asc_dates, $company_id, null, null, $qa->id);

            $cn = $q->count();
            $hn = floor($q->sum('work_time') / 3600);

            $series[$qa->id]['Status (Count)'] = $cn;
            $series[$qa->id]['Status (Hours)'] = $hn;

            // Pending
            $q = Request::getTestRequestPerUsersQuery($asc_dates, Request::STATE_INPROGRESS, $company_id, $qa->id);
            $cn = $q->count();
            $hn = floor($q->sum('actual_time') / 3600);

            $series[$qa->id]['Pending (Count)'] = $cn;
            $series[$qa->id]['Pending (Hours)'] = $hn;
        }
        $pcInvoiceData = new ArrayDataProvider([
            'allModels' => $series
        ]);

        return $this->render('qa', [
            'series' => $pcInvoiceData,
            'dates' => $asc_dates,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    public function actionMilestone($duration = "7", $date = null)
    {
        $company_id = Yii::$app->user->company;

        if ($date == null) {
            $date = date('Y-m-d');
        }
        $dates = [];
        for ($i = 0; $i <= $duration; $i ++) {
            $dates[] = date('Y-m-d', strtotime(" -$i days", strtotime($date)));
        }

        $asc_dates = array_reverse($dates);

        $searchModel = new MilestoneSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andFilterWhere([
            'in',
            'DATE(m.created_on)',
            $dates
        ]);
        $dataProvider->query->andFilterWhere([
            'like',
            'p.company_id',
            $company_id
        ]);

        $data = [];
        foreach ($asc_dates as $d) {
            $data['new'][$d] = (int) Milestone::getNewMilestones($d, $company_id, 0);
            $data['extended'][$d] = (int) Milestone::getNewMilestones($d, $company_id, 1);
            $data['completed'][$d] = (int) Milestone::getCompletedMilestoneAmount($d, $company_id);
            $data['failed'][$d] = (int) Milestone::getFailedMilestoneAmount($d, $company_id);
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

    public function actionPerformance($duration = "30", $id = null)
    {
        $company_id = Yii::$app->user->company;

        $date = date('Y-m-d');

        $startDate = date('Y-m-d', strtotime('-' . $duration . ' days'));

        $searchModel = new ProjectSearch();

        $query = Project::find()->alias('t')
            ->cache()
            ->joinWith('type as ty')
            ->joinWith('company as c')
            ->joinWith('projectStatuses as ps');

        $query->select([
            't.*',
            'SUM(ps.work_time) as work_time'
        ]);
        $query->groupBy('ps.project_id');
        $query->orderBy('work_time DESC');

        $query->onCondition([
            '>',
            'date',
            $startDate
        ]);

        $query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED,
                Project::STATE_HOLD
                // Project::STATE_MAINTANCE
            ]
        ]);

        $query->orderBy('t.state_id ASC');

        $query->andFilterWhere([
            't.company_id' => $company_id
        ]);

        if ($id != null) {
            $query->andWhere([
                'in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        } else {
            $query->andWhere([
                'not in',
                't.client_id',
                [
                    '1'
                ]
            ]);
        }

        // Project::logQuery($query);

        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);

        if (($searchModel->load(Yii::$app->request->queryParams) /* && $searchModel->validate() */)) {

            $query->andFilterWhere([
                't.client_id' => $searchModel->client_id,
                't.is_public' => $searchModel->is_public,
                't.lead_id' => $searchModel->lead_id,
                't.old_project_id' => $searchModel->old_project_id,
                't.state_id' => $searchModel->state_id,
                't.progress_id' => $searchModel->progress_id
            ]);

            $query->andFilterWhere([
                'like',
                't.id',
                $searchModel->id
            ])
                ->andFilterWhere([
                'like',
                't.title',
                $searchModel->title
            ])
                ->andFilterWhere([
                'like',
                'c.title',
                $searchModel->company_id
            ])
                ->andFilterWhere([
                'manager_id' => $searchModel->manager_id
            ])
                ->andFilterWhere([
                'like',
                't.planned_end_date',
                $searchModel->planned_end_date
            ])
                ->andFilterWhere([
                'like',
                'ty.title',
                $searchModel->type_id
            ])
                ->andFilterWhere([
                'like',
                't.actual_end_date',
                $searchModel->actual_end_date
            ])
                ->andFilterWhere([
                'like',
                't.avg_rate',
                $searchModel->avg_rate
            ])
                ->andFilterWhere([
                'like',
                't.created_on',
                $searchModel->created_on
            ]);
        }

        $dataProvider->pagination->pageSize = 100;

        return $this->render('performance', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'client_id' => $id,
            'duration' => $duration,
            'date' => $date,
            'company_id' => $company_id
        ]);
    }

    public function actionAssignment($minhours = 0, $maxhours = 8)
    {
        $company_id = Yii::$app->user->company;
        $projects = Project::find()->where([
            'git_enabled' => false
        ]);
        $users = [];

        if ($minhours > $maxhours) {
            $minhours = $maxhours;
        }
        $searchModel = new \app\models\search\User();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);

        $dataProvider->query->joinWith([
            'tasks as t'
        ]);

        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW
            ]
        ]);
        $dataProvider->query->orWhere([
            't.id' => null
        ]);

        $dataProvider->query->groupBy('u.id');
        $dataProvider->query->select([
            'u.*',
            'COUNT(t.id) as task_count',
            'SUM(t.estimated_time) as work_time'
        ]);
        $dataProvider->query->orderBy('`work_time` ASC');
        $dataProvider->query->having([
            'task_count' => 0
        ]);

        if (! empty($minhours)) {
            $dataProvider->query->orHaving([
                'between',
                'work_time',
                ($minhours * 3600),
                ($maxhours * 3600)
            ]);
        } else {
            $dataProvider->query->orHaving('`work_time` < ' . (3600 * $maxhours));
        }

        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        // Except external users (having rank id = 1)
        $dataProvider->query->joinWith('role as r');
        $dataProvider->query->andWhere([
            'not in',
            'r.rank_id',
            [
                1,
                100000
            ]
        ]);

        $dataProvider->query->joinWith([
            'profile as p'
        ]);

        $dataProvider->query->andFilterWhere([
            'p.company_id' => $company_id
        ]);

        return $this->render('assignment', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'maxhours' => $maxhours,
            'minhours' => $minhours
        ]);
    }

    public function actionTimer()
    {
        $this->updateMenuItems();
        return $this->render('timer');
    }

    public function actionAssignmentStatus($date = null, $minhours = 0, $maxhours = 16)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 days'));
        }

        $company_id = Yii::$app->user->company;

        if ($minhours > $maxhours) {
            $minhours = $maxhours;
        }
        $searchModel = new \app\models\search\User();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);

        $dataProvider->query->orderBy('`type_id` ASC');

        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        // Except external users (having rank id = 1)
        $dataProvider->query->joinWith('role as r');
        $dataProvider->query->andWhere([
            'not in',
            'r.rank_id',
            [
                1,
                100000
            ]
        ]);

        $dataProvider->query->joinWith([
            'profile as p'
        ]);

        $dataProvider->query->andFilterWhere([
            'p.company_id' => $company_id
        ]);

        return $this->render('assignment-status', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'maxhours' => $maxhours,
            'minhours' => $minhours,
            'date' => $date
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
            $presentQuery = Record::getPresent();
            if ($presentQuery->count() > 0) {
                foreach ($presentQuery->each() as $present) {
                    if ($present->user != null && $present->user->state_id == User::STATE_ACTIVE) {
                        if ($present->user->profile != null && $present->user->getTodayTimersQuery()->count() == 0) {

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

    public function actionClient()
    {
        $company_id = Yii::$app->user->company;
        return $this->render('client', [
            'company_id' => $company_id
        ]);
    }

    /**
     * Lists all Project Summary.
     */
    public function actionMissingWork($date = null, $duration = "1", $platform_id = null, $priority_id = null, $manager_id = null, $milestone_type = null)
    {
        $company_id = Yii::$app->user->company;
        if ($date == null) {
            $date = date('Y-m-d');
        }

        $fromTime = strtotime($date);

        $dateStart = date('Y-m-d', strtotime('-' . $duration . ' days', $fromTime));

        $query = Task::find()->select('project_id')->distinct();

        $query->where([
            'in',
            'state_id',
            [
                Task::STATE_FIXED,
                Task::STATE_UNDERREVIEW
            ]
        ]);
        $query->andWhere([
            'between',
            'DATE(end_date)',
            $dateStart,
            $date
        ]);

        $searchModel = new ProjectSearch();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($platform_id) {
            $dataProvider->query->joinWith('projectPlatforms as pl');
            $dataProvider->query->andFilterWhere([
                'pl.type_id' => $platform_id
            ]);
            $dataProvider->query->andFilterWhere([
                'pl.state_id' => ProjectPlatform::STATE_ACTIVE
            ]);
        }
        $query->andFilterWhere([
            'company_id' => $company_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.priority_id' => $priority_id
        ]);

        $dataProvider->query->andFilterWhere([
            't.manager_id' => $manager_id
        ]);

        $dataProvider->query->joinWith('milestones as ml');
        $dataProvider->query->andFilterWhere([
            'ml.type_id' => $milestone_type
        ]);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED,
                Project::STATE_HOLD
            ]
        ]);
        $dataProvider->query->andWhere([
            'not in',
            't.id',
            $query
        ]);

        $dataProvider->query->andWhere([
            'not in',
            't.client_id',
            [
                '1'
            ]
        ]);

        $dataProvider->sort = [
            'defaultOrder' => [
                'state_id' => SORT_ASC,
                'id' => SORT_DESC
            ]
        ];

        $dataProvider->pagination = false;

        return $this->render('missing-work', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'duration' => $duration,
            'platform_id' => $platform_id,
            'priority_id' => $priority_id,
            'date' => $date,
            'dateStart' => $dateStart,
            'manager_id' => $manager_id,
            'milestone_type' => $milestone_type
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
                    $this->menu['reminder'] = [
                        'label' => '<span class="glyphicon glyphicon-send"></span>',
                        'title' => Yii::t('app', 'Send Reminder'),
                        'url' => [
                            'reminder'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['stop-all'] = [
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
                    $this->menu['index'] = [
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
