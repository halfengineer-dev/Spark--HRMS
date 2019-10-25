<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use app\modules\employee\models\Bank as BankModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Bank represents the model behind the search form about `app\modules\employee\models\Bank`.
 */
class Bank extends BankModel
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
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'name',
                    'account',
                    'passbook_name',
                    'ifsc_no',
                    'created_on',
                    'employee_id'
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
        $query = BankModel::find()->alias('b')->joinWith('employee as emp');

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
            'b.type_id' => $this->type_id,
            'b.state_id' => $this->state_id,
            'b.created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'b.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'b.name',
            $this->name
        ])
            ->andFilterWhere([
            'like',
            'b.account',
            $this->account
        ])
            ->andFilterWhere([
            'like',
            'b.passbook_name',
            $this->passbook_name
        ])
            ->andFilterWhere([
            'like',
            'b.ifsc_no',
            $this->ifsc_no
        ])
            ->andFilterWhere([
            'like',
            'b.created_on',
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
