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
namespace app\modules\hris\models\search;

use app\models\User;
use app\modules\hris\models\Claim as ClaimModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Claim represents the model behind the search form about `app\modules\hris\models\Claim`.
 */
class Claim extends ClaimModel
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
                    'amount',
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'user_id',
                    'date',
                    'description',
                    'created_on',
                    'created_by_id',
                    'benefit_id'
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
        $query = ClaimModel::find()->alias('c')
            ->joinWith('createdBy as cb')
            ->
        joinWith('userDetail as u')
            ->joinWith('benefit as b');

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
            'c.amount' => $this->amount,
            'c.state_id' => $this->state_id,
            'c.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'c.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'c.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'c.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            'c.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'b.title',
            $this->benefit_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'c.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
