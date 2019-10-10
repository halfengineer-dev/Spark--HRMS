<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance\models\search;

use app\modules\attendance\models\LeaveRequest as LeaveRequestModel;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * LeaveRequest represents the model behind the search form about `app\modules\attendance\models\LeaveRequest`.
 */
class LeaveRequest extends LeaveRequestModel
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
                    'is_shortleave',
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'start_date',
                    'end_date',
                    'is_halfday',
                    'description',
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
        $query = LeaveRequestModel::find()->alias('l')->joinWith('createdBy as u');

        if (\Yii::$app->user->identity->hasRank(100000) || \Yii::$app->user->identity->type_id == '5') {} elseif (\Yii::$app->user->identity->hasRank(1000)) {
            $query->andWhere([
                'u.type_id' => \Yii::$app->user->identity->type_id
            ]);
        } else {
            $query->andWhere([
                'l.created_by_id' => Yii::$app->user->id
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
            'l.is_shortleave' => $this->is_shortleave,
            'l.type_id' => $this->type_id,
            'l.state_id' => $this->state_id
        ]);

        $query->andFilterWhere([
            'like',
            'l.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'l.start_date',
            $this->start_date
        ])
            ->andFilterWhere([
            'like',
            'l.end_date',
            $this->end_date
        ])
            ->andFilterWhere([
            'like',
            'l.is_halfday',
            $this->is_halfday
        ])
            ->andFilterWhere([
            'like',
            'l.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'l.created_on',
            $this->created_on
        ]);

        if (is_numeric($this->created_by_id)) {
            $query->andFilterWhere([
                'u.id' => $this->created_by_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'u.full_name',
                $this->created_by_id
            ]);
        }

        return $dataProvider;
    }
}
