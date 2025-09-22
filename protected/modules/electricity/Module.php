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
	
	//public $defaultRoute = 'electricity';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Electricities'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//electricity', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Settings'), '//electricity/default/settings', 'cog', Module::isAdmin())
        ]);
    }

    public static function getRules()
    {
        return [
            'electricity/<id:\d+>/<title>' => 'electricity/post/view',
            'electricity/<action>' => 'electricity/<action>/index',
            'electricity/<action>/view/<id:\d+>' => 'electricity/<action>/view',    
        
        ];
    }
    /*
    public static function getCronJobs()
    {
        return [
            "* * * * * \t /electricity/test",
        ];
    }
    */
}
