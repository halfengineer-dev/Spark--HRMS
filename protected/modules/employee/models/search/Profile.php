<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\employee\models\search;

use app\modules\employee\models\Profile as ProfileModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Profile represents the model behind the search form about `app\modules\employee\models\Profile`.
 */
class Profile extends ProfileModel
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

                    'matrial_type_id',
                    'notice_period_days',
                    'time_tracking_required',
                    'type_id',
                    'state_id',
                    'company_id',
                ],
                'integer'
            ],
            [
                [
                    'id',
                    'designation_id',
                    'gender_type_id',
                    'full_name',
                    'offered_designation',
                    'job_description',
                    'joining_date',
                    'emp_code',
                    'profile_image',
                    'contact_no',
                    'private_email',
                    'probation_till',
                    'date_of_birth',
                    'exit_date',
                    'alternate_contact',
                    'working_in_night_shift',
                    'working_hours',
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
        $query = ProfileModel::find();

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
            'gender_type_id' => $this->gender_type_id,
            'matrial_type_id' => $this->matrial_type_id,
            'notice_period_days' => $this->notice_period_days,
            'time_tracking_required' => $this->time_tracking_required,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'company_id' => $this->company_id,
            'designation_id' => $this->designation_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'full_name',
            $this->full_name
        ])
       /*      ->andFilterWhere([
            'like',
            'offered_designation',
            $this->offered_designation
        ]) */
            ->andFilterWhere([
            'like',
            'job_description',
            $this->job_description
        ])
            ->andFilterWhere([
            'like',
            'joining_date',
            $this->joining_date
        ])
            ->andFilterWhere([
            'like',
            'emp_code',
            $this->emp_code
        ])
            ->andFilterWhere([
            'like',
            'profile_image',
            $this->profile_image
        ])
            ->andFilterWhere([
            'like',
            'contact_no',
            $this->contact_no
        ])
            ->andFilterWhere([
            'like',
            'private_email',
            $this->private_email
        ])
            ->andFilterWhere([
            'like',
            'date_of_birth',
            $this->date_of_birth
        ])
            ->andFilterWhere([
            'like',
            'exit_date',
            $this->exit_date
        ])
            ->andFilterWhere([
            'like',
            'alternate_contact',
            $this->alternate_contact
        ])
            ->andFilterWhere([
            'like',
            'working_in_night_shift',
            $this->working_in_night_shift
        ])
            ->andFilterWhere([
            'like',
            'working_hours',
            $this->working_hours
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
