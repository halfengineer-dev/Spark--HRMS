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
namespace app\modules\meal\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\meal\models\Consumer as ConsumerModel;

/**
 * Consumer represents the model behind the search form about `app\modules\meal\models\Consumer`.
 */
class Consumer extends ConsumerModel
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
                    'state_id',
                    'is_verified'
                ],
                'integer'
            ],
            [
                [
                    'in_time',
                    'out_time',
                    'record_id',
                    'type_id',
                    'user_id',
                    'created_by_id',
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
        $query = ConsumerModel::find()->alias('c')
            ->joinWith('user as u')
            ->joinWith('user.role as r')
            ->joinWith('record as record')
            ->joinWith('createdBy as cb');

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
            'c.state_id' => $this->state_id,
            'c.is_verified' => $this->is_verified
        ]);

        $query->andFilterWhere([
            'like',
            'c.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'c.in_time',
            $this->in_time
        ])
        ->andFilterWhere([
            'like',
            'record.day',
            $this->record_id
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
        ->andFilterWhere([
            'like',
            'r.title',
            $this->type_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'c.out_time',
            $this->out_time
        ])
            ->andFilterWhere([
            'like',
            'c.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}