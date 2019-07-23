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
namespace app\modules\payroll\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\payroll\models\SalarySlip as SalarySlipModel;

/**
 * SalarySlip represents the model behind the search form about `app\modules\payroll\models\SalarySlip`.
 */
class SalarySlip extends SalarySlipModel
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
                    'take_home',
                    'gross',
                    'pf',
                    'esi',
                    'tds',
                    'extra',
                    'deductions',
                    'type_id',
                    'state_id',
                    'company_id',
                    'employee_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title',
                    'month',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'total_days',
                    'working_days'
                ],
                'number'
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
        $query = SalarySlipModel::find();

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
            'total_days' => $this->total_days,
            'working_days' => $this->working_days,
            'take_home' => $this->take_home,
            'gross' => $this->gross,
            'pf' => $this->pf,
            'esi' => $this->esi,
            'tds' => $this->tds,
            'extra' => $this->extra,
            'deductions' => $this->deductions,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'company_id' => $this->company_id,
            'employee_id' => $this->employee_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'month',
            $this->month
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
