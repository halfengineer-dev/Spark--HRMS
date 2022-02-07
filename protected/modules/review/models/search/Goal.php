<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\review\models\search;

use app\modules\review\models\Goal as GoalModel;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\User;

/**
 * Goal represents the model behind the search form about `app\modules\review\models\Goal`.
 */
class Goal extends GoalModel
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
                    'final_rating',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'manager_id',
                    'user_id',
                    'created_by_id'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'state_id',
                    'start_date',
                    'end_date',
                    'primary_targets',
                    'secondary_targets',
                    'other_targets',
                    'comments',
                    'start_date',
                    'end_date',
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
        $query = GoalModel::find()->alias('g')
            ->joinWith('user as u')
            ->joinWith('manager as m')
            ->joinWith('createdBy as cb')
            ->andwhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        /*
         * if(!User::isAdmin() && User::hasRole("Manager")){
         * $query->andWhere([
         * 'g.manager_id' => \Yii::$app->user->id
         * ]);
         * }
         */
        // if (\Yii::$app->user->identity->hasRank(10000)) {} elseif (\Yii::$app->user->identity->hasRank(1000)) {
        // $query->andWhere([
        // 'g.manager_id' => \Yii::$app->user->id
        // ]);
        // } else {
        // $query->andWhere([
        // 'g.user_id' => \Yii::$app->user->id
        // ]);
        // }
        // echo $query->createCommand()->getRawSql();die();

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
            'g.final_rating' => $this->final_rating,
            // 'g.state_id' => $this->state_id,
            'g.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'g.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'g.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'g.state_id',
            $this->state_id
        ])
            ->andFilterWhere([
            'like',
            'g.start_date',
            $this->start_date
        ])
            ->andFilterWhere([
            'like',
            'g.end_date',
            $this->end_date
        ])
            ->andFilterWhere([
            'like',
            'g.primary_targets',
            $this->primary_targets
        ])
            ->andFilterWhere([
            'like',
            'g.secondary_targets',
            $this->secondary_targets
        ])
            ->andFilterWhere([
            'like',
            'g.other_targets',
            $this->other_targets
        ])
            ->andFilterWhere([
            'like',
            'g.comments',
            $this->comments
        ])
            ->andFilterWhere([
            'like',
            'g.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'm.full_name',
            $this->manager_id
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }

    public function searchUser($params)
    {
        $query = GoalModel::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        if (! Yii::$app->user->isGuest) {
            $query->where([
                'user_id' => Yii::$app->user->id
            ]);
        }
        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'final_rating' => $this->final_rating,
          //  'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'manager_id' => $this->manager_id,
            'user_id' => $this->user_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'g.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'g.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'g.state_id',
            $this->state_id
        ])
            ->andFilterWhere([
            'like',
            'g.start_date',
            $this->start_date
        ])
            ->andFilterWhere([
            'like',
            'g.end_date',
            $this->end_date
        ])
            ->andFilterWhere([
            'like',
            'g.primary_targets',
            $this->primary_targets
        ])
            ->andFilterWhere([
            'like',
            'g.secondary_targets',
            $this->secondary_targets
        ])
            ->andFilterWhere([
            'like',
            'g.other_targets',
            $this->other_targets
        ])
            ->andFilterWhere([
            'like',
            'g.comments',
            $this->comments
        ])
            ->andFilterWhere([
            'like',
            'g.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
