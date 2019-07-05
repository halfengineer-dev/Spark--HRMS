<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa;

use app\components\TController;
use app\components\TModule;
use app\modules\qa\assets\QaAsset;

/**
 * test module definition class
 */
class Module extends TModule
{

    const NAME = 'qa';

    public $controllerNamespace = 'app\modules\qa\controllers';
    
    public function init()
    {
        parent::init();
        if (\Yii::$app instanceof \yii\web\Application) {
            
           QaAsset::register(\Yii::$app->getView());
        }
        // custom initialization code goes here
    }

    // public $defaultRoute = 'test';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'QA'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//qa', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Requests'), '//qa/request', 'lock', Module::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [
            
            'test/<id:\d+>/<title>' => 'test/request/view'
            // 'test/post/<id:\d+>/<file>' => 'test/post/image',
            // 'test/category/<id:\d+>/<title>' => 'test/category/type'
        
        ];
    }
}
