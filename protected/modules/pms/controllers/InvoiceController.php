<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\controllers;

use Mpdf\Mpdf;
use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\finance\models\Currency;
use app\modules\pms\models\Client;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Project;
use app\modules\pms\models\search\Invoice as InvoiceSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\helpers\HtmlPurifier;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * InvoiceController implements the CRUD actions for Invoice model.
 */
class InvoiceController extends TController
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
                            'add',
                            'view',
                            'update',
                            'clone',
                            // 'delete',
                            'ajax',
                            'mass',
                            'print'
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
     * Lists all Invoice models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new InvoiceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Invoice model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $output = $this->Preview($id, true);
        return $this->render('view', [
            'model' => $model,
            'output' => $output
        ]);
    }

    public function Preview($id = null, $ret = false)
    {
        $model = $this->findModel($id);
        $project = $model->project;
        
        $data = array(
            'model' => $model
        );
        $output = $this->renderPartial('template', $data, true);
        
        if ($ret)
            return $output;
    }

    /**
     * Creates a new Invoice model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Invoice();
        $model->loadDefaultValues();
        $model->state_id = Invoice::STATE_DRAFT;
        
        if (is_numeric($id)) {
            $user = Project::findOne($id);
            if ($user == null) {
                throw new NotFoundHttpException('The requested Project does not exist.');
            }
            
            $model->project_id = $id;
        }
        
        $model->checkRelatedData([
            'created_by_id' => User::class,
            'currency_type_id' => Currency::class,
            'project_id' => Project::class,
            'client_id' => Client::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            $sub = 'New Invoice';
            $content = 'A New Invoice has been created';
            $model->project->sendMailToTeam($sub, $content);
            
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Invoice model.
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
     * Clone an existing Invoice model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);
        
        $model = new Invoice();
        $model->loadDefaultValues();
        $model->state_id = Invoice::STATE_DRAFT;
        
        
        //$model->id  = $old->id;
        
        $model->amount  = $old->amount;
        
        $model->currency_type_id  = $old->currency_type_id;
        
        $model->gst  = $old->gst;
        
        $model->invoiced_on  = $old->invoiced_on;
        
        $model->paid_on  = $old->paid_on;
        
        $model->type_id  = $old->type_id;
        //$model->state_id  = $old->state_id
        $model->state_id  = $old->state_id;
        
        $model->description  = $old->description;
        
        $model->project_id  = $old->project_id;
        
        $model->milestone_id  = $old->milestone_id;
        
        $model->client_id  = $old->client_id;
        
        $model->company_id  = $old->company_id;
        //$model->created_on  = $old->created_on
        $model->created_on  = $old->created_on;
        //$model->created_by_id  = $old->created_by_id
        $model->created_by_id  = $old->created_by_id;
        
        $post = \yii::$app->request->post ();
        if (\yii::$app->request->isAjax && $model->load ( $post )) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate ( $model );
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model,
        ]);
        
    }
    /**
     * Deletes an existing Invoice model.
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

    public function actionPrint($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        
        $mpdf = new Mpdf();
        
        $a = $mpdf->WriteHTML($this->renderPartial('template', [
            'model' => $model
        ]));
        $fileName = 'Export-' . time() . '.pdf';
        $mpdf->Output($fileName, 'D');
        
        return $this->render('view', [
            'model' => $model,
            'id' => $model->id
        ]);
    }

    /**
     * Truncate an existing Invoice model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Invoice::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Invoice::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Invoice Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Invoice model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Invoice the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Invoice::findOne($id)) !== null) {
            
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
            case 'clone':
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
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['print'] = [
                            'label' => '<span class="glyphicon glyphicon-print"></span>',
                            'title' => Yii::t('app', 'Print'),
                            'url' => $model->getUrl('print')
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
