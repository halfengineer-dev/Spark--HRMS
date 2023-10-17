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
use app\models\User;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Warning;
use app\modules\employee\models\search\Warning as WarningSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\employee\models\Template;

/**
 * WarningController implements the CRUD actions for Warning model.
 */
class WarningController extends TController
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
                            'update',
                            'ajax',
                            'view',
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

    /**
     * Lists all Warning models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new WarningSearch();
        $params = Yii::$app->request->queryParams;
        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
            if (is_null($employee)) {
                throw new NotFoundHttpException('The requested employee does not exist.');
            }
            $searchModel->employee_id = $employee->id;
            $params['Warning']['employee_id'] = $employee->id;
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

    /**
     * Displays a single Warning model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $user_id = \Yii::$app->user->id;
        $ip = \Yii::$app->request->getUserIP();
        $content = 'Warning Access : User id : {user_id} IP : {ip}';
        $msg = str_replace([
            '{user_id}',
            '{ip}'
        ], [
            $user_id,
            $ip
        ], $content);
        
        $model->updateHistory($msg);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Warning model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id, $t = null)
    {
        $model = new Warning();
        $model->loadDefaultValues();
        $model->state_id = Warning::STATE_ACTIVE;
        $model->end_date = date('Y-m-d H:i:s', strtotime("+1 day"));

        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
        }
        if (! isset($employee)) {
            throw new NotFoundHttpException('The requested employee does not exist.');
        }
        if (! $employee->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        $model->title = 'Warning -' . $employee->full_name;
        $model->employee_id = $employee->id;

        if ($t != null) {
            $t = Template::findOne($t);
            $model->type_id = $t->id;
            $model->content = $model->updateTemplateContent($t->id);
        }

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

            $model->updateContent();

            if ($model->save()) {
                $model->updateAttributes([
                    'content'
                ]);
                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
            } else {
                \Yii::$app->getSession()->setFlash('error', "Error !!" . $model->getErrorsString());
            }
            return $this->redirect($employee->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Warning model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id, $t = null)
    {
        $model = $this->findModel($id);

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($t != null) {
            $t = Template::findOne($t);
            $model->type_id = $t->id;
            $model->content = $model->updateTemplateContent($t->id);
        }

        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->employee->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    public function actionExportPdf($id)
    {
        $model = $this->findModel($id);
        $content = $model->content;

        $mpdf = new TPdfWriter([
            'mode' => 'c',
            'format' => 'A4',
            'fontsize' => '11',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10
        ]);

        $mpdf->WriteHTML($content);
        $mpdf->Output($model . '.pdf', 'D');
    }

    /**
     * Deletes an existing Warning model.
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
     * Truncate an existing Warning model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Warning::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Warning::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Warning Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Warning model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Warning the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Warning::findOne($id)) !== null) {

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
                        $this->menu['export-pdf'] = [
                            'label' => '<span class="fa fa-file-pdf-o">Pdf</span>',
                            'title' => Yii::t('app', 'pdf'),
                            'url' => [
                                'export-pdf',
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
