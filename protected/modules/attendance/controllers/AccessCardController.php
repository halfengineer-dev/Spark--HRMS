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
namespace app\modules\attendance\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\components\helpers\TFileHelper;
use app\models\User;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\search\AccessCard as AccessCardSearch;
use app\modules\employee\models\Profile;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * AccessCardController implements the CRUD actions for AccessCard model.
 */
class AccessCardController extends TController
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
                            'clear',
                            'delete',
                            'mass',
                            'export'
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
                            'ajax',
                            'issue-card',
                            'export-pdf'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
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

    public function actions()
    {
        return [
            'export' => [
                'class' => 'app\components\actions\ExportAllAction',
                'modelClass' => AccessCard::class,
                'format' => 'json'
            ]
        ];
    }

    /**
     * Lists all AccessCard models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AccessCardSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionExportPdf($id)
    {
        $model = Profile::findOne($id);
        $access_card = $model->getAccessCard()
            ->andOnCondition([
            'state_id' => 1
        ])
            ->one();
        $mpdf = new TPdfWriter();

        $html = Yii::$app->view->render('@app/modules/attendance/views/access-card/access_card.php', [
            'model' => $model,
            'access_card' => $access_card
        ]);
        $mpdf->WriteHTML($html);
        $path = TFileHelper::getTempDirectory() . '/' . $this->id . '.pdf';
        $mpdf->Output($path, 'F');
        return Yii::$app->response->sendFile($path);
    }

    /**
     * Displays a single AccessCard model.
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
     * Update Issue Card
     *
     * @param integer $id
     */
    public function actionIssueCard($id)
    {
        $model = $this->findModel($id);

        $model->issue_card = ($model->issue_card) ? AccessCard::IS_NOT_CARD_ISSUE : AccessCard::IS_CARD_ISSUE;

        if (! $model->save()) {
            \Yii::$app->session->setFlash('info', 'NOt updated. ' . $model->getErrorsString());
        } else {
            \Yii::$app->session->setFlash('info', 'Record updated Successfully');
        }

        $this->redirect($model->getUrl());
    }

    /**
     * Creates a new AccessCard model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new AccessCard();
        $model->loadDefaultValues();
        $model->state_id = AccessCard::STATE_ACTIVE;
        $model->issue_date = date('Y-m-d');
        $model->valid_till = date('Y-m-d', strtotime('+1 year'));

        if (is_numeric($id)) {
            $user = User::findOne($id);
            if ($user == null) {
                throw new NotFoundHttpException('The requested user does not exist.');
            }
            $model->user_id = $id;
        }

        $model->checkRelatedData([
            'user_id' => User::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing AccessCard model.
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
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing AccessCard model.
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
     * Truncate an existing AccessCard model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = AccessCard::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            AccessCard::truncate();
        }
        \Yii::$app->session->setFlash('success', 'AccessCard Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the AccessCard model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return AccessCard the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = AccessCard::findOne($id)) !== null) {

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
                    $this->menu['Export'] = [
                        'label' => '<i class="fa fa-print"></i> ' . Yii::t('app', 'Export'),
                        'title' => Yii::t('app', 'Export'),
                        'url' => [
                            'export'
                        ],
                        'visible' => User::isAdmin()
                    ];

                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to delete these items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'update':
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
                        ],
                        'visible' => User::hasAccess(1000, 'HR')
                    ];
                    if ($model != null) {
                        $this->menu['issue-card'] = [
                            'label' => ($model->issue_card) ? Yii::t('app', 'Card Not Issued') : Yii::t('app', 'Issue Card'),
                            'title' => ($model->issue_card) ? Yii::t('app', 'Card Not Issued') : Yii::t('app', 'Issue Card'),
                            'url' => [
                                'issue-card',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRankGreaterThan(9000)
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = AccessCard::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }
}
