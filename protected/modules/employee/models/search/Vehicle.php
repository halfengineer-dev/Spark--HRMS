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
use app\modules\employee\models\Vehicle as VehicleModel;

/**
 * Vehicle represents the model behind the search form about `app\modules\employee\models\Vehicle`.
 */
class Vehicle extends VehicleModel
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
                    'company_id',
                    'parking_slot_id',
                    'is_lock'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'user_id',
                    'vehicle_no',
                    'description',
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
        $query = VehicleModel::find()->alias('v')
            ->joinWith('createdBy as cb')
            ->joinWith('userDetail as u');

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
            'v.type_id' => $this->type_id,
            'v.state_id' => $this->state_id,
            'v.company_id' => $this->company_id,
            'v.parking_slot_id' => $this->parking_slot_id
        ]);

        $query->andFilterWhere([
            'like',
            'v.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'v.is_lock',
            $this->is_lock
        ])
            ->andFilterWhere([
            'like',
            'v.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'v.vehicle_no',
            $this->vehicle_no
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'v.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'v.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
