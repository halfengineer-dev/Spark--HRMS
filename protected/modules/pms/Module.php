<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms;

use app\components\TController;
use app\components\TModule;
use app\modules\pms\assets\PmsAsset;

/**
 * pms module definition class
 */
class Module extends TModule
{

    const NAME = 'pms';

    public $controllerNamespace = 'app\modules\pms\controllers';

    public function init()
    {
        parent::init();
        if (\Yii::$app instanceof \yii\web\Application) {

            PmsAsset::register(\Yii::$app->getView());
        }
        // custom initialization code goes here
    }

    // public $defaultRoute = 'pms';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'PMS'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//pms', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Projects'), '//pms/project', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Tasks'), '//pms/task', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Clients'), '//pms/client', 'lock', Module::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [

            'pms/<id:\d+>/<title>' => 'pms/type/view'
        ];
    }
}
