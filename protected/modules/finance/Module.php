<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * finance module definition class
 */
class Module extends TModule
{

    const NAME = 'finance';

    public $controllerNamespace = 'app\modules\finance\controllers';

    // public $defaultRoute = 'finance';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Finances'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//finance', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Projections'), '//finance/projection', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Income'), '//finance/income', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Expense'), '//finance/expense', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Currencies'), '//finance/currency', 'lock', Module::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [            // 'finance/<id:\d+>/<title>' => 'finance/post/view',
            // 'finance/post/<id:\d+>/<file>' => 'finance/post/image',
            // 'finance/category/<id:\d+>/<title>' => 'finance/category/type'
        
        ];
    }
}
