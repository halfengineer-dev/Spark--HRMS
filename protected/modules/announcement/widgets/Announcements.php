<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\announcement\widgets;

use app\components\TBaseWidget;
use app\modules\announcement\models\Post;
use app\modules\announcement\models\PostUser;
use Yii;
use yii\data\ActiveDataProvider;

/**
 * This is just an example.
 */
class Announcements extends TBaseWidget
{

    public $model;

    public $disabled = false;

    protected function getRecentNotices()
    {
        $query = Post::find()->alias('p')
            ->andWhere([
            'p.state_id' => Post::STATE_PUBLISHED
        ])
            ->andWhere([
            'or',
            [
                '>=',
                'end_time',
                date('Y-m-d')
            ],
            [
                'p.end_time' => null
            ]
        ])
            ->joinWith('postUsers as ps');

        $query->andWhere([
            'ps.state_id' => PostUser::STATE_ACTIVE
        ]);
        

        if ($query->count() == 0)
            return null;

        return new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
    }

    public function run()
    {
        if ($this->disabled) {
            return; // Do nothing
        }

        if (\Yii::$app->user->isGuest) {
            return;
        }

        if ($this->model == null) {
            $this->model = Yii::$app->user->identity;
        }
        
        $announcements = $this->getRecentNotices();
        if ($announcements == null)
            return;

        return $this->render('announcement', [
            'announcement' => $announcements
        ]);
    }
}
