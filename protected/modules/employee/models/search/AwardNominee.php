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

use app\modules\employee\models\AwardNominee as AwardNomineeModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * AwardNominee represents the model behind the search form about `app\modules\employee\models\AwardNominee`.
 */
class AwardNominee extends AwardNomineeModel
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
                    'event_id',
                    'award_type_id',
                    'attendance',
                    'review_rating',
                    'overall_rating',
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'remark',
                    'created_on',
                    'employee_id',
                    'recommended_by_id',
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
        $query = AwardNomineeModel::find()->alias('a')
            ->joinWith('createdBy as cb')
            ->joinWith('employee as e');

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
            'event_id' => $this->event_id,
            'award_type_id' => $this->award_type_id,
            'attendance' => $this->attendance,
            'review_rating' => $this->review_rating,
            'overall_rating' => $this->overall_rating,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'e.full_name',
            $this->employee_id
        ])
            ->andFilterWhere([
            'like',
            'e.full_name',
            $this->recommended_by_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'remark',
            $this->remark
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
