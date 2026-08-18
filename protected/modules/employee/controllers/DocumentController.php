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
use app\modules\employee\models\Document;
use app\modules\employee\models\Profile;
use app\modules\employee\models\search\Document as DocumentSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\review\models\Goal;
use app\components\TRichTextEditor;
use app\modules\employee\models\search\Template;

/**
 * DocumentController implements the CRUD actions for Document model.
 */
class DocumentController extends TController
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
                            'export-pdf',
                            'export-document',
                            'select'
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
     * Lists all Document models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DocumentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Document model.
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
     * Lists all Template models.
     *
     * @return mixed
     */
    public function actionSelect($id, $t = null)
    {
        if ($t != null) {
            return $this->redirect([
                'add',
                'id' => $id,
                't' => $t
            ]);
        }
        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
        }
        if (! isset($employee)) {
            throw new NotFoundHttpException('The requested employee does not exist.');
        }
        if (! $employee->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }

        $searchModel = new Template();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'r.state_id' => Template::STATE_ACTIVE
        ]);
        $dataProvider->query->andFilterWhere([
            'r.company_id' => $employee->company_id
        ]);
        $this->updateMenuItems();
        return $this->render('select', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'employee' => $employee
        ]);
    }

    /**
     * Creates a new Document model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id, $t = null)
    {
        if ($t == null) {
            return $this->redirect([
                'select',
                'id' => $id
            ]);
        }
        $model = new Document();
        $model->loadDefaultValues();
        $model->state_id = Document::STATE_ACTIVE;

        if (is_numeric($id)) {
            $employee = Profile::findOne($id);
        }
        if (! isset($employee)) {
            throw new NotFoundHttpException('The requested employee does not exist.');
        }
        if (! $employee->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (is_numeric($t)) {
            $template = Template::findOne($t);
        }
        if (! isset($template)) {
            throw new NotFoundHttpException('The requested template does not exist.');
        }
        $model->employee_id = $employee->id;
        $model->type_id = $t;
        if (! empty($employee->company_id)) {
            $model->company_id = $employee->company_id;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            $model->employee_id = $employee->id;
            if (empty($model->company_id) && ! empty($employee->company_id)) {
                $model->company_id = $employee->company_id;
            }
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        $model->updateContent();
        if ($model->load($post)) {
            $model->employee_id = $employee->id;
            if (empty($model->company_id) && ! empty($employee->company_id)) {
                $model->company_id = $employee->company_id;
            }
            $model->title = $model->type . '-' . $employee->full_name;

            // setting Test in content because content cannot be blank
            $model->content = 'Demo Content';
            if ($model->save()) {
                $model->updateContent();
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
     * Updates an existing Document model.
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
        $model->updateContent();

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

    public function actionExportPdf($id, $html = false)
    {
        $model = $this->findModel($id);

        $employee = $model->employee->user;

        $goal = $employee->getMyReviewGoals()
            ->andWhere([
                'state_id' => Goal::STATE_DEFINED
            ])
            ->orderBy('id DESC')
            ->one();

        $content = TRichTextEditor::print($model->content);

        if ($html) {
            return $content;
        }

        $mpdf = new TPdfWriter([
            'mode' => 'c',
            'format' => 'A4',
            // 'fontsize' => '11',
            'margin_left' => 15,
            'margin_right' => 20,
            'margin_top' => 30,
            'margin_bottom' => 30
        ]);

        $mpdf->WriteHTML($content);
        if (($model->type_id == 30) && $goal) {
            $packageHtml = Yii::$app->view->render('@app/modules/review/views/goal/export-pdf', [
                'goal' => $goal
            ]);

            $mpdf->AddPage();
            $mpdf->WriteHTML($packageHtml);
        }
        $mpdf->Output($model . '.pdf', 'D');
        exit();
    }

    public function actionExportDocument($id)
    {
        $model = $this->findModel($id);
        $content = TRichTextEditor::print($model->content);

        $path = \Yii::getAlias('@runtime') . '/' . str_replace(' ', '_', $model) . ".odt";
        if (is_file($path)) {
            unlink($path);
        }

        file_put_contents($path, $content);
        return \yii::$app->response->sendFile($path);
    }

    /**
     * Clone an existing Document model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Document();
        $model->loadDefaultValues();
        $model->state_id = Document::STATE_ACTIVE;

        $model->title = $old->title;

        $model->content = $old->content;

        $model->type_id = $old->type_id;
        $model->employee_id = $old->employee_id;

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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = Document::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Deletes an existing Document model.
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
     * Truncate an existing Document model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Document::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Document::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Document Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Document model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Document the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Document::findOne($id)) !== null) {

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

            case 'add': {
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
            case 'index': {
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
            case 'update': {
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
            case 'clone': {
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
            case 'view': {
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
                        $this->menu['export-document'] = [
                            'label' => '<span class="fa fa-file-pdf-o">Document</span>',
                            'title' => Yii::t('app', 'Download Document'),
                            'url' => [
                                'export-document',
                                'id' => $model->id
                            ],
                            'visible' => User::hasAccess(1000, 'HR')
                        ];
                        $this->menu['clone'] = array(
                            'label' => '<i class="fa fa-clone"></i>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ],
                            'visible' => User::hasAccess(1000, 'HR')
                        );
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
