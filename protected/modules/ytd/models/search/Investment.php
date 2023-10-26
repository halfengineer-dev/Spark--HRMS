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
                    'type_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'employee_id',
                    'created_on',
                    'year',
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
        $query = InvestmentModel::find()->alias('i')
            ->joinWith('createdBy as c')
            ->joinWith('employee as e');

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
            'i.scheme_type_id' => $this->scheme_type_id,
            'i.total_house_rent' => $this->total_house_rent,
            'i.lta_total' => $this->lta_total,
            'i.housing_loan_interest' => $this->housing_loan_interest,
            'i.lic' => $this->lic,
            'i.pf' => $this->pf,
            'i.ppf' => $this->ppf,
            'i.vpf' => $this->vpf,
            'i.nsc' => $this->nsc,
            'i.ulip' => $this->ulip,
            'i.elss' => $this->elss,
            'i.tution_fees' => $this->tution_fees,
            'i.housing_loan_repayment' => $this->housing_loan_repayment,
            'i.stamp_duty' => $this->stamp_duty,
            'i.infrastructure_bonds' => $this->infrastructure_bonds,
            'i.bank_fixed_deposit' => $this->bank_fixed_deposit,
            'i.post_office_deposit' => $this->post_office_deposit,
            'i.senior_citizen_savings' => $this->senior_citizen_savings,
            'i.sukanya_scheme' => $this->sukanya_scheme,
            'i.others' => $this->others,
            'i.pension_funds' => $this->pension_funds,
            'i.central_gov_pension_scheme' => $this->central_gov_pension_scheme,
            'i.national_pension_scheme' => $this->national_pension_scheme,
            'i.medical_individual' => $this->medical_individual,
            'i.medical_parents' => $this->medical_parents,
            'i.health_check_up' => $this->health_check_up,
            'i.interest_on_loan' => $this->interest_on_loan,
            'i.deduction_on_deposits' => $this->deduction_on_deposits,
            'i.other_deductions' => $this->other_deductions,
            'i.previous_income' => $this->previous_income,
            'i.previous_pf' => $this->previous_pf,
            'i.previous_pt' => $this->previous_pt,
            'i.previous_tds' => $this->previous_tds,
            'i.income_from_other_source' => $this->income_from_other_source,
            'i.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'i.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'i.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'e.full_name',
            $this->employee_id
        ])
            ->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
