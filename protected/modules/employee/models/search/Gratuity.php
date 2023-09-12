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

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Gratuity as GratuityModel;

/**
 * Gratuity represents the model behind the search form about `app\modules\employee\models\Gratuity`.
 */
class Gratuity extends GratuityModel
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
                    'duration',
                    'state_id',
                    'type_id',
                    'transaction_no'
                ],
                'integer'
            ],
            [
                [
                    'created_by_id',
                    'employee_id',
                    'from_date',
                    'to_date',
                    'paid_on',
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
        $query = GratuityModel::find()->alias('g')
            ->joinWith('employee as e')
            ->joinWith('createdBy u');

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
            'g.amount' => $this->amount,
            'g.duration' => $this->duration,
            'g.state_id' => $this->state_id,
            'g.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'g.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'e.full_name',
            $this->employee_id
        ])
            ->andFilterWhere([
            'like',
            'g.from_date',
            $this->from_date
        ])
            ->andFilterWhere([
            'like',
            'g.to_date',
            $this->to_date
        ])
            ->andFilterWhere([
            'like',
            'g.paid_on',
            $this->paid_on
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
