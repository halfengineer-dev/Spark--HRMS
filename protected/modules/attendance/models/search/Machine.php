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
namespace app\modules\attendance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\attendance\models\Machine as MachineModel;

/**
 * Machine represents the model behind the search form about `app\modules\attendance\models\Machine`.
 */
class Machine extends MachineModel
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
                    'gate_no',
                   
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
            [
               'company_id'
            ],
            'string'
        ],
            [
                [
                    'title',
                    'ip_address',
                    'message',
                    'unique_id',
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
        $query = MachineModel::find()->alias('m')
        ->joinWith('company as c');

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
            'm.gate_no' => $this->gate_no,
            'm.type_id' => $this->type_id,
            'm.state_id' => $this->state_id,
            'm.created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'm.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'm.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'm.ip_address',
            $this->ip_address
        ])
            ->andFilterWhere([
            'like',
            'm.message',
            $this->message
        ])
            ->andFilterWhere([
            'like',
            'm.unique_id',
            $this->unique_id
        ])
            ->andFilterWhere([
            'like',
            'm.created_on',
            $this->created_on
        ])
        ->andFilterWhere([
            'like',
            'c.title',
            $this->company_id
        ]);

        return $dataProvider;
    }
}
