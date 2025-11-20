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
        return TController::addMenu(\Yii::t('app', 'Companies'), '#', 'industry ', (User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000), [
            TController::addMenu(\Yii::t('app', 'Home'), '//company', 'industry', (User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000)),
            TController::addMenu(\Yii::t('app', 'Identities'), '//company/identity', 'id-badge', (User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000)),
            TController::addMenu(\Yii::t('app', 'Contacts'), '//company/contact', 'id-card', (User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000)),
            TController::addMenu(\Yii::t('app', 'Banks'), '//company/bank', 'bank', (User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000)),
            TController::addMenu(\Yii::t('app', 'Health Policies'), '//company/group-health-policy', 'id-badge', (User::hasDepartment("HR") || User::hasDepartment("Finance")) && User::hasRankGreaterThan(5000))
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [

            'company' => 'company/company',
            'company/image/<id:\d+>' => 'company/company/image',
            'company/image/<id:\d+>/<file>' => 'company/company/image'
        ];
    }
}
