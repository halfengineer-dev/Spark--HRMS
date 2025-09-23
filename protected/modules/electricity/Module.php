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
        return TController::addMenu(\Yii::t('app', 'Electricities'), '#', 'plug ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//electricity', 'home', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Charges'), '//electricity/charges', 'bolt', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Meters'), '//electricity/meter', 'tachometer-alt', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Reading'), '//electricity/reading', 'book-reader', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Settings'), '//electricity/default/settings', 'cogs', Module::isAdmin())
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
