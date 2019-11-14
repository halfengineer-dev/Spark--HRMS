<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa;

use app\components\TController;
use app\components\TModule;
use app\modules\qa\assets\QaAsset;
use app\modules\qa\models\Request;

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

    public static function transfer($from_user_id, $to_user_id = null)
    {
        $data = [];
        $created = Request::find()->where([
            'not in',
            'state_id',
            [
                Request::STATE_CLOSED,
                Request::STATE_COMPLETED,
                Request::STATE_INREVIEW
            ]
        ])->andWhere([
            'created_by_id' => $from_user_id
        ]);
        $data['Request Created'] = $created->count();
        if ($to_user_id != null) {
            foreach ($created->each() as $request) {
                $request->created_by_id = $to_user_id;
                if ($request->save()) {
                    echo "transfered to" . $to_user_id;
                } else {
                    echo "failed";
                }
            }
        }
        $assigned = Request::find()->where([
            'not in',
            'state_id',
            [
                Request::STATE_CLOSED,
                Request::STATE_COMPLETED,
                Request::STATE_INREVIEW
            ]
        ])->andWhere([
            'assign_to_id' => $from_user_id
        ]);

        if ($to_user_id != null) {
            foreach ($assigned->each() as $request) {
                $request->assign_to_id = $to_user_id;
                if ($request->save()) {
                    echo "transfered to" . $to_user_id;
                } else {
                    echo "failed";
                }
            }
        }
//         echo $assigned->createCommand()->rawSql;
//         die();
        $data['Request Assigned'] = $assigned->count();

        $data = array_filter($data, function (&$item) {

            if ($item == 0) {
                return false;
            }
            return true;
        });

        return $data;
    }
}
