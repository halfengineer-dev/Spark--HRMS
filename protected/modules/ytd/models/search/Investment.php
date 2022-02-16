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
namespace app\modules\ytd\models\search;

use app\modules\ytd\models\Investment as InvestmentModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Investment represents the model behind the search form about `app\modules\employee\models\Investment`.
 */
class Investment extends InvestmentModel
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
                    'scheme_type_id',
                    'total_house_rent',
                    'lta_total',
                    'housing_loan_interest',
                    'lic',
                    'pf',
                    'ppf',
                    'vpf',
                    'nsc',
                    'ulip',
                    'elss',
                    'tution_fees',
                    'housing_loan_repayment',
                    'stamp_duty',
                    'infrastructure_bonds',
                    'bank_fixed_deposit',
                    'post_office_deposit',
                    'senior_citizen_savings',
                    'sukanya_scheme',
                    'others',
                    'pension_funds',
                    'central_gov_pension_scheme',
                    'national_pension_scheme',
                    'medical_individual',
                    'medical_parents',
                    'health_check_up',
                    'interest_on_loan',
                    'deduction_on_deposits',
                    'other_deductions',
                    'previous_income',
                    'previous_pf',
                    'previous_pt',
                    'previous_tds',
                    'income_from_other_source',
                    'employee_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'year'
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
        $query = InvestmentModel::find();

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
            'scheme_type_id' => $this->scheme_type_id,
            'total_house_rent' => $this->total_house_rent,
            'lta_total' => $this->lta_total,
            'housing_loan_interest' => $this->housing_loan_interest,
            'lic' => $this->lic,
            'pf' => $this->pf,
            'ppf' => $this->ppf,
            'vpf' => $this->vpf,
            'nsc' => $this->nsc,
            'ulip' => $this->ulip,
            'elss' => $this->elss,
            'tution_fees' => $this->tution_fees,
            'housing_loan_repayment' => $this->housing_loan_repayment,
            'stamp_duty' => $this->stamp_duty,
            'infrastructure_bonds' => $this->infrastructure_bonds,
            'bank_fixed_deposit' => $this->bank_fixed_deposit,
            'post_office_deposit' => $this->post_office_deposit,
            'senior_citizen_savings' => $this->senior_citizen_savings,
            'sukanya_scheme' => $this->sukanya_scheme,
            'others' => $this->others,
            'pension_funds' => $this->pension_funds,
            'central_gov_pension_scheme' => $this->central_gov_pension_scheme,
            'national_pension_scheme' => $this->national_pension_scheme,
            'medical_individual' => $this->medical_individual,
            'medical_parents' => $this->medical_parents,
            'health_check_up' => $this->health_check_up,
            'interest_on_loan' => $this->interest_on_loan,
            'deduction_on_deposits' => $this->deduction_on_deposits,
            'other_deductions' => $this->other_deductions,
            'previous_income' => $this->previous_income,
            'previous_pf' => $this->previous_pf,
            'previous_pt' => $this->previous_pt,
            'previous_tds' => $this->previous_tds,
            'income_from_other_source' => $this->income_from_other_source,
            'employee_id' => $this->employee_id,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
