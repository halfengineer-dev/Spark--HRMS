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
use app\modules\hris\models\Benefit as BenefitModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Benefit represents the model behind the search form about `app\modules\hris\models\Benefit`.
 */
class Benefit extends BenefitModel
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
                    'validity',
                    'amount',
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'description',
                    'terms_and_conditions',
                    'created_on',
                    'created_by_id'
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
        $query = BenefitModel::find()->alias('b')->joinWith('createdBy as cb');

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
            'b.validity' => $this->validity,
            'b.amount' => $this->amount,
            'b.state_id' => $this->state_id,
            'b.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'b.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'b.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'b.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'b.terms_and_conditions',
            $this->terms_and_conditions
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'b.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
