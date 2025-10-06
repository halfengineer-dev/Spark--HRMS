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
namespace app\modules\electricity;

use app\components\TController;
use app\components\TModule;
use app\models\User;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;

/**
 * electricity module definition class
 */
class Module extends TModule
{

    const NAME = 'electricity';

    public $controllerNamespace = 'app\modules\electricity\controllers';

    // public $defaultRoute = 'electricity';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Electricity'), '#', 'plug', (User::hasDepartment("HR") || User::hasDepartment("Finance")), [
            TController::addMenu(\Yii::t('app', 'Home'), '//electricity', 'home', (User::hasDepartment("HR") || User::hasDepartment("Finance"))),
            TController::addMenu(\Yii::t('app', 'Meters'), '//electricity/meter', 'tachometer', (User::hasDepartment("HR") || User::hasDepartment("Finance"))),
            TController::addMenu(\Yii::t('app', 'Charges'), '//electricity/charges', 'bolt', (User::hasDepartment("HR") || User::hasDepartment("Finance"))),
            TController::addMenu(\Yii::t('app', 'Readings'), '//electricity/reading', 'book-reader', (User::hasDepartment("HR") || User::hasDepartment("Finance"))),
            TController::addMenu(\Yii::t('app', 'Settings'), '//electricity/default/settings', 'cogs', (User::hasDepartment("HR") || User::hasDepartment("Finance")))
        ]);
    }

    public static function getRules()
    {
        return [
            'electricity/<id:\d+>/<title>' => 'electricity/post/view',
            'electricity/<action>' => 'electricity/<action>/index',
            'electricity/<action>/view/<id:\d+>' => 'electricity/<action>/view'
        ];
    }
    /*
     * public static function getCronJobs()
     * {
     * return [
     * "* * * * * \t /electricity/test",
     * ];
     * }
     */
}
