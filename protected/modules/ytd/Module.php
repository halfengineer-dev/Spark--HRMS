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
namespace app\modules\ytd;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * ytd module definition class
 */
class Module extends TModule
{

    const NAME = 'ytd';

    public $controllerNamespace = 'app\modules\ytd\controllers';

    // public $defaultRoute = 'ytd';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'YTD'), '#', 'key ', ((User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000)), [
            TController::addMenu(\Yii::t('app', 'Home'), '//ytd', 'lock', ((User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000))),
            TController::addMenu(\Yii::t('app', 'Settings'), '//ytd/setting', 'lock', ((User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000))),
            TController::addMenu(\Yii::t('app', 'Investments'), '//ytd/investment', 'lock', ((User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000))),
            TController::addMenu(\Yii::t('app', 'Taxes'), '//ytd/tax', 'lock', ((User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000)))
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    /*
     * public static function getRules()
     * {
     * return [
     *
     * 'ytd/<id:\d+>/<title>' => 'ytd/post/view',
     * // 'ytd/post/<id:\d+>/<file>' => 'ytd/post/image',
     * //'ytd/category/<id:\d+>/<title>' => 'ytd/category/type'
     *
     * ];
     * }
     */
}
