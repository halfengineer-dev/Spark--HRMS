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
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\models\search\User as UserSearch;
use app\modules\attendance\models\Event;
use app\modules\review\models\Goal;
use app\modules\review\models\search\Feedback as FeedbackSearch;
use app\modules\review\models\search\Goal as GoalSearch;
use app\modules\review\models\search\My as MySearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\models\search\UserStatus;
use app\modules\review\models\ReviewForm;
use app\modules\employee\models\Package;
use app\modules\review\models\Feedback;
use yii\helpers\Url;

/**
 * GoalController implements the CRUD actions for Goal model.
 */
class GoalController extends TController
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
                        'ranks' => [
                            '>10000'
                        ]
                    ],
                    [
                        'actions' => [
                            'review',
                            'pdf',
                            'preview',
                            'edit',
                            'final-review',
                            'pending-goals',
                            'expired-goals',
                            'all-reviews',
                            'self-feedback',
                            'manage',
                            'clone',
                            'index',
                            'add',
                            'update',
                            'active-goals',
                            'review-package',
                            'sync-rating',
                            'hr-review'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors',
                            'PC'
                        ]
                    ],
                    [
                        'actions' => [
                            'target',
                            'team-review',
                            'team-pending'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],
                    [
                        'actions' => [
                            'view',
                            'ajax',
                            'my'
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
     * Lists all Goal models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new GoalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionManage()
    {
        $searchModel = new GoalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $searchModelFeedback = new FeedbackSearch();
        $dataProviderFeedback = $searchModelFeedback->search(Yii::$app->request->queryParams);

        $searchModelMy = new MySearch();
        $dataProviderMy = $searchModelMy->search(Yii::$app->request->queryParams);

        $userModel = new UserSearch();
        $dataProviderUser = $searchModelMy->search(Yii::$app->request->queryParams);

        $this->updateMenuItems();

        return $this->render('manage', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'searchModelFeedback' => $searchModelFeedback,
            'dataProviderFeedback' => $dataProviderFeedback,
            'searchModelMy' => $searchModelMy,
            'dataProviderMy' => $dataProviderMy,
            'userModel' => $userModel,
            'dataProviderUser' => $dataProviderUser
        ]);
    }

    /**
     * Displays a single Goal model.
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
     * Clone an existing Goal model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Goal();
        $model->loadDefaultValues();
        $model->state_id = Goal::STATE_DEFINED;

        // $model->id = $old->id;
        $model->title = $old->title;
        $model->start_date = $old->start_date;
        $model->end_date = $old->end_date;
        $model->primary_targets = $old->primary_targets;
        $model->secondary_targets = $old->secondary_targets;
        $model->other_targets = $old->other_targets;
        $model->final_rating = $old->final_rating;
        $model->comments = $old->comments;
        $model->type_id = $old->type_id;
        $model->manager_id = $old->manager_id;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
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
     * Creates a new Goal model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Goal();
        $model->loadDefaultValues();
        $model->state_id = Goal::STATE_INACTIVE;
        $model->start_date = date('Y-m-d');
        $model->end_date = date('Y-m-d', strtotime('+1 year'));

        if (is_numeric($id)) {
            $user = User::findOne($id);
            if ($user == null) {
                throw new NotFoundHttpException('The requested user does not exist.');
            }
            $goal = Goal::find()->where([
                'user_id' => $user->id
            ])
                ->andWhere([
                '!=',
                'state_id',
                Goal::STATE_COMPLETED
            ])
                ->one();
            if (isset($goal)) {
                Yii::$app->getSession()->setFlash('danger', 'The employee goal already exist.');
                return $this->redirect(Yii::$app->request->referrer);
            }
            $model->user_id = $id;
        }

        $model->checkRelatedData([
            'user_id' => User::class
        ]);
        $model->title = ' Goal - ' . $user->full_name . ':' . date('Y-m', strtotime($model->end_date));
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->primary_targets = isset($post['Goal']['primary_targets']) ? $post['Goal']['primary_targets'] : "";
            $model->secondary_targets = isset($post['Goal']['secondary_targets']) ? $post['Goal']['secondary_targets'] : "";

            if ($model->save()) {
                $model->sendGoalMailtoManger();              
                return $this->redirect($model->getUrl('view', $model->id));
            } else {
                $model->getErrors();
            }
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    public function actionTarget($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'target';

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->state_id = Goal::STATE_DEFINED;
            if ($model->save()) {
                $model->sendGoalMailtoUser();
                return $this->redirect($model->getUrl('view', $model->id));
            } else {
                $model->getErrors();
            }
        }
        $this->updateMenuItems($model);
        return $this->render('target', array(
            'model' => $model
        ));
    }

    public function actionFinalReview($id)
    {
        $model = $this->findModel($id);

        if ($model->state_id != Goal::STATE_INREVIEW) {
            throw new HttpException(403, Yii::t('app', 'You can only give final review & rating when the goal is in inreview state.'));
        }

        $model->scenario = 'final';
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            if ($model->save()) {
                return $this->redirect($model->getUrl('view', $model->id));
            } else {
                $model->getErrors();
            }
        }
        $this->updateMenuItems($model);
        return $this->render('final-review', array(
            'model' => $model
        ));
    }

    /**
     * Updates an existing Goal model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->end_date = $model->getEndDate();

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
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
     * Deletes an existing Goal model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (\yii::$app->request->post()) {
            $model->delete();
            return $this->redirect([
                'index'
            ]);
        }
        return $this->render('delete', [
            'model' => $model
        ]);
    }

    public function actionPendingGoals()
    {
        $ids = Goal::find()->select('user_id')
            ->where([
            'in',
            'state_id',
            [
                Goal::STATE_INACTIVE,
                Goal::STATE_DEFINED,
                Goal::STATE_INREVIEW
            ]
        ])
            ->distinct('user_id')
            ->column();
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        // dont include External users
        $dataProvider->query->joinWith('role as r')->andWhere([
            '!=',
            'r.rank_id',
            1
        ]);
        $dataProvider->query->andWhere([
            'not in',
            'u.id',
            $ids
        ]);

        return $this->render('pending_goals', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Pending appraisals
     *
     * @param number $days
     * @return string
     */
    public function actionExpiredGoals($days = 15)
    {
        $searchModel = new GoalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $endDateBefore = date('Y-m-d', strtotime('-' . $days . ' days'));

        $dataProvider->query->andWhere([
            'OR',
            [
                'g.state_id' => Goal::STATE_INREVIEW
            ],
            [
                'AND',
                [
                    '<',
                    'DATE(end_date)',
                    date('Y-m-d')
                ],
                [
                    'g.state_id' => Goal::STATE_DEFINED
                ]
            ]
        ]);
        return $this->render('expired-goals', [
            'endDateBefore' => $endDateBefore,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionAllReviews()
    {
        $searchModel = new GoalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'not in',
            'g.state_id',
            [
                Goal::STATE_COMPLETED,
                Goal::STATE_DELETED
            ]
        ]);
        return $this->render('all_reviews', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Goal::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Truncate an existing Goal model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Goal::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Goal::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Goal Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Goal model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Goal the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Goal::findOne($id)) !== null) {

            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));

            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionMy()
    {
        $model = new Goal();
        $searchModel = new GoalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'g.user_id' => \Yii::$app->user->id
        ]);

        $this->updateMenuItems($model);

        return $this->render('my', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTeamReview($id = null)
    {
        $searchModel = new GoalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'g.manager_id' => \Yii::$app->user->id
        ]);

        $this->updateMenuItems();

        return $this->render('team-review', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionReview($id = null)
    {
        $model = Goal::findOne($id);
        $this->updateMenuItems($model);
        $output = self::preview($id, true);

        return $this->render('review', [
            'model' => $model,
            'output' => $output
        ]);
    }

    public function actionTeamPending()
    {
        $searchModel = new GoalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'g.manager_id' => \Yii::$app->user->id,
            'g.state_id' => Goal::STATE_INACTIVE
        ]);

        $this->updateMenuItems();

        return $this->render('team-review', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSelfFeedback()
    {
        $searchModel = new MySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('self_feedback', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function preview($id = null, $ret = false)
    {
        $goal = Goal::findOne($id);
        $feedbacks = $goal->getFeedbacks()->andWhere([
            'state_id' => Feedback::STATE_COMPLETED
        ]);
        $self_feedback = $goal->getMies()->one();
        $review_data = json_decode($goal->getUpdateData(), true);
        $increment = $goal->user->profile->packages;
        $attendances = Event::find()->where([
            'user_id' => $goal->user_id
        ])
            ->andWhere([
            'type_id' => Event::TYPE_IN
        ])
            ->andFilterCompare('time', '>=08:00:00')
            ->andFilterCompare('time', '<=11:00:00')
            ->andFilterWhere([
            'between',
            'DATE(date)',
            $goal->start_date,
            $goal->end_date
        ]);
        $total = 0;
        $avg = 0;

        if ($attendances) {
            $count = $attendances->count();
            if ($count > 0) {
                foreach ($attendances->each() as $attendance) {

                    $total += strtotime($attendance->time);
                }
                $avg = date('h:i:s', $total / $count);
            }
        }

        $data = array(
            'goal' => $goal,
            'feedbacks' => $feedbacks,
            'review_data' => $review_data,
            'avg' => $avg,
            'increment' => $increment,
            'self_feedback' => $self_feedback
        );
        $output = $this->renderPartial('review-report', $data, true);

        if ($ret)
            return $output;
    }

    public function actionPdf($id)
    {
        $goal = Goal::findOne($id);
        $mpdf = new TPdfWriter();
        $filename = Goal::convertToFilename($goal->title) . '.pdf';
        $output = self::Preview($id, true);
        $mpdf->WriteHTML($output);
        $mpdf->Output($filename, 'D');
        exit();
    }

    /**
     * Lists all Active Goals.
     *
     * @return mixed
     */
    public function actionActiveGoals()
    {
        $searchModel = new GoalSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'g.state_id' => Goal::STATE_DEFINED
        ])->andWhere([
            '>',
            'g.end_date',
            date('Y-m-d')
        ]);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Renders the view to compare existing and revised package
     *
     * @param integer $id
     * @return array|array[]|string
     */
    public function actionReviewPackage($id = null)
    {
        $model = new ReviewForm();
        $goal = $this->findModel($id);
        $percent = $avg_percent = $in_hand = $ctc = $gross_amount = 0;
        $content = '';
        if ($goal) {
            $percent = $goal->getAveragePercentage();
        }
        // $model->avg_percent = $percent;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        $package = Package::findActive()->andWhere([
            'employee_id' => $goal->user_id
        ])->one();
        $content = $this->renderPartial('package-review', [
            'goal' => $goal,
            'package' => $package
        ]);
        if ($model->load($post)) {
            $type = $post['ReviewForm']['type_id'];
            if ($type == 0) {
                $avg_percent = $post['ReviewForm']['avg_percent'];
                $revised = $goal->getUpdatedPackage($avg_percent);
            } else if ($type == 1) {
                $gross_amount = $post['ReviewForm']['avg_percent'];
                $revised = $goal->getUpdatedPackage(null, $gross_amount);
            } else if ($type == 2) {
                $in_hand = $post['ReviewForm']['avg_percent'];
                $revised = $goal->getUpdatedPackage(null, null, $in_hand);
            } else {
                $ctc = $post['ReviewForm']['avg_percent'];
            }
            $in_hand_percent = round(($revised->in_hand - $package->in_hand) / $package->in_hand * 100);
            $ctc_percent = round(($revised->ctc - $package->ctc) / $package->ctc * 100);
            $gross_percent = round(($revised->gross - $package->gross) / $package->gross * 100);

            $content = $this->renderPartial('package-review', [
                'goal' => $goal,
                'percent' => $avg_percent,
                'gross_amount' => $revised->gross,
                'package' => $package,
                'revised_package' => $revised,
                'in_hand_percent' => $in_hand_percent,
                'ctc_percent' => $ctc_percent,
                'gross_percent' => $gross_percent
            ]);
        }
        $this->updateMenuItems();
        return $this->render('review-form', [
            'model' => $model,
            'percent' => $percent,
            'content' => $content
        ]);
    }
    
    public function actionHrReview()
    {
        $searchModel = new FeedbackSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'f.state_id' => Feedback::STATE_PENDING_HR_REVIEW
        ]);
        return $this->render('pending_hr_review', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Sync the overall rating of the goal and its feedbacks
     *
     * @return mixed
     */
    public function actionSyncRating($id)
    {
        $model = $this->findModel($id);
        foreach ($model->getFeedbacks()->each() as $feedback) {
            $feedback->rating = $feedback->getOverallRate();
            $feedback->updateAttributes([
                'rating'
            ]);
        }
        $model->final_rating = $model->getFinalRating();
        $model->save();
        $this->redirect($model->getUrl());
    }

    protected function updateMenuItems($model = null)
    {
        switch (\Yii::$app->controller->action->id) {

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
                    /*
                     * $this->menu['add'] = [
                     * 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                     * 'title' => Yii::t('app', 'Add'),
                     * 'url' => [
                     * 'add'
                     * ]
                     * // 'visible' => User::isAdmin ()
                     * ];
                     */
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
                    /*
                     * $this->menu['add'] = [
                     * 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                     * 'title' => Yii::t('app', 'add'),
                     * 'url' => [
                     * 'add'
                     * ]
                     * // 'visible' => User::isAdmin ()
                     * ];
                     */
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
            case 'target':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'manage'
                        ],
                        'visible' => User::hasDepartment("HR")
                    ];
                }
                break;
            case 'my':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'manage'
                        ]
                    ];
                }
                break;
            case 'edit':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'manage'
                        ]
                    ];
                }
                break;
            case 'final-review':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'manage'
                        ],
                        'visible' => User::hasDepartment("HR")
                    ];
                }
                break;
            case 'review':
                {
                    $this->menu['review-package'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span> Review Package',
                        'title' => Yii::t('app', 'Review Package'),
                        'url' => $model->getUrl('review-package')
                    ];

                    $this->menu['pdf'] = [
                        'label' => '<span class="glyphicon glyphicon-download"></span> PDF',
                        'title' => Yii::t('app', 'PDF'),
                        'url' => $model->getUrl('pdf')
                    ];
                }
                break;
            case 'manage':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'manage'
                        ]
                        // 'visible' => User::isManager(),,
                    ];
                    /*
                     * $this->menu[] = [
                     * 'label' => '<span><i class="fa fa-plus"></i> Add Goal</span>',
                     * 'title' => Yii::t('app', 'Add Goal'),
                     * 'url' => [
                     * 'add'
                     * ]
                     * ];
                     */
                    $this->menu['feedback/team-monthly-review'] = [
                        'label' => Yii::t('app', 'Monthly Feedback'),
                        'url' => [
                            'feedback/team-monthly-review'
                        ]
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
                        ],
                        'visible' => User::hasRole("Directors")
                    ];
                    if ($model != null) {

                        $this->menu['my/add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>Self Feedback',
                            'title' => Yii::t('app', 'Add Self Feedback'),
                            'url' => Url::toRoute([
                                '/review/my/add',
                                'id' => $model->id
                            ]),
                            'visible' => $model->isAddFeedbackVisible()
                        ];
                        $this->menu['sync-rating'] = [
                            'label' => '<span class="glyphicon glyphicon-refresh"></span>Sync Rating',
                            'title' => Yii::t('app', 'Sync Rating'),
                            'url' => $model->getUrl('sync-rating'),
                            'visible' => User::hasRole("Directors") || User::hasDepartment("HR")
                        ];
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ],
                            'visible' => User::hasDepartment("HR")
                        );
                        $this->menu['review'] = [
                            'label' => '<span class="glyphicon glyphicon-edit"></span> Review Report',
                            'title' => Yii::t('app', 'Review Report'),
                            'url' => [
                                'review',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRole("Manager") && $model->user_id != Yii::$app->user->identity->id && in_array($model->state_id, [
                                Goal::STATE_INREVIEW,
                                Goal::STATE_COMPLETED
                            ])
                        ];
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-comment"></span> Add New Goal',
                            'title' => Yii::t('app', 'Add New Goal'),
                            'url' => [
                                'add',
                                'id' => $model->user_id,
                                'type' => $model->type_id
                            ],
                            'visible' => User::hasDepartment("HR") && $model->state_id == Goal::STATE_COMPLETED
                        ];
                        $this->menu['target'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span> Target',
                            'title' => Yii::t('app', 'Target'),
                            'url' => [
                                'target',
                                'id' => $model->id
                            ],
                            'visible' => User::isAdmin() || User::hasDepartment('HR') || User::hasRankGreaterThan(5000)
                        ];
                        $this->menu['feedback/add-weekly'] = [
                            'label' => 'Weekly Feedback',
                            'title' => Yii::t('app', 'Weekly Feedback'),
                            'url' => [
                                'feedback/add',
                                'id' => $model->id,
                                'month' => null,
                                'isWeekly' => true
                            ],
                            'visible' => $model->user_id != Yii::$app->user->identity->id && in_array($model->state_id, [
                                Goal::STATE_DEFINED,
                                Goal::STATE_INREVIEW
                            ])
                        ];
                        $this->menu['feedback/add'] = [
                            'label' => '<span class="glyphicon glyphicon-comment"></span> Feedback',
                            'title' => Yii::t('app', 'Feedback'),
                            'url' => [
                                'feedback/add',
                                'id' => $model->id
                            ],
                            'visible' => $model->user_id != Yii::$app->user->identity->id && in_array($model->state_id, [
                                Goal::STATE_DEFINED,
                                Goal::STATE_INREVIEW
                            ])
                        ];
                        $this->menu['final-review'] = [
                            'label' => '<span class="glyphicon glyphicon-star"></span> Final Rating',
                            'title' => Yii::t('app', 'Final Review'),
                            'url' => [
                                'final-review',
                                'id' => $model->id
                            ],

                            'visible' => User::hasDepartment("HR") && $model->state_id == Goal::STATE_INREVIEW
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasDepartment("HR")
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
