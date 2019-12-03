<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use app\modules\employee\models\Relieve as RelieveModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Relieve represents the model behind the search form about `app\modules\employee\models\Relieve`.
 */
class Relieve extends RelieveModel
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
                    'state_id',
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'submit_date',
                    'reason',
                    'employee_id',
                    'last_working_date',
                    'settlement_date',
                    'settlement_amount',
                    'settlement_mode',
                    'reference_no',
                    'clearance_list',
                    'conclusion',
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
        $query = RelieveModel::find()->alias('r')
        ->joinWith('employee as e')
        ->joinWith("createdBy as cb");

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
            'r.state_id' => $this->state_id,
        ]);

        $query->andFilterWhere([
            'like',
            'r.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'e.full_name',
            $this->employee_id
        ])
            ->andFilterWhere([
            'like',
            'r.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'r.submit_date',
            $this->submit_date
        ])
            ->andFilterWhere([
            'like',
            'r.reason',
            $this->reason
        ])
            ->andFilterWhere([
            'like',
            'r.last_working_date',
            $this->last_working_date
        ])
        ->andFilterWhere ( [
            'like',
            'cb.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'r.settlement_date',
            $this->settlement_date
        ])
            ->andFilterWhere([
            'like',
            'r.settlement_amount',
            $this->settlement_amount
        ])
            ->andFilterWhere([
            'like',
            'r.settlement_mode',
            $this->settlement_mode
        ])
            ->andFilterWhere([
            'like',
            'r.reference_no',
            $this->reference_no
        ])
            ->andFilterWhere([
            'like',
            'r.clearance_list',
            $this->clearance_list
        ])
            ->andFilterWhere([
            'like',
            'r.conclusion',
            $this->conclusion
        ])
            ->andFilterWhere([
            'like',
            'r.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
