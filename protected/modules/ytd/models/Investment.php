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
namespace app\modules\ytd\models;

use app\models\User;
use app\modules\employee\models\Profile;
use Yii;

/**
 * This is the model class for table "tbl_employee_investment".
 *
 * @property integer $id
 * @property string $year
 * @property integer $scheme_type_id
 * @property integer $total_house_rent
 * @property string $landlord_name
 * @property string $landlord_pan
 * @property integer $lta_total
 * @property integer $housing_loan_interest
 * @property integer $lic
 * @property integer $pf
 * @property integer $ppf
 * @property integer $vpf
 * @property integer $nsc
 * @property integer $ulip
 * @property integer $elss
 * @property integer $tution_fees
 * @property integer $housing_loan_repayment
 * @property integer $stamp_duty
 * @property integer $infrastructure_bonds
 * @property integer $bank_fixed_deposit
 * @property integer $post_office_deposit
 * @property integer $senior_citizen_savings
 * @property integer $sukanya_scheme
 * @property integer $others
 * @property integer $pension_funds
 * @property integer $central_gov_pension_scheme
 * @property integer $national_pension_scheme
 * @property integer $medical_individual
 * @property integer $medical_parents
 * @property integer $health_check_up
 * @property integer $interest_on_loan
 * @property integer $deduction_on_deposits
 * @property integer $other_deductions
 * @property integer $previous_income
 * @property integer $previous_pf
 * @property integer $previous_pt
 * @property integer $previous_tds
 * @property integer $income_from_other_source
 * @property integer $employee_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Profile $employee
 */
