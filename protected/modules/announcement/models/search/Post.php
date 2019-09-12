<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\announcement\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\announcement\models\Post as PostModel;

/**
 * Post represents the model behind the search form about `app\modules\announcement\models\Post`.
 */
class Post extends PostModel
{

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'type_id',
                    'state_id',
                ],
                'integer'
            ],
            [
                [
                    'created_by_id',
                    'company_id'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'content',
                    'is_sticky',
                    'end_time',
                    'created_on'
                ],
                'safe'
            ]
        ];
    }

    /**
     *
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function beforeValidate()
    {
        return true;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = PostModel::find()->alias('a')
        ->joinWith('createdBy as cb')
        ->joinWith('companies as c');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'a.type_id' => $this->type_id,
            'a.state_id' => $this->state_id,
        ]);

        $query->andFilterWhere([
            'like',
            'a.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'a.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'a.content',
            $this->content
        ])
            ->andFilterWhere([
            'like',
            'a.is_sticky',
            $this->is_sticky
        ])
            ->andFilterWhere([
            'like',
            'a.end_time',
            $this->end_time
        ])
            ->andFilterWhere([
            'like',
            'a.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'c.title',
            $this->company_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
