<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use Mpdf\Mpdf;
use app\components\TActiveForm;
use app\components\TController;
use app\models\ProjectInvoice;
use app\models\User;
use app\models\search\ProjectInvoice as ProjectInvoiceSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\helpers\HtmlPurifier;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * ProjectInvoiceController implements the CRUD actions for ProjectInvoice model.
 */
class ProjectInvoiceController extends TController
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
                            // 'add',
                            'view',
                            'update',
                            'ajax',
                            'mass',
                            'export-pdf',
                            'print',
                            'invoice'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isUser();
                        }
                    ]
                ]
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::className(),
                'actions' => [
                    'delete' => [
                        'post'
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all ProjectInvoice models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProjectInvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single ProjectInvoice model.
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
     * Creates a new ProjectInvoice model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    /*
     * public function actionAdd()
     * {
     * $model = new ProjectInvoice();
     * $model->loadDefaultValues();
     * if (! empty($id)) {
     * $model->project_id = $id;
     * $milestone = ProjectMilestone::find()->where([
     * 'project_id' => $id
     * ])->one();
     * if (! empty($milestone))
     * $model->currency_id = $milestone->currency_id;
     * }
     *
     * $model->state_id = ProjectInvoice::STATE_DRAFT;
     *
     * $post = \yii::$app->request->post();
     * if (\yii::$app->request->isAjax && $model->load($post)) {
     * \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
     * return TActiveForm::validate($model);
     * }
     * if ($model->load($post) && $model->save()) {
     * return $this->redirect([
     * 'view',
     * 'id' => $model->id
     * ]);
     * }
     * $this->updateMenuItems();
     * return $this->render('add', [
     * 'model' => $model
     * ]);
     * }
     */
    
    /**
     * Updates an existing ProjectInvoice model.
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
            return $this->redirect([
                'view',
                'id' => $model->id
            ]);
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing ProjectInvoice model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        $model->delete();
        return $this->redirect([
            'index'
        ]);
    }

    public function actionPrint($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        
        $mpdf = new Mpdf();
        
        $a = $mpdf->WriteHTML($this->renderPartial('view', [
            'model' => $model
        ]));
        $fileName = 'Export-' . time() . '.pdf';
        $mpdf->Output($fileName, 'I');
        
        return $this->render('view', [
            'model' => $model,
            'id' => $model->id
        ]);
    }

    public function actionInvoice($id)
    {
        $model = $this->findModel($id, false);
        
        $this->updateMenuItems($model);
        
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Finds the ProjectInvoice model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return ProjectInvoice the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = ProjectInvoice::findOne($id)) !== null) {
            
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
            
            case 'update':
                {
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isAdmin()
                    );
                }
                break;
            default:
            case 'view':
                {
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isAdmin()
                    );
                    
                    if ($model != null) {
                        $this->menu['pdf'] = array(
                            'label' => '<span class="fa fa-file-pdf-o">Pdf</span>',
                            'title' => Yii::t('app', 'pdf'),
                            'url' => [
                                'export-pdf',
                                'id' => $model->id
                            
                            ],
                            'visible' => $model->isAllowed()
                        );
                        $this->menu['update'] = array(
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => [
                                'update',
                                'id' => $model->id
                            ],
                            'visible' => $model->isAllowed()
                        );
                        $this->menu['delete'] = array(
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => [
                                'delete',
                                'id' => $model->id
                            ],
                            'visible' => User::isAdmin()
                        );
                        $this->menu['print'] = array(
                            'label' => '<span class="glyphicon glyphicon-print"></span>',
                            'title' => Yii::t('app', 'Print'),
                            'url' => [
                                'print',
                                'id' => $model->id
                            ],
                            'visible' => $model->isAllowed()
                        );
                    }
                }
        }
    }

    public function actionExportPdf($id)
    {
        $model = $this->findModel($id);
        
        $content = HtmlPurifier::process($model);
        
        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => Yii::getAlias("@runtime")
        ]);
        $mpdf->WriteHTML($content);
        $mpdf->Output($model . '.pdf', 'D');
    }
}
