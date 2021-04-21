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
namespace app\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\models\User;
use app\modules\pms\models\Project;
use Yii;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use app\modules\finance\models\Vendor;
use app\modules\helpdesk\models\Ticket;

class SearchController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => [
                            'index'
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

    public function actionIndex($q = null)
    {
        if (is_numeric($q)) {
            if (($model = Project::findOne($q)) !== null) {
                return $this->redirect($model->getUrl());
            }
        }
        if (preg_match('/(.*)-(\d+)/i', $q, $matches)) {
            if ($matches[2] != null && is_numeric($matches[2])) {
                $searchModel = $matches[1];
                $id = $matches[2];

                if ($searchModel == 'Project') {
                    if (($model = Project::findOne($id)) !== null) {
                        return $this->redirect($model->getUrl());
                    }
                }

                if ($searchModel == 'Task') {
                    if (($model = Task::findOne($id)) !== null) {
                        return $this->redirect($model->getUrl());
                    }
                }

                if ($searchModel == 'TR') {
                    if (($model = Request::findOne($id)) !== null) {
                        return $this->redirect($model->getUrl());
                    }
                }

                if ($searchModel == 'User') {
                    if (($model = User::findOne($id)) !== null) {
                        return $this->redirect($model->getUrl());
                    }
                }
                if ($searchModel == 'Ticket') {
                    if (($model = Ticket::findOne($id)) !== null) {
                        return $this->redirect($model->getUrl());
                    }
                }
                if ($searchModel == 'vendor') {
                    if (($model = Vendor::findOne($id)) !== null) {
                        return $this->redirect($model->getUrl());
                    }
                }
            }
        }
        // $this->layout = 'main';
        $models = [

            'app\models\User' => [
                'full_name'
            ],
            'app\modules\company\models\Company' => [
                'title',
                'legal_name'
            ],
            'app\modules\pms\models\Client' => [
                'name',
                'country'
            ],
            'app\modules\pms\models\Project' => [
                'title',
                'description'
            ],
            'app\modules\pms\models\Task' => [
                'title',
                'description'
            ],
            // 'app\modules\pms\models\ClientFeedback' => [
            // 'content',
            // ],
            'app\modules\qa\models\Issue' => [
                'title',
                'description'
            ],
            'app\modules\qa\models\Request' => [
                'title',
                'description'
            ],

            'app\modules\helpdesk\models\Ticket' => [
                'title',
                'description'
            ],
            'app\modules\helpdesk\models\Permission' => [
                'title',
                'description'
            ],

            'app\modules\pms\models\Milestone' => [
                'title',
                'description'
            ],
            // 'app\modules\pms\models\Invoice' => [
            // 'title',
            // 'description'
            // ],
            'app\models\Department' => [
                'title',
            ],
            // 'app\modules\skill\models\Type' => [
            // 'title',
            // 'description'
            // ],
            'app\modules\skill\models\Skill' => [
                'title',
            ],
            'app\modules\training\models\Session' => [
                'title',
                'agenda'
            ],
            Vendor::class => [
                'full_name',
                'contact_no',
                'email'
            ]
            // 'app\modules\employee\models\Designation',
            // 'app\modules\employee\models\Profile',
            // 'app\modules\employee\models\Address',
            // 'app\modules\employee\models\Attributes',
            // 'app\modules\employee\models\AwardType',
            // 'app\modules\employee\models\Award',
            // 'app\modules\employee\models\Bank',
            // 'app\modules\employee\models\Document',
            // 'app\modules\employee\models\Education',
            // 'app\modules\employee\models\Family',
            // 'app\modules\employee\models\Fitness',
            // 'app\modules\employee\models\HealthCard',
            // 'app\modules\employee\models\Identity',
            // 'app\modules\employee\models\Reference',
            // 'app\modules\employee\models\Relieve',
            // 'app\modules\employee\models\Warning',
            // 'app\modules\employee\models\WorkHistory',
            // 'app\modules\employee\models\Skill',
        ];
        $items = [];
        foreach ($models as $model => $attributes) {
            $query = $model::find();

            $getParams = [];
            $formKey = StringHelper::basename($model);

            foreach ($attributes as $attribute) {
                $query->orFilterWhere([
                    'like',
                    $attribute,
                    $q
                ]);
                $getParams[$formKey . '[' . $attribute . ']'] = $q;

                $count = $query->count();
                if ($count > 0) {
                    $getParams = [];
                    $getParams[$formKey . '[' . $attribute . ']'] = $q;
                    $item = [];
                    $item['title'] = $model::label(2) . ' [ ' . $attribute . ' ] [ ' . $count . ' ]';
                    $item['url'] = (new $model())->getUrl('index', $getParams);
                    $item['$count'] = $count;
                    $items[] = $item;
                }
            }
        }

        return $this->render('index', [
            'q' => $q,
            'items' => $items
        ]);
    }

    public function actionContact()
    {
        return $this->render('contact');
    }

    public function actionAbout()
    {
        $this->layout = 'guest-main';
        return $this->render('about');
    }

    public function actionFeatures()
    {
        $this->layout = 'guest-main';
        return $this->render('features');
    }

    public function actionPricing()
    {
        $this->layout = 'guest-main';
        return $this->render('pricing');
    }

    public function actionPrivacy()
    {
        $this->layout = 'guest-main';
        return $this->render('privacy');
    }

    public function actionTerms()
    {
        $this->layout = 'guest-main';
        return $this->render('terms');
    }

    protected function updateMenuItems($model = null)
    {
        // create static model if model is null
        switch ($this->action->id) {
            case 'add':
                {
                    $this->menu['index'] = array(
                        'label' => Yii::t('app', 'Manage'),
                        'url' => array(
                            'index'
                        ),
                        'visible' => User::isAdmin()
                    );
                }
                break;
            default:
            case 'view':
                {
                    $this->menu['index'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>Manage',
                        'title' => 'Manage',
                        'url' => array(
                            'index'
                        ),
                        'visible' => User::isAdmin()
                    );

                    if ($model != null)
                        $this->menu['update'] = array(
                            'label' => Yii::t('app', 'Update'),
                            'url' => array(
                                'update',
                                'id' => $model->id
                            ),
                            'visible' => ! User::isAdmin()
                        );
                }
                break;
        }
    }
}
