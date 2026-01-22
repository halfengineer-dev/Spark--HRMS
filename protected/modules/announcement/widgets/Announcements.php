<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\announcement\widgets;

use app\components\TBaseWidget;
use app\modules\announcement\models\Post;
use app\modules\announcement\models\PostUser;
use yii\data\ActiveDataProvider;

/**
 * This is just an example.
 */
class Announcements extends TBaseWidget
{

    protected function getRecentNotices()
    {
        $query = Post::find()->cache(120)
            ->alias('p')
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
        ])->andWhere([
            'or',
            [
                'ps.user_id' => \Yii::$app->user->id
            ],
            [
                'ps.user_id' => null
            ]
        ]);

        if ($query->count() == 0)
        {
            return null;
        }

        return new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
    }

    public function renderHtml()
    {
        $announcements = $this->getRecentNotices();
        if ($announcements == null)
            return;

        echo $this->render('announcement', [
            'dataProvider' => $announcements
        ]);
    }
}
