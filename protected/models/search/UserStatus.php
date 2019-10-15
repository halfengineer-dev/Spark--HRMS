<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use app\models\UserStatus as UserStatusModel;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * UserStatus represents the model behind the search form about `app\models\UserStatus`.
 */
class UserStatus extends UserStatusModel
{

    /**
     *
     * @inheritdoc
     */
    public $department_id;

    public function rules()
    {
        return [
            [
                [
                    'id',
                    'work_time',
                    'extra_time',
                    'final_time',
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                'created_by_id',
                'integer',
                'when' => function ($model) {
                return is_numeric($model->created_by_id);
                }
                ],
            [
                [
                    'date',
                    'work_done',
                    'work_pending',
                    'extra_work',
                    'created_on',
                    'department_id'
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
        $query = UserStatusModel::find()->alias("t")->joinWith('createdBy as u');
      
        if (\Yii::$app->user->identity->hasRank(100000) || \Yii::$app->user->identity->type_id == '5') {}
        elseif (\Yii::$app->user->identity->hasRank(10000)) {
            $query->andWhere([
                'not in',
                'u.type_id',
                ['5','6']
            ]);
        } elseif (\Yii::$app->user->identity->hasRank(1000)) {
            $query->andWhere([
                'u.type_id' => \Yii::$app->user->identity->type_id
            ]);
        } else {
            $query->andWhere([
                't.created_by_id' => \Yii::$app->user->id
            ]);
        }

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
            't.work_time' => $this->work_time,
            't.extra_time' => $this->extra_time,
            't.final_time' => $this->final_time,
            't.state_id' => $this->state_id,
            't.type_id' => $this->type_id
        ]);
        
        if (is_numeric($this->created_by_id)) {
            $query->andFilterWhere([
                'u.id' =>  $this->created_by_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'u.full_name',
                $this->created_by_id
            ]);
        }
        

        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            't.date',
            $this->date
        ])
            ->andFilterWhere([
            'like',
            't.work_done',
            $this->work_done
        ])
            ->andFilterWhere([
            'like',
            't.work_pending',
            $this->work_pending
        ])
            ->andFilterWhere([
            'like',
            't.extra_work',
            $this->extra_work
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
            $this->created_on
        ]);
        $query->andFilterWhere([
            'u.type_id' => $this->department_id
        ]);

        return $dataProvider;
    }
}