class Investment extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->employee . ' Scheme-' . $this->getSchemeType() . ':' . $this->year;
    }

    public static function getSchemeTypeOptions()
    {
        return [
            self::SCHEME_TYPE_NEW => "New",
            self::SCHEME_TYPE_OLD => "Old"
        ];
    }

    public function getSchemeType()
    {
        $list = self::getSchemeTypeOptions();
        return isset($list[$this->scheme_type_id]) ? $list[$this->scheme_type_id] : 'Not Defined';
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const SCHEME_TYPE_NEW = 0;

    const SCHEME_TYPE_OLD = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "Deactivate",
            self::STATE_ACTIVE => "Activate",
            self::STATE_DELETED => "Delete"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        } else {}
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%ytd_investment}}';
    }

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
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
                    'employee_id',
                    'year',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'year'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'year'
                ],
                'unique',
                'targetAttribute' => [
                    'year',
                    'employee_id'
                ]
            ],
            [
                [
                    'landlord_name',
                    'landlord_pan'
                ],
                'string',
                'max' => 255
            ],
            [
                [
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
                    'other_deductions'
                ],
                'checkMaxLimit'
            ],
            [
                [
                    'total_house_rent'
                ],
                'checkPanRequired'
            ],
            [
                [
                    'created_by_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'employee_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Profile::class,
                'targetAttribute' => [
                    'employee_id' => 'id'
                ]
            ],
            [
                [
                    'landlord_name',
                    'landlord_pan'
                ],
                'trim'
            ],
            [
                [
                    'scheme_type_id'
                ],
                'in',
                'range' => array_keys(self::getSchemeTypeOptions())
            ],
            [
                [
                    'landlord_name'
                ],
                'app\components\validators\TNameValidator'
            ],
            [
                [
                    'landlord_pan'
                ],
                'app\components\validators\TPanNumberValidator'
            ],
            [
                [
                    'type_id'
                ],
                'in',
                'range' => array_keys(self::getTypeOptions())
            ],
            [
                [
                    'state_id'
                ],
                'in',
                'range' => array_keys(self::getStateOptions())
            ]
        ];
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'year' => Yii::t('app', 'Financial Year'),
            'scheme_type_id' => Yii::t('app', 'Tax Scheme Type'),
            'total_house_rent' => Yii::t('app', 'Total House Rent Paid'),
            'landlord_name' => Yii::t('app', 'Landlord Name'),
            'landlord_pan' => Yii::t('app', 'Landlord Pan'),
            'lta_total' => Yii::t('app', 'Total LTA'),
            'housing_loan_interest' => Yii::t('app', 'Interest on Housing Loan'),
            'lic' => Yii::t('app', 'Life Insurance Premium(LIC)'),
            'pf' => Yii::t('app', 'Provident Fund(PF)'),
            'ppf' => Yii::t('app', 'Public Provident Fund(PPF)'),
            'vpf' => Yii::t('app', 'Voluntary Provident Fund(VPF)'),
            'nsc' => Yii::t('app', 'National Savings Certificate(NSC)'),
            'ulip' => Yii::t('app', 'Unit Linked Insurance Policy(ULIP)'),
            'elss' => Yii::t('app', 'Equity Linked Savings Scheme(ELSS)'),
            'tution_fees' => Yii::t('app', 'Payment for Tution Fees for Children'),
            'housing_loan_repayment' => Yii::t('app', 'Principal Repayment on Housing Loan'),
            'stamp_duty' => Yii::t('app', 'Stamp Duty,Registration charges for Buying House'),
            'infrastructure_bonds' => Yii::t('app', 'Infrastructure Bonds'),
            'bank_fixed_deposit' => Yii::t('app', 'Bank Fixed Deposit'),
            'post_office_deposit' => Yii::t('app', 'Post Office Term Deposit'),
            'senior_citizen_savings' => Yii::t('app', 'Senior Citizen Savings Scheme'),
            'sukanya_scheme' => Yii::t('app', 'Sukanya Samriddhi Account Scheme'),
            'others' => Yii::t('app', 'Others'),
            'pension_funds' => Yii::t('app', 'Contribution to Pension Funds'),
            'central_gov_pension_scheme' => Yii::t('app', 'Contribution to Central Gov. Pension Scheme'),
            'national_pension_scheme' => Yii::t('app', 'Contribution to National Pension Scheme'),
            'medical_individual' => Yii::t('app', 'Medical Insurance Premium(Individual,Spouse & Children)'),
            'medical_parents' => Yii::t('app', 'Medical Insurance Premium(Parents)'),
            'health_check_up' => Yii::t('app', 'Preventive Health Check Up'),
            'interest_on_loan' => Yii::t('app', 'Interest for Higher Education Loan'),
            'deduction_on_deposits' => Yii::t('app', 'Deduction On Deposits in savings account'),
            'other_deductions' => Yii::t('app', 'Other Deductions'),
            'previous_income' => Yii::t('app', 'Previous Income after exemptions'),
            'previous_pf' => Yii::t('app', 'Previous Provident Fund(PF)'),
            'previous_pt' => Yii::t('app', 'Previous Professional Tax(PT)'),
            'previous_tds' => Yii::t('app', 'Previous Tax Deducted At Source(TDS)'),
            'income_from_other_source' => Yii::t('app', 'Income From Other Sources'),
            'employee_id' => Yii::t('app', 'Employee'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    public function checkMaxLimit()
    {
        if ($this->housing_loan_interest > 200000) {
            $this->addError('housing_loan_interest', 'Max 200000/- allowed.');
        }
        if ($this->medical_individual > 25000) {
            $this->addError('medical_individual', 'Max 25000/- allowed.');
        }
        if ($this->medical_parents > 25000) {
            $this->addError('medical_parents', 'Max 25000/- allowed.');
        }
        if ($this->health_check_up > 5000) {
            $this->addError('health_check_up', 'Max 5000/- allowed.');
        }
        if ($this->deduction_on_deposits > 10000) {
            $this->addError('deduction_on_deposits', 'Max 10000/- allowed.');
        }

        $total_80C_deductions = $this->lic + $this->pf + $this->ppf + $this->vpf + $this->nsc + $this->ulip;
        $total_80C_deductions += $this->elss + $this->tution_fees + $this->housing_loan_repayment + $this->stamp_duty;
        $total_80C_deductions += $this->infrastructure_bonds + $this->bank_fixed_deposit + $this->post_office_deposit + $this->senior_citizen_savings;
        $total_80C_deductions += $this->sukanya_scheme + $this->others + $this->pension_funds + $this->central_gov_pension_scheme;
        if ($total_80C_deductions > 150000) {
            return $this->addError('lic', 'Total of 150000/- allowed for 80C deductions.');
        }
    }

    public function checkPanRequired()
    {
        if ($this->total_house_rent > 100000) {
            if (empty($this->landlord_name)) {
                $this->addError('landlord_name', 'Landlord name is required for house rent greater than 1 Lakh');
            }
            if (empty($this->landlord_pan)) {
                $this->addError('landlord_pan', 'Landlord PAN is required for house rent greater than 1 Lakh');
            }
            return true;
        }
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    public function getTax()
    {
        return $this->hasOne(Tax::class, [
            'year' => 'year',
            'employee_id' => 'employee_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployee()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'employee_id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['feeds'] = [
            'feeds',
            'Feed',
            'model_id'
        ];
        return $relations;
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['employee_id'] = [
            'employee',
            'Profile',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here

        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        // TODO : start here

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['year'] = $this->year;
        $json['scheme_type_id'] = $this->scheme_type_id;
        $json['total_house_rent'] = $this->total_house_rent;
        $json['landlord_name'] = $this->landlord_name;
        $json['landlord_pan'] = $this->landlord_pan;
        $json['lta_total'] = $this->lta_total;
        $json['housing_loan_interest'] = $this->housing_loan_interest;
        $json['lic'] = $this->lic;
        $json['pf'] = $this->pf;
        $json['ppf'] = $this->ppf;
        $json['vpf'] = $this->vpf;
        $json['nsc'] = $this->nsc;
        $json['ulip'] = $this->ulip;
        $json['elss'] = $this->elss;
        $json['tution_fees'] = $this->tution_fees;
        $json['housing_loan_repayment'] = $this->housing_loan_repayment;
        $json['stamp_duty'] = $this->stamp_duty;
        $json['infrastructure_bonds'] = $this->infrastructure_bonds;
        $json['bank_fixed_deposit'] = $this->bank_fixed_deposit;
        $json['post_office_deposit'] = $this->post_office_deposit;
        $json['senior_citizen_savings'] = $this->senior_citizen_savings;
        $json['sukanya_scheme'] = $this->sukanya_scheme;
        $json['others'] = $this->others;
        $json['pension_funds'] = $this->pension_funds;
        $json['central_gov_pension_scheme'] = $this->central_gov_pension_scheme;
        $json['national_pension_scheme'] = $this->national_pension_scheme;
        $json['medical_individual'] = $this->medical_individual;
        $json['medical_parents'] = $this->medical_parents;
        $json['health_check_up'] = $this->health_check_up;
        $json['interest_on_loan'] = $this->interest_on_loan;
        $json['deduction_on_deposits'] = $this->deduction_on_deposits;
        $json['other_deductions'] = $this->other_deductions;
        $json['previous_income'] = $this->previous_income;
        $json['previous_pf'] = $this->previous_pf;
        $json['previous_pt'] = $this->previous_pt;
        $json['previous_tds'] = $this->previous_tds;
        $json['income_from_other_source'] = $this->income_from_other_source;
        $json['employee_id'] = $this->employee_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // createdBy
            $list = $this->createdBy;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['createdBy'] = $relationData;
            } else {
                $json['createdBy'] = $list;
            }
            // employee
            $list = $this->employee;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['employee'] = $relationData;
            } else {
                $json['employee'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/ytd/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->scheme_type_id = 0;
            $model->total_house_rent = $faker->text(10);
            $model->landlord_name = $faker->name;
            $model->landlord_pan = $faker->text(10);
            $model->lta_total = $faker->text(10);
            $model->housing_loan_interest = $faker->text(10);
            $model->lic = $faker->text(10);
            $model->pf = $faker->text(10);
            $model->ppf = $faker->text(10);
            $model->vpf = $faker->text(10);
            $model->nsc = $faker->text(10);
            $model->ulip = $faker->text(10);
            $model->elss = $faker->text(10);
            $model->tution_fees = $faker->text(10);
            $model->housing_loan_repayment = $faker->text(10);
            $model->stamp_duty = $faker->text(10);
            $model->infrastructure_bonds = $faker->text(10);
            $model->bank_fixed_deposit = $faker->text(10);
            $model->post_office_deposit = $faker->text(10);
            $model->senior_citizen_savings = $faker->text(10);
            $model->sukanya_scheme = $faker->text(10);
            $model->others = $faker->text(10);
            $model->pension_funds = $faker->text(10);
            $model->central_gov_pension_scheme = $faker->text(10);
            $model->national_pension_scheme = $faker->text(10);
            $model->medical_individual = $faker->text(10);
            $model->medical_parents = $faker->text(10);
            $model->health_check_up = $faker->text(10);
            $model->interest_on_loan = $faker->text(10);
            $model->deduction_on_deposits = $faker->text(10);
            $model->other_deductions = $faker->text(10);
            $model->previous_income = $faker->text(10);
            $model->previous_pf = $faker->text(10);
            $model->previous_pt = $faker->text(10);
            $model->previous_tds = $faker->text(10);
            $model->income_from_other_source = $faker->text(10);
            $model->employee_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->save();
        }
    }

    public static function addData($data)
    {
        if (self::find()->count() != 0) {
            return;
        }

        $faker = \Faker\Factory::create();
        foreach ($data as $item) {
            $model = new self();
            $model->loadDefaultValues();

            $model->scheme_type_id = isset($item['scheme_type_id']) ? $item['scheme_type_id'] : 0;

            $model->total_house_rent = isset($item['total_house_rent']) ? $item['total_house_rent'] : $faker->text(10);

            $model->landlord_name = isset($item['landlord_name']) ? $item['landlord_name'] : $faker->name;

            $model->landlord_pan = isset($item['landlord_pan']) ? $item['landlord_pan'] : $faker->text(10);

            $model->lta_total = isset($item['lta_total']) ? $item['lta_total'] : $faker->text(10);

            $model->housing_loan_interest = isset($item['housing_loan_interest']) ? $item['housing_loan_interest'] : $faker->text(10);

            $model->lic = isset($item['lic']) ? $item['lic'] : $faker->text(10);

            $model->pf = isset($item['pf']) ? $item['pf'] : $faker->text(10);

            $model->ppf = isset($item['ppf']) ? $item['ppf'] : $faker->text(10);

            $model->vpf = isset($item['vpf']) ? $item['vpf'] : $faker->text(10);

            $model->nsc = isset($item['nsc']) ? $item['nsc'] : $faker->text(10);

            $model->ulip = isset($item['ulip']) ? $item['ulip'] : $faker->text(10);

            $model->elss = isset($item['elss']) ? $item['elss'] : $faker->text(10);

            $model->tution_fees = isset($item['tution_fees']) ? $item['tution_fees'] : $faker->text(10);

            $model->housing_loan_repayment = isset($item['housing_loan_repayment']) ? $item['housing_loan_repayment'] : $faker->text(10);

            $model->stamp_duty = isset($item['stamp_duty']) ? $item['stamp_duty'] : $faker->text(10);

            $model->infrastructure_bonds = isset($item['infrastructure_bonds']) ? $item['infrastructure_bonds'] : $faker->text(10);

            $model->bank_fixed_deposit = isset($item['bank_fixed_deposit']) ? $item['bank_fixed_deposit'] : $faker->text(10);

            $model->post_office_deposit = isset($item['post_office_deposit']) ? $item['post_office_deposit'] : $faker->text(10);

            $model->senior_citizen_savings = isset($item['senior_citizen_savings']) ? $item['senior_citizen_savings'] : $faker->text(10);

            $model->sukanya_scheme = isset($item['sukanya_scheme']) ? $item['sukanya_scheme'] : $faker->text(10);

            $model->others = isset($item['others']) ? $item['others'] : $faker->text(10);

            $model->pension_funds = isset($item['pension_funds']) ? $item['pension_funds'] : $faker->text(10);

            $model->central_gov_pension_scheme = isset($item['central_gov_pension_scheme']) ? $item['central_gov_pension_scheme'] : $faker->text(10);

            $model->national_pension_scheme = isset($item['national_pension_scheme']) ? $item['national_pension_scheme'] : $faker->text(10);

            $model->medical_individual = isset($item['medical_individual']) ? $item['medical_individual'] : $faker->text(10);

            $model->medical_parents = isset($item['medical_parents']) ? $item['medical_parents'] : $faker->text(10);

            $model->health_check_up = isset($item['health_check_up']) ? $item['health_check_up'] : $faker->text(10);

            $model->interest_on_loan = isset($item['interest_on_loan']) ? $item['interest_on_loan'] : $faker->text(10);

            $model->deduction_on_deposits = isset($item['deduction_on_deposits']) ? $item['deduction_on_deposits'] : $faker->text(10);

            $model->other_deductions = isset($item['other_deductions']) ? $item['other_deductions'] : $faker->text(10);

            $model->previous_income = isset($item['previous_income']) ? $item['previous_income'] : $faker->text(10);

            $model->previous_pf = isset($item['previous_pf']) ? $item['previous_pf'] : $faker->text(10);

            $model->previous_pt = isset($item['previous_pt']) ? $item['previous_pt'] : $faker->text(10);

            $model->previous_tds = isset($item['previous_tds']) ? $item['previous_tds'] : $faker->text(10);

            $model->income_from_other_source = isset($item['income_from_other_source']) ? $item['income_from_other_source'] : $faker->text(10);

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }
        if ($this->hasAttribute('employee_id') && $this->employee_id == Yii::$app->user->id) {
            return true;
        }
        if ((User::hasDepartment('HR') || User::hasDepartment('Finance')) && User::hasRankGreaterThan(5000)) {
            return true;
        }
        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($this->state_id == self::STATE_ACTIVE) {
            Tax::calculateTax($this);
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function getOtherDeductionsSum()
    {
        $total_deduction = $this->housing_loan_interest + $this->lic + $this->pf + $this->ppf + $this->vpf;
        $total_deduction += $this->nsc + $this->ulip + $this->elss + $this->tution_fees + $this->housing_loan_repayment;
        $total_deduction += $this->stamp_duty + $this->infrastructure_bonds + $this->bank_fixed_deposit + $this->post_office_deposit;
        $total_deduction += $this->senior_citizen_savings + $this->sukanya_scheme + $this->others + $this->pension_funds + $this->central_gov_pension_scheme;
        $total_deduction += $this->national_pension_scheme + $this->medical_individual + $this->medical_parents + $this->health_check_up + $this->interest_on_loan + $this->deduction_on_deposits + $this->other_deductions;
        $total_deduction += $this->previous_pf + $this->previous_pt;
        return $total_deduction;
    }

    public function getOtherIncomes()
    {
        return ($this->previous_income + $this->income_from_other_source);
    }
}
