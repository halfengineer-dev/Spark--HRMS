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

use app\modules\employee\models\Roaster as RoasterModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Roaster represents the model behind the search form about `app\modules\employee\models\Roaster`.
 */
class Roaster extends RoasterModel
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
                    'time_tracking_required',
                    'no_saturday_working',
                    'type_id',
                    'state_id',
                    'manager_id'
                ],
                'integer'
            ],
            [
                [
                    'start_time',
                    'user_id',
                    'lunch_start_time',
                    'lunch_end_time',
                    'end_time',
                    'working_in_night_shift',
                    'working_hours',
                    'effective_from_date',
                    'effective_till_date',
                    'leaves_allowed',
                    'is_on_site',
                    'is_status_required',
                    'is_attendance_required',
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
        $query = RoasterModel::find()->alias('r')
            ->joinWith('user as u')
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

            'r.start_time' => $this->start_time,
            'r.lunch_start_time' => $this->lunch_start_time,
            'r.lunch_end_time' => $this->lunch_end_time,
            'r.end_time' => $this->end_time,
            'r.time_tracking_required' => $this->time_tracking_required,
            'r.no_saturday_working' => $this->no_saturday_working,
            'r.type_id' => $this->type_id,
            'r.state_id' => $this->state_id,
            'r.manager_id' => $this->manager_id
        ]);

        $query->andFilterWhere([
            'like',
            'r.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'r.working_in_night_shift',
            $this->working_in_night_shift
        ])
            ->andFilterWhere([
            'like',
            'r.working_hours',
            $this->working_hours
        ])
            ->andFilterWhere([
            'like',
            'r.effective_from_date',
            $this->effective_from_date
        ])
            ->andFilterWhere([
            'like',
            'r.effective_till_date',
            $this->effective_till_date
        ])
            ->andFilterWhere([
            'like',
            'r.leaves_allowed',
            $this->leaves_allowed
        ])
            ->andFilterWhere([
            'like',
            'r.is_on_site',
            $this->is_on_site
        ])
            ->andFilterWhere([
            'like',
            'r.is_attendance_required',
            $this->is_attendance_required
        ])
            ->andFilterWhere([
            'like',
            'r.is_status_required',
            $this->is_status_required
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'r.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
