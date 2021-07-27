<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\meal\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\modules\meal\models\Record;

/**
 * Default controller for the `meal` module
 */
class DefaultController extends TController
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
                            'index'
                        ],
                        'allow' => true,
                        'groups' => [
                            'IT',
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'machine'
                        ],
                        'allow' => true,
                        'roles' => [
                            '*',
                            '?',
                            '@'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Renders the index view for the module
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Renders view page for meal dashboard
     *
     * @return string
     */
    public function actionMachine($id = null)
    {
        $this->layout = 'guest-meal';
        if ($id) {
            $record = Record::findOne($id);
            if ($record) {
                if ($record->state_id == Record::STATE_INACTIVE) {
                    return $this->render('meal-coming', [
                        'model' => $record
                    ]);
                } else if ($record->state_id == Record::STATE_ACTIVE) {
                    return $this->render('machine', [
                        'model' => $record
                    ]);
                }
            }
        }
        return $this->render('machine');
    }
}
