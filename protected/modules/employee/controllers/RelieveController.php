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
namespace app\modules\employee\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\Department;
use app\models\EmailQueue;
use app\models\User;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Relieve;
use app\modules\employee\models\ReplyForm;
use app\modules\employee\models\Template;
use app\modules\employee\models\search\Relieve as RelieveSearch;
use app\modules\smtp\models\Account;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * RelieveController implements the CRUD actions for Relieve model.
 */
class RelieveController extends TController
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
                            'index',
                            'add',
                            'view',
                            'export-pdf',
                            'update',
                            'ajax',
                            'view',
                            'feedback',
                            'select-account',
                            'send-email',
                            'clearance-overdue',
                            'underclearance'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'settlement'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasDepartment('HR') && User::hasRankGreaterThan(5000);
                        }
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
     * Lists all Relieve models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new RelieveSearch();
        $params = Yii::$app->request->queryParams;
        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
            if (is_null($employee)) {
                throw new NotFoundHttpException('The requested employee does not exist.');
            }
            $searchModel->employee_id = $employee->id;
            $params['Relieve']['employee_id'] = $employee->id;
        }
        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);
        if (\yii::$app->request->isAjax && $id != null) {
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

    public function actionExportPdf($id)
    {
        $model = Relieve::find()->where([
            'id' => $id
        ])->all();

        $it = Department::find()->where([
            'title' => 'IT'
        ])->one();

        $hr = Department::find()->where([
            'title' => 'HR'
        ])->one();
        $html = $this->renderPartial('export', [
            'models' => $model,
            'dept_it' => $it,
            'dept_hr' => $hr
        ]);

        $title = "User Exit Checklist";
        $mpdf = new TPdfWriter([
            'mode' => 'utf-8',
            'format' => 'A4-P',
            'margin_left' => 20,
            'margin_right' => 20,
            'margin_top' => 25,
            'margin_bottom' => 25,
            'margin_header' => 0,
            'margin_footer' => 0
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output($title . '.pdf', 'I');
        exit();
    }

    /**
     * Displays a single Relieve model.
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

    public function actionClearanceOverdue()
    {
        $searchModel = new RelieveSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);

        $dataProvider->query->andWhere([
            'AND',
            [
                '<=',
                'DATE(r.settlement_date)',
                date('Y-m-d')
            ],
            [
                'not in',
                'r.state_id',
                [
                    Relieve::STATE_EXIT,
                    Relieve::STATE_CANCELLED,
                    Relieve::STATE_REJECTED
                ]
            ]
        ]);
        $this->updateMenuItems($searchModel);
        return $this->render('clearance-overdue', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSettlement($id)
    {
        $model = $this->findModel($id);

        if ($model->state_id != Relieve::STATE_UNDERCLEARANCE || ! $model->settlement()) {
            throw new NotFoundHttpException('The requested employee does not exist.');
        }
        $this->updateMenuItems($model);
        return $this->redirect($model->getUrl());
    }

    public function actionUnderclearance()
    {
        if (\yii::$app->request->isPost) {
            $ids = \yii::$app->request->post('ids');
            if (is_array($ids)) {
                $query = Relieve::find()->where([
                    'in',
                    'id',
                    $ids
                ]);
                foreach ($query->each() as $exit) {
                    $exit->settlement();
                }
            }
            return 1;
        }
        $searchModel = new RelieveSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        // $dataProvider->query->andWhere([
        // 'r.type_id' => RelieveSearch::TYPE_FORMAL
        // ]);
        $dataProvider->query->andWhere([
            'AND',
            [
                '<=',
                'DATE(r.settlement_date)',
                date('Y-m-d')
            ],
            [
                'in',
                'r.state_id',
                [
                    Relieve::STATE_UNDERCLEARANCE
                ]
            ]
        ]);
        $this->updateMenuItems($searchModel);
        return $this->render('underclearance', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Creates a new Relieve model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Relieve();
        $model->loadDefaultValues();
        $model->state_id = Relieve::STATE_SUBMITTED;

        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
        }

        $package = Package::find()->where([
            'employee_id' => $id
        ])->one();
        if (! isset($employee)) {
            throw new NotFoundHttpException('The requested employee does not exist.');
        }
        if (! $employee->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        $model->employee_id = $employee->id;

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            if (! empty($package)) {
                if ($package->lock_date >= $model->last_working_date) {
                    Yii::$app->session->setFlash('danger', 'The employee Lock Date Is Greater than Employee Last Working Date.');
                    return $this->redirect(Yii::$app->request->referrer);
                }
            }
            if ($model->save()) {

                return $this->redirect($employee->getUrl());
            }
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Relieve model.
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
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->employee->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Relieve model.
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
     * ep feedback a single Relieve model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionFeedback($id)
    {
        $model = $this->findModel($id);

        $feedback = $model->feedback();
        if (! $feedback) {
            \Yii::$app->session->setFlash('warning', 'Data not moved!!!');
        }
        $this->updateMenuItems($model);

        return $this->redirect($model->getUrl());
    }

    /**
     * Truncate an existing Relieve model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Relieve::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Relieve::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Relieve Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Sends Exit confirmation mail to Employee
     *
     * @param integer $id
     * @return array|array[]|\yii\web\Response|string
     */
    public function actionSelectAccount($id)
    {
        $model = $this->findModel($id);
        $reply = new ReplyForm();
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $reply->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($reply);
        }
        if ($reply->load($post)) {

            return $this->redirect([
                'send-email',
                'id' => $model->id,
                'eid' => $reply->emailAccount,
                't' => $reply->template_id
            ]);
        }
        $this->updateMenuItems($model);
        return $this->render('select-account', [
            'model' => $model,
            'reply' => $reply
        ]);
    }

    /**
     * Sends Exit confirmation mail to Employee
     *
     * @param integer $id
     * @return array|array[]|\yii\web\Response|string
     */
    public function actionSendEmail($id, $eid, $t = null, $template_id = null)
    {
        $model = $this->findModel($id);
        $searchModel = new \app\modules\employee\models\search\Template();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $reply = new ReplyForm();
        if ($template_id != null) {
            $template = Template::findOne($template_id);
        } else if ($t != null) {
            $template = Template::find()->where([
                'type_id' => $t
            ])->one();
        }
        // by default template if there is no template for selected Type
        if ($template == null) {
            $template = Template::find()->where([
                'type_id' => Template::TYPE_HR
            ])->one();
        } else {
            if ($t != null) {
                $dataProvider->query->andWhere([
                    'r.type_id' => $t
                ]);
            }
        }
        $reply->body = $model->updateContent($template);
        $reply->subject = $template->title;
        $reply->emailAccount = Account::getEmailAccount($eid);
        $reply->email = $model->employee->private_email;

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $reply->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($reply);
        }

        if ($reply->load($post)) {
            $fromEmail = Account::findByEmail($reply->emailAccount);
            $fromEmail = ! empty($fromEmail) ? $fromEmail->email : null;
            EmailQueue::add([
                'subject' => $reply->subject,
                'from' => $fromEmail,
                'to' => $reply->email,
                'html' => $reply->body
            ], true);
            Yii::$app->session->setFlash('success', 'Confirmation Email sent successfully.');
            $model->state_id = Relieve::STATE_NOTICE_PERIOD;
            $model->save();
            return $this->redirect([
                'view',
                'id' => $model->id
            ]);
        }

        $this->updateMenuItems($model);
        return $this->render('send-email', [
            'model' => $model,
            'reply' => $reply,
            't' => $t,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Finds the Relieve model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Relieve the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Relieve::findOne($id)) !== null) {

            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));

            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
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
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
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
                        ],
                        'visible' => User::hasAccess(1000, 'HR')
                    ];
                    if ($model != null) {
                        $this->menu['settlement'] = [
                            'label' => '<span class="glyphicon glyphicon-usd"></span>',
                            'title' => Yii::t('app', 'Settlement'),
                            'url' => $model->getUrl('settlement'),
                            'visible' => ($model->state_id == Relieve::STATE_UNDERCLEARANCE) && User::hasAccess(1000, 'HR')
                        ];
                        $this->menu['send-email'] = [
                            'label' => '<span class="glyphicon glyphicon-send"></span> Email',
                            'title' => Yii::t('app', 'Send Confirmation Email'),
                            'url' => $model->getUrl('select-account'),
                            'visible' => User::hasAccess(1000, 'HR')
                        ];
                        $this->menu['feedback'] = [
                            'label' => '<span class="glyphicon glyphicon-star"></span>',
                            'title' => Yii::t('app', 'employeepast feedback'),
                            'url' => $model->getUrl('feedback'),
                            'visible' => User::hasAccess(1000, 'HR')
                        ];
                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ],
                            'visible' => User::hasAccess(1000, 'HR')
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasAccess(1000, 'HR')
                        ];
                        $this->menu['user/create-ticket'] = [
                            'label' => '<span class="fas fa-ticket-alt"></span>',
                            'title' => Yii::t('app', 'Add Ticket For CleanUp'),
                            'url' => [
                                '/user/create-ticket',
                                'id' => $model->employee_id,
                                'remove_user' => true
                            ],
                            'visible' => User::hasAccess(1000, 'HR')
                        ];
                        $this->menu['export-pdf'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> User Exit Checklist',
                            'title' => Yii::t('app', 'User Exit Checklist'),
                            'url' => [
                                'export-pdf',
                                'id' => $model->id
                            ],
                            'visible' => User::hasAccess(1000, 'HR')
                        ];

                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::hasAccess(1000, 'HR')
                        ];
                    }
                }
        }
    }
}
