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
namespace app\modules\employee\models\search;

use app\modules\employee\models\Bonus as BonusModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Bonus represents the model behind the search form about `app\modules\employee\models\Bonus`.
 */
class Bonus extends BonusModel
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
                    'type_id',
                    'employee_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'year',
                    'ob_amount',
                    'pb_amount',
                    'total_bonus_amount',
                    'paid_bonus_amount',
                    'install_amount',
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
        $query = BonusModel::find();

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
            'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'employee_id' => $this->employee_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'year',
            $this->year
        ])
            ->andFilterWhere([
            'like',
            'ob_amount',
            $this->ob_amount
        ])
            ->andFilterWhere([
            'like',
            'pb_amount',
            $this->pb_amount
        ])
            ->andFilterWhere([
            'like',
            'total_bonus_amount',
            $this->total_bonus_amount
        ])
            ->andFilterWhere([
            'like',
            'paid_bonus_amount',
            $this->paid_bonus_amount
        ])
            ->andFilterWhere([
            'like',
            'install_amount',
            $this->install_amount
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
