<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\company;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * company module definition class
 */
class Module extends TModule
{

    const NAME = 'company';

    public $controllerNamespace = 'app\modules\company\controllers';

    public $defaultRoute = 'company';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Companies'), '#', 'industry ', User::hasDepartment("HR") && User::hasRankGreaterThan(5000), [
            TController::addMenu(\Yii::t('app', 'Home'), '//company', 'industry', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
            TController::addMenu(\Yii::t('app', 'Identities'), '//company/identity', 'id-badge', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
            TController::addMenu(\Yii::t('app', 'Contacts'), '//company/contact', 'id-card', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
            TController::addMenu(\Yii::t('app', 'Banks'), '//company/bank', 'bank', User::hasDepartment("HR") && User::hasRankGreaterThan(5000))
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [
            
            'company/<id:\d+>/<title>' => 'company/company/view'
            // 'company/post/<id:\d+>/<file>' => 'company/post/image',
            // 'company/category/<id:\d+>/<title>' => 'company/category/type'
        
        ];
    }
}
