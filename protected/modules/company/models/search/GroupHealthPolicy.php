<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\company\models\search;

use app\modules\company\models\GroupHealthPolicy as GroupHealthPolicyModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * GroupHealthPolicy represents the model behind the search form about `app\modules\company\models\GroupHealthPolicy`.
 */
class GroupHealthPolicy extends GroupHealthPolicyModel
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
                    'total_lives',
                    'company_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'policy_number',
                    'start_date',
                    'end_date',
                    'description',
                    'product_name',
                    'agency_broker_code',
                    'agency_broker_name',
                    'agent_mobile',
                    'agent_email',
                    'created_on',
                    'updated_on',
                    'company_name'
                ],
                'safe'
            ],
            [
                [
                    'sum_insured',
                    'basic_premium',
                    'stamp_duty',
                    'total_premium'
                ],
                'number'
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
        $query = GroupHealthPolicyModel::find();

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
            'total_lives' => $this->total_lives,
            'sum_insured' => $this->sum_insured,
            'basic_premium' => $this->basic_premium,
            'stamp_duty' => $this->stamp_duty,
            'total_premium' => $this->total_premium,
            'company_id' => $this->company_id,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'company_name',
            $this->company_name
        ])
            ->andFilterWhere([
            'like',
            'policy_number',
            $this->policy_number
        ])
            ->andFilterWhere([
            'like',
            'start_date',
            $this->start_date
        ])
            ->andFilterWhere([
            'like',
            'end_date',
            $this->end_date
        ])
            ->andFilterWhere([
            'like',
            'description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'product_name',
            $this->product_name
        ])
            ->andFilterWhere([
            'like',
            'agency_broker_code',
            $this->agency_broker_code
        ])
            ->andFilterWhere([
            'like',
            'agency_broker_name',
            $this->agency_broker_name
        ])
            ->andFilterWhere([
            'like',
            'agent_mobile',
            $this->agent_mobile
        ])
            ->andFilterWhere([
            'like',
            'agent_email',
            $this->agent_email
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'updated_on',
            $this->updated_on
        ]);

        return $dataProvider;
    }
}
