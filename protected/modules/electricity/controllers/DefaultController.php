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
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\electricity\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\modules\electricity\models\Meter;
use app\modules\electricity\models\Reading;
use app\modules\electricity\models\SettingsForm;

/**
 * Default controller for the `electricity` module
 */
class DefaultController extends TController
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
                            'index',
                            'settings'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors',
                            'HR',
                            'Finance'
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
        $meters = Meter::find()->with('readings')->all();

        $dailyCurrent = [];
        $dailyPrevious = [];
        $monthlyCurrent = [];
        $monthlyPrevious = [];

        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $currMonth = date('m');
        $currYear = date('Y');

        $prevMonth = date('m', strtotime('-1 month'));
        $prevYear = date('Y', strtotime('-1 month'));

        foreach ($meters as $meter) {
            $dailyCurrent[$meter->meter_number] = $meter->getDailyConsumption($today);
            $dailyPrevious[$meter->meter_number] = $meter->getDailyConsumption($yesterday);

            $monthlyCurrent[$meter->meter_number] = $meter->getMonthlyConsumption($currMonth, $currYear);
            $monthlyPrevious[$meter->meter_number] = $meter->getMonthlyConsumption($prevMonth, $prevYear);
        }

        return $this->render('index', [
            'meters' => $meters,
            'dailyCurrent' => $dailyCurrent,
            'dailyPrevious' => $dailyPrevious,
            'monthlyCurrent' => $monthlyCurrent,
            'monthlyPrevious' => $monthlyPrevious
        ]);
    }

    public function actionSettings()
    {
        $model = new SettingsForm();

        if ($model->load(\Yii::$app->request->post())) {
            if ($model->validate() && $model->save()) {

                return $this->redirect([
                    'settings'
                ]);
            }
        }
        return $this->render('settings', [

            'model' => $model
        ]);
    }
}
