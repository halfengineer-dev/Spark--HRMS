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

use app\modules\hris\models\WfhRequest as WfhRequestModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * WfhRequest represents the model behind the search form about `app\modules\hris\models\WfhRequest`.
 */
class WfhRequest extends WfhRequestModel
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
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'description',
                    'conclusion',
                    'alternate_contact',
                    'type_id',
                    'user_id',
                    'created_by_id',
                    'address',
                    'created_on',
                    'is_required'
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
        $query = WfhRequestModel::find()->alias('w')
            ->joinWith('assignTo as a')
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
            'w.type_id' => $this->type_id,
            'w.state_id' => $this->state_id,
            'w.is_required' => $this->is_required
        ]);
        $query->andFilterWhere([
            'like',
            'w.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'w.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'a.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'w.conclusion',
            $this->conclusion
        ])
            ->andFilterWhere([
            'like',
            'w.alternate_contact',
            $this->alternate_contact
        ])
            ->andFilterWhere([
            'like',
            'w.address',
            $this->address
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'w.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
