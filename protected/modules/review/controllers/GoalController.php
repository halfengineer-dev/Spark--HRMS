<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\review\controllers;

use Mpdf\Mpdf;
use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\attendance\models\Event;
use app\modules\review\models\Goal;
use app\modules\review\models\search\Goal as GoalSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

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
                            'review',
                            'pdf',
                            'preview'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'view',
                            'update',
                            'clone',
                            'ajax',
                            'mass'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ],
                    [
                        'actions' => [
                            
                            'view'
                        ],
                        'allow' => true,
                        'roles' => [
                            '?',
                            '*'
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
    public function actionAdd(/* $id*/)
    {
        $model = new Goal();
        $model->loadDefaultValues();
        $model->state_id = Goal::STATE_DEFINED;
        
        /*
         * if (is_numeric($id)) {
         * $resume = Resume::findOne($id);
         * if ($resume)
         * $model->id = $id;
         * else
         * throw new NotFoundHttpException('The requested resume does not exist.');
         * }
         */
        
        $model->checkRelatedData([
            'created_by_id' => User::class,
            'manager_id' => User::class,
            'user_id' => User::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        
        if ($model->load($post)) {
            $model->end_date = $model->getEndDate();
            $model->save();
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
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
        
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->end_date = $model->getEndDate();
            $model->save();
            return $this->redirect($model->getUrl());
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

    public function actionReview($id = null)
    {
        $model = Goal::findOne($id);
        
        $output = self::Preview($id, true);
        
        return $this->render('review', [
            'model' => $model,
            'output' => $output
        ]);
    }

    public function Preview($id = null, $ret = false)
    {
        $goal = Goal::findOne($id);
        
        $feedbacks = $goal->feedbacks;
        $review_data = json_decode($goal->getUpdateData(), true);
        $attendances = Event::find()->where([
            'user_id' => $goal->user_id
        ])
            ->andWhere([
            'machine_event_id' => Event::MACHINE_TYPE_IN
        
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
            'avg' => $avg
        );
        $output = $this->renderPartial('review-report', $data, true);
        
        if ($ret)
            return $output;
    }

    public function actionPdf($id)
    {
        $goal = Goal::findOne($id);
        $mpdf = new Mpdf();
        $filename = Goal::convertToFilename($goal->title) . '.pdf';
        $output = self::Preview($id, true);
        $mpdf->WriteHTML($output);
        $mpdf->Output($filename, 'D');
    }

    protected function updateMenuItems($model = null)
    {
        switch (\Yii::$app->controller->action->id) {
            
            case 'add':
                {
                    $this->menu['manage'] = [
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
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'update':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['manage'] = [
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
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-file">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['review'] = array(
                            'label' => '<span class="glyphicon glyphicon-edit">Review Report</span>',
                            'title' => Yii::t('app', 'Review Report'),
                            'url' => [
                                'review',
                                'id' => $model->id
                            ],
                            'visible' => in_array($model->state_id, [
                                Goal::STATE_INREVIEW,
                                Goal::STATE_COMPLETED
                            ])
                        );
                        $this->menu[] = array(
                            'label' => '<span class="glyphicon glyphicon-comment">Add New Goal</span>',
                            'url' => array(
                                'add',
                                'id' => $model->user_id
                            ),
                            'visible' => in_array($model->state_id, [
                                Goal::STATE_COMPLETED
                            ])
                         
                        );
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete')
                            // 'visible' => User::isAdmin ()
                        ];
                    }
                }
        }
    }
}
