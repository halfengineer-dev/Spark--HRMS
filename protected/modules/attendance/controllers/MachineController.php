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
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\components\helpers\TipHelper;
use app\models\User;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Machine;
use app\modules\attendance\models\search\Machine as MachineSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * MachineController implements the CRUD actions for Machine model.
 */
class MachineController extends TController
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
                            'clone',
                            'ajax',
                            'mass'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors',
                            'HR'
                        ]
                    ],
                    [
                        'actions' => [
                            'display',
                            'display-all',
                            'last-event',
                            'welcome'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return TipHelper::checkIfClientIpIsTrusted();
                        }
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Machine models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new MachineSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Machine model.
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
     * Creates a new Machine model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd(/* $id*/)
    {
        $model = new Machine();
        $model->loadDefaultValues();
        $model->state_id = Machine::STATE_ACTIVE;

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
     * Updates an existing Machine model.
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
     * Clone an existing Machine model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Machine();
        $model->loadDefaultValues();
        $model->state_id = Machine::STATE_ACTIVE;

        $model->title = $old->title;

        $model->gate_no = $old->gate_no;

        $model->company_id = $old->company_id;

        $model->ip_address = $old->ip_address;

        $model->message = $old->message;

        $model->unique_id = $old->unique_id;

        $model->type_id = $old->type_id;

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
     * Deletes an existing Machine model.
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
     * Truncate an existing Machine model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Machine::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Machine::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Machine Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionDisplay($id)
    {
        $machine = $this->findModel($id, false);

        $this->layout = 'guest-meal';

        $last_event = Event::find()->where([
            'machine_event_id' => $machine->id
        ])
            ->orderBy('id DESC')
            ->limit(1)
            ->one();

        if ($last_event == null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        $last_out = $last_event->getEventTypeOff();
        return $this->render('display', [
            'last_event' => $last_event,
            'last_out' => $last_out
        ]);
    }

    public function actionDisplayAll()
    {
        $this->layout = 'guest-meal';

        $query = Machine::findActive();

        $events = [];
        foreach ($query->each() as $machine) {
            $events[] = $machine->getEventId();
        }

        $last_event = Event::find()->orderBy('id DESC')
            ->limit(1)
            ->one();

        if ($last_event == null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        $last_out = $last_event->getEventTypeOff();

        return $this->render('display-all', [
            'last_event' => $last_event,
            'last_out' => $last_out,
            'events' => $events
        ]);
    }

    public function actionWelcome($uid = null, $id = null)
    {
        $this->layout = 'guest-meal';

        if ($id == null) {

            if ($uid == null) {
                throw new NotFoundHttpException('Device not found');
            }

            $gate = Machine::findActive()->cache()
                ->andWhere([
                'unique_id' => $uid
            ])
                ->one();

            if (empty($gate)) {
                if (YII_ENV == 'dev') {
                    // testing perpose only
                    $gate = Machine::findActive()->one();
                } else {
                    throw new NotFoundHttpException('Gate doesnt exists');
                }
            }
        } else {

            $gate = $this->findModel($id, false);
        }

        return $this->render('welcome', [
            'model' => $gate
        ]);
    }

    /**
     * Displays a Update Type of single Machine model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionToggle($id)
    {
        $model = $this->findModel($id);

        $model->type_id = ($model->type_id) ? Machine::TYPE_OFF : Machine::TYPE_ON;

        $model->updateAttributes([
            'type_id'
        ]);

        $this->redirect($model->getUrl());
    }

    /**
     * This action for Lock and unlock the door of all machines
     *
     * @return \yii\web\Response
     */
    public function actionMachineToggle()
    {
        $this->layout = 'guest-meal';
        $machine = Machine::find()->one();

        if ($machine->type_id == Machine::TYPE_OFF) {
            $machine = Machine::updateAll([
                'type_id' => Machine::TYPE_ON
            ]);

            \Yii::$app->session->setFlash('success', 'All machines are on !');
        } elseif ($machine->type_id == Machine::TYPE_ON) {
            $machine = Machine::updateAll([
                'type_id' => Machine::TYPE_OFF
            ]);

            \Yii::$app->session->setFlash('success', 'All machines are off !');
        }

        return $this->redirect([
            'index'
        ]);
    }

    public function actionLastEvent($id, $event_id = null)
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        Yii::debug(' $event_id =' . $event_id);
        if ($event_id == null) {
            Yii::debug('event_id  is null');
            return $response;
        }

        $last_event_id = Yii::$app->cache->get('Last_event' . $id);
        Yii::debug(' $last_event_id =' . $last_event_id);
        if ($event_id == $last_event_id) {
            Yii::debug('$event_id == $last_event_id  is null');
            $response['status'] = 'OK';
            return $response;
        }

        $last_event = Event::find()->where([
            'machine_event_id' => $id
        ])
            ->orderBy('id DESC')
            ->one();
        if ($last_event) {

            Yii::debug('$last_event=' . $last_event->id);
            Yii::$app->cache->set('Last_event' . $id, $last_event->id);

            if ($last_event->id == $event_id) {
                $response['status'] = 'OK';
            }
        }
        return $response;
    }

    /**
     * Finds the Machine model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Machine the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Machine::findOne($id)) !== null) {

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
                        $this->menu['display'] = array(
                            'label' => 'Last Event',
                            'title' => Yii::t('app', 'Display'),
                            'url' => $model->getUrl('display')
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone')
                            // 'visible' => User::isAdmin ()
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Machine::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }
}
