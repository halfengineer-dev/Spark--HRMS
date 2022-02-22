<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\review\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\review\models\Feedback;
use app\modules\review\models\Goal;
use app\modules\review\models\search\Feedback as FeedbackSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * FeedbackController implements the CRUD actions for Feedback model.
 */
class FeedbackController extends TController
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
                            'clear',
                            'delete',
                            'mass'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'update'
                        ],
                        'allow' => false,
                        'ranks' => [
                            '=50000'
                        ]
                    ],
                    [
                        'actions' => [
                            'view'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=100'
                        ]
                    ],
                    [
                        'actions' => [
                            'add',
                            'update',
                            'clone',
                            'team-monthly-review',
                            'low-performance',
                            'index'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],
                    [
                        'actions' => [
                            'monthly-feedback'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors',
                            'Project Coordinator'
                        ]
                    ],
                    [
                        'actions' => [
                            'view',
                            'ajax'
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

    /**
     * Lists all Feedback models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new FeedbackSearch();
        $params = Yii::$app->request->queryParams;
        if (is_numeric($id)) {
            $user = User::findOne($id);
            if (is_null($user)) {
                throw new NotFoundHttpException('The requested user does not exist.');
            }
            $goal = Goal::findOne([
                'user_id' => $id
            ]);
            if (empty($goal)) {
                throw new NotFoundHttpException('The requested goal does not exist.');
            }
            $searchModel->goal_id = $goal->id;
            $params['Feedback']['goal_id'] = $goal->id;
        }
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'goalUser.state_id' => User::STATE_ACTIVE
        ]);
        if (! User::isAdmin()) {
            $dataProvider->query->andWhere([
                '!=',
                'g.user_id',
                Yii::$app->user->identity->id
            ]);
        }

        $this->updateMenuItems($searchModel);
        if (Yii::$app->request->isAjax && $id != null) {
            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTeamMonthlyReview()
    {
        $searchModel = new FeedbackSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'goalUser.state_id' => User::STATE_ACTIVE
        ]);
        if (! User::isAdmin()) {
            $dataProvider->query->andFilterWhere([
                'f.department_id' => Yii::$app->user->identity->type_id
            ]);
            $dataProvider->query->andWhere([
                '!=',
                'g.user_id',
                Yii::$app->user->identity->id
            ]);
        }

        $this->updateMenuItems();
        return $this->render('team-monthly-review', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionLowPerformance()
    {
        $searchModel = new FeedbackSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'goalUser.state_id' => User::STATE_ACTIVE
        ]);
        $dataProvider->query->andWhere([
            'f.state_id' => Feedback::STATE_COMPLETED
        ]);
        $dataProvider->query->andWhere([
            '<=',
            'f.rating',
            Feedback::RATING_VALUE
        ]);
        $dataProvider->query->andWhere([
            '!=',
            'g.user_id',
            Yii::$app->user->identity->id
        ]);
        $this->updateMenuItems();
        return $this->render('low-performance', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionMonthlyFeedback()
    {
        $model = new Feedback();

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'goal_id' => Goal::class
        ]);

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {

            $month = $post['Feedback']['month_year'];
            $goal_ids = $post['Feedback']['goal_id'];
            // TODO : start here
            foreach ($goal_ids as $goal_id) {
                $goal = Goal::find()->where([
                    'id' => $goal_id
                ])->one();

                $query = Feedback::find()->alias('t')
                    ->where([
                    'goal_id' => $goal->id
                ])
                    ->andWhere([
                    'YEAR(`t`.`month_year`)' => date('Y', strtotime($month)),
                    'MONTH(`t`.`month_year`)' => date('m', strtotime($month))
                ]);

                $model_count = $query->count();

                if (! ($model_count > 0)) {

                    $model = new Feedback();
                    $model->setAttributes($post['Feedback']);
                    $model->goal_id = $goal->id;
                    $model->month_year = $post['Feedback']['month_year'];
                    $model->comment = '-';
                    $model->skill = 0;
                    $model->performance = 0;
                    $model->hardwork = 0;
                    $model->rating = 0;
                    $model->attitude = 0;
                    $model->communication = 0;
                    $model->punctuality = 0;
                    $model->department_id = $goal->user->department->id;
                    $model->save();
                }
            }
            return $this->redirect('team-monthly-review');
        }

        $this->updateMenuItems($model);
        return $this->render('monthly-feedback', array(
            'model' => $model
        ));
    }

    /**
     * Displays a single Feedback model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Feedback model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id, $month = null, $isWeekly = false)
    {
        $model = new Feedback();
        $model->loadDefaultValues();
        $model->state_id = Feedback::STATE_COMPLETED;

        if (is_numeric($id)) {
            $goal = Goal::findOne($id);
            if ($goal == null) {
                throw new NotFoundHttpException('The requested goal does not exist.');
            }
            if ($goal->state_id == Goal::STATE_COMPLETED) {
                throw new HttpException(403, 'The goal state is completed.');
            }

            if ($month) {
                $start_date = date('Y-m-01');
                $end_date = date('Y-m-d');
            } else {
                $start_date = date('Y-m-01', strtotime($model->created_on));
                $end_date = date('Y-m-d', strtotime('+1 month', strtotime($model->created_on)));
                // $start_date = $goal->start_date;
                // $end_date = $goal->end_date;
            }
            $model->goal_id = $id;
            $model->month_year = $goal->start_date;
            $model->manager_id = $goal->manager_id;
            $model->type_id = $goal->type_id;
            $model->department_id = $goal->user->type_id;
            $LeaveDays = $goal->getLeaveDays($start_date, $end_date, true);
            $AbsentDays = $goal->getAbsentDays($start_date, $end_date, true);
            if ($AbsentDays && $LeaveDays == 0) {
                $model->punctuality = 10;
            }
            if ($AbsentDays > 3 || $LeaveDays > 5) {
                $model->punctuality = 5;
            }
            if ($AbsentDays > 5) {
                $model->punctuality = 0;
            }
            $model->others = 'Approved Leaves : ' . $LeaveDays . PHP_EOL;
            $model->others .= 'Unapproved Leaves : ' . $AbsentDays . PHP_EOL;
            $model->others .= 'Completed Tasks : ' . $goal->getCompletedTasks($start_date, $end_date, 'Task') . PHP_EOL;
            $model->others .= 'Completed Test Requests : ' . $goal->getCompletedTasks($start_date, $end_date, 'Request') . PHP_EOL;
            $model->others .= 'Completed Tickets: ' . $goal->getCompletedTasks($start_date, $end_date, 'Ticket') . PHP_EOL;
            $model->others .= 'Completed Projects : ' . $goal->getCompletedProjects($start_date, $end_date) . PHP_EOL;
            $model->others .= 'Not Sent Status : ' . $goal->getUserStatusNotSent($goal->user_id, $start_date, $end_date) . PHP_EOL;
            $model->others .= 'Attendance : ' . $goal->getUserReviewAttendances($goal->user_id, $start_date, $end_date, true) . PHP_EOL;
            $model->others .= 'Working Hour : ' . $goal->getReviewWorkingHours($goal->user_id, $start_date, $end_date) . PHP_EOL;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'goal_id' => Goal::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->rating = $model->getOverallRate();
            if ($isWeekly) {
                $model->type_id = Feedback::TYPE_WEEKLY;
            }
            $model->save();

            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Feedback model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id, $lastMonth = null)
    {
        $model = $this->findModel($id);
        $pending_feedback = $model->goal->getFeedbacks()
            ->andWhere([
            'state_id' => Feedback::STATE_PENDING
        ])
            ->andwhere([
            '!=',
            'id',
            $model->id
        ])
            ->andWhere([
            '<',
            'month_year',
            $model->month_year
        ])
            ->one();
        if ($pending_feedback) {
            Yii::$app->session->setFlash('danger', 'Kindly provide previous feedback first for this user.');
            return $this->redirect($model->getUrl());
        }

        if ($lastMonth) {
            $old = $this->findModel($lastMonth);
            $model->comment = $old->comment;
            $model->performance = $old->performance;
            $model->skill = $old->skill;
            $model->hardwork = $old->hardwork;
            $model->workload = $old->workload;
            $model->training_ability = $old->training_ability;
            $model->attitude = $old->attitude;
            $model->communication = $old->communication;
            $model->punctuality = $old->punctuality;
            $model->manegerial_ability = $old->manegerial_ability;
            $model->others = $old->others;
            $model->training_required = $old->training_required;
        }
        if ($model->goal->manager->isActive()) {
            $model->manager_id = $model->goal->manager_id;
        } else {
            $model->manager_id = User::getCurrentUser();
        }

        $model->department_id = $model->goal->user->type_id;
        if ($model->goal->user_id == Yii::$app->user->id) {
            throw new HttpException(403, Yii::t('app', 'You cannot update your feedback.'));
        }
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        $start_date = date('Y-m-01', strtotime($model->created_on));
        $end_date = date('Y-m-d', strtotime('+1 month', strtotime($start_date)));
        // $start_date = $model->goal->start_date;
        // $end_date = $model->goal->start_date;

        $model->others = 'Approved Leaves : ' . $model->goal->getLeaveDays($start_date, $end_date, true) . PHP_EOL;
        $model->others .= 'Unapproved Leaves : ' . $model->goal->getAbsentDays($start_date, $end_date, true) . PHP_EOL;
        $model->others .= 'Completed Tasks : ' . $model->goal->getCompletedTasks($start_date, $end_date, 'Task') . PHP_EOL;
        $model->others .= 'Completed Test Requests : ' . $model->goal->getCompletedTasks($start_date, $end_date, 'Request') . PHP_EOL;
        $model->others .= 'Completed Tickets: ' . $model->goal->getCompletedTasks($start_date, $end_date, 'Ticket') . PHP_EOL;
        $model->others .= 'Completed Projects : ' . $model->goal->getCompletedProjects($start_date, $end_date) . PHP_EOL;
        $model->others .= 'Not Sent Status : ' . $model->goal->getUserStatusNotSent($model->goal->user_id, $start_date, $end_date) . PHP_EOL;
        $model->others .= 'Attendance : ' . $model->goal->getUserReviewAttendances($model->goal->user_id, $start_date, $end_date, true) . PHP_EOL;
        $model->others .= 'Working Hour : ' . $model->goal->getReviewWorkingHours($model->goal->user_id, $start_date, $end_date) . PHP_EOL;
        if ($model->load($post)) {
            $model->state_id = Feedback::STATE_PENDING_HR_REVIEW;
            $model->created_by_id = Yii::$app->user->identity->id;
            if ($model->save()) {
                return $this->redirect($model->getUrl());
            }
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Clone an existing Feedback model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Feedback();
        $model->loadDefaultValues();
        $model->state_id = Feedback::STATE_COMPLETED;

        // $model->id = $old->id;
        $model->month_year = $old->month_year;
        $model->comment = $old->comment;
        $model->performance = $old->performance;
        $model->skill = $old->skill;
        $model->hardwork = $old->hardwork;
        $model->workload = $old->workload;
        $model->training_ability = $old->training_ability;
        $model->attitude = $old->attitude;
        $model->communication = $old->communication;
        $model->punctuality = $old->punctuality;
        $model->manegerial_ability = $old->manegerial_ability;
        $model->others = $old->others;
        $model->training_required = $old->training_required;
        $model->data = $old->data;
        $model->type_id = $old->type_id;
        $model->goal_id = $old->goal_id;
        $model->manager_id = $old->manager_id;
        $model->department_id = $old->department_id;
        $model->rating = $old->rating;
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Feedback model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->request->post()) {
            $model->delete();
            return $this->redirect([
                'index'
            ]);
        }
        return $this->render('delete', [
            'model' => $model
        ]);
    }

    public function actionMass($action = 'delete')
    {
        Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Feedback::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Truncate an existing Feedback model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Feedback::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Feedback::truncate();
        }
        Yii::$app->session->setFlash('success', 'Feedback Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Feedback model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Feedback the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Feedback::findOne($id)) !== null) {

            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));

            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    protected function updateMenuItems($model = null)
    {
        switch (Yii::$app->controller->action->id) {

            case 'add':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'index':
                {

                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to delete all items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'update':
                {

                    $last = $model->getPreviousAll()
                        ->orderBy('ID DESC')
                        ->one();
                    if ($last) {
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>',
                            'title' => Yii::t('app', 'Update from previous'),
                            'url' => [
                                'update',
                                'id' => $model->id,
                                'lastMonth' => $last->id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                    }

                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'team-monthly-review':
                {

                    $this->menu['monthly-feedback'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span> Create Monthly Feedback',
                        'title' => Yii::t('app', 'Create Monthly Feedback'),
                        'url' => [
                            'monthly-feedback'
                        ],
                        'visible' => User::hasDepartment("HR")
                    ];
                }
                break;
            case 'monthly-feedback':
                {

                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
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
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ],
                            'visible' => User::isAdmin()
                        );
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan(1000)
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::isAdmin()
                        ];
                    }
                }
        }
    }
}
