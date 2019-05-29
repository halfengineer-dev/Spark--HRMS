<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use app\base\TDefaultData;
use app\components\TController;
use app\models\User;
use app\components\filters\AccessControl;

class DashboardController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => [
                            'it',
                            'hr',
                            'bde'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                        return User::isAdmin();
                        }
                        ],
                    [
                        'actions' => [
                            'index',
                            'welcome',
                            'default-data'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isUser();
                        }
                    ]
                
                ]
            ]
        ];
    }

    public function actionWelcome()
    {
        return $this->render('welcome', [
            'user' => \Yii::$app->user->identity
        ]);
    }

    public function actionIndex()
    {
        $this->updateMenuItems();
        
        return $this->render('index');
    }

    public function actionDefaultData()
    {
        TDefaultData::data();
        $msg = 'Done !! Add Data for platform , project role,project type and Skill type';
        \Yii::$app->session->setFlash('success', 'Done !!!');
        return $this->redirect(\Yii::$app->request->referrer);
    }
    public function actionIt() 
    {      
        return $this->render ('itindex');
    }
    public function actionHr()
    {
        return $this->render ('hrindex');
    }
    public function actionBde()
    {
        return $this->render ('bdeindex');
    }
}
