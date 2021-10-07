<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Award as AwardModel;

/**
 * Award represents the model behind the search form about `app\modules\employee\models\Award`.
 */
class Award extends AwardModel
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
                    'state_id',
                    'period_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'employee_id',
                    'created_by_id',
                    'type_id',
                    'content',
                    'remark',
                    'created_on',
                    'amount'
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
        $query = AwardModel::find()->alias('a')
            ->joinWith('employee as emp')
            ->joinWith('type as tp')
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
            'a.state_id' => $this->state_id,
            'a.amount' => $this->amount,
            'a.period_id' => $this->period_id
        ]);

        $query->andFilterWhere([
            'like',
            'a.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'a.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'a.content',
            $this->content
        ])
            ->andFilterWhere([
            'like',
            'a.remark',
            $this->remark
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'tp.title',
            $this->type_id
        ])
            ->andFilterWhere([
            'like',
            'a.created_on',
            $this->created_on
        ]);
        if (is_numeric($this->employee_id)) {
            $query->andFilterWhere([
                'emp.id' => $this->employee_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'emp.full_name',
                $this->employee_id
            ]);
        }

        return $dataProvider;
    }
}
