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
namespace app\modules\vaccination\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\vaccination\models\Record as RecordModel;

/**
 * Record represents the model behind the search form about `app\modules\vaccination\models\Record`.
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
                    'dose_type_id',
                    'vaccine_type_id',
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'day',
                    'place',
                    'next_date',
                    'certificate_file',
                    'created_on',
                    'created_by_id',
                    'user_id'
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
        $query = RecordModel::find()->alias('r')->joinWith('user as u');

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
            'r.dose_type_id' => $this->dose_type_id,
            'r.vaccine_type_id' => $this->vaccine_type_id,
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
            'r.place',
            $this->place
        ])
            ->andFilterWhere([
            'like',
            'r.next_date',
            $this->next_date
        ])
            ->andFilterWhere([
            'like',
            'r.certificate_file',
            $this->certificate_file
        ])
            ->andFilterWhere([
            'like',
            'r.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
