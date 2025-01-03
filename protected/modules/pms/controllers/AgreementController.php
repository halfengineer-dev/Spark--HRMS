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

use app\components\TActiveForm;
use app\components\TController;
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\pms\models\Agreement;
use app\modules\pms\models\Project;
use app\modules\pms\models\Template;
use app\modules\pms\models\search\Agreement as AgreementSearch;
use Yii;
use yii\helpers\Html;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\components\TRichTextEditor;

/**
 * AgreementController implements the CRUD actions for Agreement model.
 */
class AgreementController extends TController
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
                            'add-ep',
                            'add-sla',
                            'add-cr',
                            'view',
                            'update',
                            'pdf',
                            'pdf-watermark',
                            'ajax',
                            'refresh',
                            'select'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=9000'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Agreement models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new AgreementSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if (is_null($project)) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $searchModel->project_id = $project->id;
            $params['Agreement']['project_id'] = $project->id;
        }

        $dataProvider = $searchModel->search($params);

        $this->updateMenuItems($searchModel);

        if (\yii::$app->request->isAjax && $id != null) {
            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'menu' => $this->menu['add']
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Agreement model.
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
     * Creates a new Agreement model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Agreement();
        $model->loadDefaultValues();
        $model->state_id = Agreement::STATE_INACTIVE;

        if (is_numeric($id)) {
            $project = Project::findOne($id);

            $model->title = Html::encode($project->title) . '_' . date('Y-m-d');
            if (! $project) {

                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isActive()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $model->project_id = $id;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'project_id' => Project::class
        ]);
        $post = \yii::$app->request->post();

        if ($model->load($post)) {
            $t = Template::findActive()->andWhere([
                'type_id' => $model->type_id
            ])->one();
            if ($t == null) {
                return $this->redirect([
                    'template/add',
                    'type' => $model->type_id
                ]);
            }
            $model->type_id = $t->id;
            if ($model->content == null) {
                $model->content = $model->updateContent($model->type);
            }
            if ($model->save()) {

                return $this->redirect([
                    'select',
                    'id' => $model->id,
                    'type' => $t->type_id
                ]);
            }
        }

        $this->updateMenuItems();
        return $this->render('type-select', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Agreement model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAddSla($id)
    {
        $model = new Agreement();

        $model->loadDefaultValues();
        $model->state_id = Agreement::STATE_INACTIVE;
        $model->type_id = 1;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if (! $project) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isActive()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $model->project_id = $id;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'project_id' => Project::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->title = Html::encode($project->title) . '_SLA';

            if ($model->content == null) {
                $model->content = $this->previewSla($model);
            }
            if ($model->save()) {
                return $this->redirect($model->getUrl('update'));
            }
        }
        $this->updateMenuItems();
        return $this->render('add-sla', [
            'model' => $model
        ]);
    }

    public function actionAddEp($id)
    {
        $model = new Agreement();

        $model->loadDefaultValues();
        $model->state_id = Agreement::STATE_INACTIVE;
        $model->type_id = 1;

        if (is_numeric($id)) {
            $project = Project::findOne($id);

            if (! $project) {

                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isActive()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $model->project_id = $id;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'project_id' => Project::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {

            $model->title = Html::encode($project->title) . '_' . date('Y-m-d');

            if ($model->content == null) {
                $model->content = $this->previewEp($model);
            }
            if ($model->save()) {
                return $this->redirect($model->getUrl('update'));
            }
        }
        $this->updateMenuItems();
        return $this->render('add-ep', [
            'model' => $model
        ]);
    }

    public function actionAddCr($id)
    {
        $model = new Agreement();

        $model->loadDefaultValues();
        $model->state_id = Agreement::STATE_INACTIVE;
        $model->type_id = 1;

        if (is_numeric($id)) {
            $project = Project::findOne($id);

            if (! $project) {

                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isActive()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $model->project_id = $id;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'project_id' => Project::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        $template = Template::findActive()->andWhere([
            'title' => 'Hand Over'
        ])->one();
        if ($model->load($post)) {

            $model->title = Html::encode($project->title) . '_' . date('Y-m-d');

            if ($model->content == null) {

                if ($template) {
                    $model->content = $model->updateContent($template);
                }
            }
            if ($model->save()) {
                return $this->redirect($model->getUrl('update'));
            }
        }
        $this->updateMenuItems();
        return $this->render('add-ep', [
            'model' => $model
        ]);
    }

    public function previewSla($model)
    {
        $project = $model->project;
        $client = $project->client;
        $milestones = $project->getMilestones()->all();
        $tasks = $project->getTasks()->all();
        $data = [
            'project' => $project,
            'client' => $client,
            'milestones' => $milestones,
            'tasks' => $tasks,
            'model' => $model
        ];
        return $this->renderPartial('template_sla', $data);
    }

    public function previewEp($model)
    {
        $project = $model->project;
        $client = $project->client;
        $milestones = $project->getMilestones()->all();
        $tasks = $project->getTasks()->all();
        $team = $project->getTeams();
        $platforms = $project->getProjectPlatforms();
        $data = [
            'project' => $project,
            'client' => $client,
            'tasks' => $tasks,
            'team' => $team,
            'platforms' => $platforms,
            'milestones' => $milestones,
            'model' => $model
        ];
        return $this->renderPartial('template_ep', $data);
    }

    public function actionPdf($id)
    {
        $model = $this->findModel($id);
        $mpdf = new TPdfWriter();
        $mpdf->WriteHTML(TRichTextEditor::print($model->getContentForPDF()));
        $mpdf->Output($model . '.pdf', 'D');
        exit();
    }

    public function actionPdfWatermark($id)
    {
        $model = $this->findModel($id);
        $mpdf = new TPdfWriter();
        $company = $model->project->company;
        $mpdf->enableImageWaterMark($company->getImageUrl());
        $mpdf->WriteHTML(TRichTextEditor::print($model->getContentForPDF()));
        $mpdf->Output($model . '.pdf', 'D');
        exit();
    }

    /**
     * Updates an existing Agreement model.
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
        return $this->render('content', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Agreement model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionSelect($id, $type, $t = null)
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
        if ($t) {
            $template = Template::findOne($t);
            $model->content = $model->updateContent($template);
        }
        $this->updateMenuItems($model);
        return $this->render('select', [
            'model' => $model,
            'type' => $type
        ]);
    }

    /**
     * Deletes an existing Agreement model.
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
     * Truncate an existing Agreement model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Agreement::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Agreement::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Agreement Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Agreement model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Agreement the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Agreement::findOne($id)) !== null) {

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

                    if (isset($model->project_id)) {
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>',
                            'title' => Yii::t('app', 'Add'),
                            'url' => [
                                'add',
                                'id' => $model->project_id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                    }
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
                        $this->menu['pdf'] = array(
                            'label' => '<span class="glyphicon glyphicon-download">Pdf</span>',
                            'title' => Yii::t('app', 'Pdf'),
                            'url' => [
                                'pdf',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['pdf-watermark'] = array(
                            'label' => '<span class="glyphicon glyphicon-download">Pdf (Watermark)</span>',
                            'title' => Yii::t('app', 'Pdf With Watermark'),
                            'url' => [
                                'pdf-watermark',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['refresh'] = [
                            'label' => '<span class="glyphicon glyphicon-refresh"></span> Refresh',
                            'title' => Yii::t('app', 'Refresh'),
                            'url' => [
                                'refresh',
                                'id' => $model->id
                            ]

                            // 'visible' => User::isAdmin ()
                        ];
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Agreement::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    public function actionRefresh($id)
    {
        $model = $this->findModel($id);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl('update'));
        }
        $this->updateMenuItems();
        return $this->render('add-ep', [
            'model' => $model
        ]);
    }
}
