<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance\models\search;

use app\models\User;
use app\modules\attendance\models\Record as RecordModel;
use app\modules\company\models\Company;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Record represents the model behind the search form about `app\modules\attendance\models\Record`.
 */
class Record extends RecordModel
{

    public $company_id;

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
                    'user_id',
                    'type_id',
                    'work_type_id',
                    'state_id',
                    'is_verified',
                    'shift_type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'day',
                    'in_time',
                    'out_time',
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
    public function search($params, $state = null, $day = null)
    {
        $query = RecordModel::find()->alias('a')
            ->joinWith('user as u')
            ->joinWith('createdBy as cb');

        if ($state !== null) {
            $query = $query->andWhere([
                'a.state_id' => $state
            ]);
        }
        if ($day != null) {
            $query = $query->andWhere([
                'a.day' => $day
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'day' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params))) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'a.type_id' => $this->type_id,
            'a.work_type_id' => $this->work_type_id,
            'a.state_id' => $this->state_id,
            'a.is_verified' => $this->is_verified,
            'a.shift_type_id' => $this->shift_type_id
        ]);

        $query->andFilterWhere([
            'like',
            'a.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'a.day',
            $this->day
        ])
            ->andFilterWhere([
            'like',
            'a.in_time',
            $this->in_time
        ])
            ->andFilterWhere([
            'like',
            'a.out_time',
            $this->out_time
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);
        if (is_numeric($this->user_id)) {
            $query->andFilterWhere([
                'u.id' => $this->user_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'u.full_name',
                $this->user_id
            ]);
        }

        return $dataProvider;
    }

    public function searchAttendance($params)
    {
        $query = Record::find()->alias('a')
            ->joinWith('user as u')
            ->joinWith('createdBy as cb');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'day' => SORT_DESC
                ]
            ]
        ]);

        $users = User::find()->alias('u')->joinWith('profile as p');

        if ($this->company_id !== null) {

            $users->andWhere([
                'p.company_id' => $this->company_id
            ]);
        }
        $users->andWhere([
            'not in',
            'u.role_id',
            [
                '1'
            ]
        ]);
        $users->select('u.id');

        $query->andWhere([
            'in',
            'a.user_id',
            $users
        ]);
        if (! ($this->load($params) && $params != null)) {
            return $dataProvider;
        }
        $query->andFilterWhere([
            'a.type_id' => $this->type_id,
            'a.state_id' => $this->state_id,
            'a.is_verified' => $this->is_verified,
            'a.shift_type_id' => $this->shift_type_id
        ]);

        $query->andFilterWhere([
            'like',
            'a.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'a.day',
            $this->day
        ])
            ->andFilterWhere([
            'like',
            'a.in_time',
            $this->in_time
        ])
            ->andFilterWhere([
            'like',
            'a.out_time',
            $this->out_time
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'a.created_on',
            $this->created_on
        ]);
        if (is_numeric($this->user_id)) {
            $query->andFilterWhere([
                'u.id' => $this->user_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'u.full_name',
                $this->user_id
            ]);
        }

        return $dataProvider;
    }
}
