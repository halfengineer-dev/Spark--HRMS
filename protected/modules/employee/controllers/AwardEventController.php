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
namespace app\modules\employee\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\employee\models\AwardEvent;
use app\modules\employee\models\search\AwardEvent as AwardEventSearch;
use Yii;
use yii\helpers\Url;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\components\TPdfWriter;

/**
 * AwardEventController implements the CRUD actions for AwardEvent model.
 */
class AwardEventController extends TController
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
                            'delete'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'update',
                            'add',
                            'clone',
                            'download-pdf'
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
                            'ajax',
                            'index',
                            'nominee'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasRankGreaterThan(5000);
                        }
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all AwardEvent models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AwardEventSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if (User::hasRankGreaterThan(5000) && ! User::hasAccess(5000, 'HR')) {
            $dataProvider->query->andWhere([
                'state_id' => AwardEvent::STATE_ACTIVE
            ]);
        }
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionNominee($id)
    {
        $searchModel = new \app\modules\employee\models\search\AwardNominee();
        $params = Yii::$app->request->queryParams;

        $searchModel->event_id = $id;

        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'event_id' => $id
        ]);
        if (! User::hasDepartment('HR')) {
            $dataProvider->query->andWhere([
                'recommended_by_id' => \Yii::$app->user->id
            ]);
        }
        $this->updateMenuItems($searchModel);
        return $this->render('/award-nominee/_ajax-grid', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'menu' => $this->menu['add']
        ]);
    }

    /**
     * Displays a single AwardEvent model.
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
     * Creates a new AwardEvent model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd(/* $id*/)
    {
        $model = new AwardEvent();
        $model->loadDefaultValues();
        $model->state_id = AwardEvent::STATE_INACTIVE;

        /*
         * if (is_numeric($id)) {
         * $post = Post::findOne($id);
         * if ($post == null)
         * {
         * throw new NotFoundHttpException('The requested post does not exist.');
         * }
         * $model->id = $id;
         *
         * }
         */

        $model->checkRelatedData([
            'created_by_id' => User::class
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
     * Updates an existing AwardEvent model.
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
     * Clone an existing AwardEvent model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new AwardEvent();
        $model->loadDefaultValues();
        $model->state_id = AwardEvent::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->date = $old->date;
        $model->type_id = $old->type_id;
        // $model->state_id = $old->state_id;
        // $model->created_on = $old->created_on;
        // $model->created_by_id = $old->created_by_id;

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

    public function actionDownloadPdf($id)
    {
        $model = AwardEvent::findOne($id);

        if ($model->getAwards()) {
            $awards = $model->getAwards();
        } else {
            \Yii::$app->session->setFlash('danger', 'No data found for download!!!');
            return $this->redirect(\Yii::$app->request->referrer);
        }

        $mpdf = new TPdfWriter();
        $mpdf->WriteHTML($this->renderPartial('pdf_sheet', [
            'model' => $model,
            'awards' => $awards
        ]));
        $filename = 'Award List' . $model->date . '.pdf';
        $mpdf->Output($filename, 'D');
        exit();
    }

    /**
     * Deletes an existing AwardEvent model.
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
     * Truncate an existing AwardEvent model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = AwardEvent::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            AwardEvent::truncate();
        }
        \Yii::$app->session->setFlash('success', 'AwardEvent Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the AwardEvent model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return AwardEvent the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = AwardEvent::findOne($id)) !== null) {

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
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to delete these items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'nominee':
                {
                    if (isset($model->event_id)) {
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>',
                            'title' => Yii::t('app', 'Add'),
                            'url' => [
                                'award-nominee/add',
                                'id' => $model->event_id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                    }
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
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
                        $this->menu['award-nominee/add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Nominees',
                            'title' => Yii::t('app', 'Add Nominees'),
                            'url' => Url::toRoute([
                                'award-nominee/add',
                                'id' => $model->id
                            ]),
                            'visible' => ($model->state_id == AwardEvent::STATE_ACTIVE) || (User::hasDepartment('HR') && User::hasRankGreaterThan(5000))
                        ];
                        $this->menu['pdf'] = [
                            'label' => '<span class="glyphicon glyphicon-print"></span>Awards List',
                            'title' => Yii::t('app', 'Pdf'),
                            'url' => $model->getUrl('download-pdf'),
                            'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan('9000')
                        ];
                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone'),
                            'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan('9000')
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan('9000')
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::hasDepartment('HR') || User::hasRankGreaterThan('9000')
                        ];
                    }
                }
        }
    }
}
