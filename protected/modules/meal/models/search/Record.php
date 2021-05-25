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
use app\modules\meal\models\Record as RecordModel;

/**
 * Record represents the model behind the search form about `app\modules\meal\models\Record`.
 */
class Record extends RecordModel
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
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'day',
                    'start_time',
                    'employees_present',
                    'consumed',
                    'end_time',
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
        $query = RecordModel::find()->alias('r')->joinWith('createdBy as cb');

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
            'r.type_id' => $this->type_id,
            'r.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'r.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'r.day',
            $this->day
        ])
        ->andFilterWhere([
            'like',
            'r.employees_present',
            $this->employees_present
        ])
        ->andFilterWhere([
            'like',
            'r.consumed',
            $this->consumed
        ])
            ->andFilterWhere([
            'like',
            'r.start_time',
            $this->start_time
        ])
            ->andFilterWhere([
            'like',
            'r.end_time',
            $this->end_time
        ])
        ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'r.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'r.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
