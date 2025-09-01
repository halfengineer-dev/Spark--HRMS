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
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\payroll\models\SalarySheet;
use Yii;

/**
 * This is the model class for table "tbl_employee_tax".
 *
 * @property integer $id
 * @property integer $employee_id
 * @property integer $taxable_amount
 * @property integer $total_tax
 * @property string $year
 * @property integer $apr
 * @property integer $may
 * @property integer $jun
 * @property integer $jul
 * @property integer $aug
 * @property integer $sep
 * @property integer $oct
 * @property integer $nov
 * @property integer $dec
 * @property integer $jan
 * @property integer $feb
 * @property integer $mar
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Profile $employee
 */
class Tax extends \app\components\TActiveRecord
{

    public $month_arr = [
        'apr',
        'may',
        'jun',
        'jul',
        'aug',
        'sep',
        'oct',
        'nov',
        'dec',
        'jan',
        'feb',
        'mar'
    ];

    public function __toString()
    {
        return (string) $this->employee . ' : ' . $this->year;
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
    public static function getStateWorkflow()
    {
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ],

        ];
    }

    public function getActionOptions()
    {
        $states = self::getStateOptions();
        $allowed_states = [];
        foreach (self::getStateWorkflow()[$this->state_id] as $id) {
            $allowed_states[$id] = $states[$id];
        }
        return $allowed_states;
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
        } else {
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%ytd_tax}}';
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
                    'employee_id',
                    'year',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'employee_id',
                    'taxable_amount',
                    'total_tax',
                    'apr',
                    'may',
                    'jun',
                    'jul',
                    'aug',
                    'sep',
                    'oct',
                    'nov',
                    'dec',
                    'jan',
                    'feb',
                    'mar',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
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
                    'year'
                ],
                'trim'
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
            'employee_id' => Yii::t('app', 'Employee'),
            'taxable_amount' => Yii::t('app', 'Taxable Amount'),
            'total_tax' => Yii::t('app', 'Total Tax'),
            'year' => Yii::t('app', 'Financial Year'),
            'apr' => Yii::t('app', 'April'),
            'may' => Yii::t('app', 'May'),
            'jun' => Yii::t('app', 'June'),
            'jul' => Yii::t('app', 'July'),
            'aug' => Yii::t('app', 'August'),
            'sep' => Yii::t('app', 'September'),
            'oct' => Yii::t('app', 'October'),
            'nov' => Yii::t('app', 'November'),
            'dec' => Yii::t('app', 'December'),
            'jan' => Yii::t('app', 'January'),
            'feb' => Yii::t('app', 'February'),
            'mar' => Yii::t('app', 'March'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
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
        $json['employee_id'] = $this->employee_id;
        $json['taxable_amount'] = $this->taxable_amount;
        $json['total_tax'] = $this->total_tax;
        $json['year'] = $this->year;
        $json['apr'] = $this->apr;
        $json['may'] = $this->may;
        $json['jun'] = $this->jun;
        $json['jul'] = $this->jul;
        $json['aug'] = $this->aug;
        $json['sep'] = $this->sep;
        $json['oct'] = $this->oct;
        $json['nov'] = $this->nov;
        $json['dec'] = $this->dec;
        $json['jan'] = $this->jan;
        $json['feb'] = $this->feb;
        $json['mar'] = $this->mar;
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
        for ($i = 0; $i < $count; $i++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->employee_id = 1;
            $model->taxable_amount = $faker->text(10);
            $model->total_tax = $faker->text(10);
            $model->year = $faker->text(10);
            $model->apr = $faker->text(10);
            $model->may = $faker->text(10);
            $model->jun = $faker->text(10);
            $model->jul = $faker->text(10);
            $model->aug = $faker->text(10);
            $model->sep = $faker->text(10);
            $model->oct = $faker->text(10);
            $model->nov = $faker->text(10);
            $model->dec = $faker->text(10);
            $model->jan = $faker->text(10);
            $model->feb = $faker->text(10);
            $model->mar = $faker->text(10);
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

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->taxable_amount = isset($item['taxable_amount']) ? $item['taxable_amount'] : $faker->text(10);

            $model->total_tax = isset($item['total_tax']) ? $item['total_tax'] : $faker->text(10);

            $model->year = isset($item['year']) ? $item['year'] : $faker->text(10);

            $model->apr = isset($item['apr']) ? $item['apr'] : $faker->text(10);

            $model->may = isset($item['may']) ? $item['may'] : $faker->text(10);

            $model->jun = isset($item['jun']) ? $item['jun'] : $faker->text(10);

            $model->jul = isset($item['jul']) ? $item['jul'] : $faker->text(10);

            $model->aug = isset($item['aug']) ? $item['aug'] : $faker->text(10);

            $model->sep = isset($item['sep']) ? $item['sep'] : $faker->text(10);

            $model->oct = isset($item['oct']) ? $item['oct'] : $faker->text(10);

            $model->nov = isset($item['nov']) ? $item['nov'] : $faker->text(10);

            $model->dec = isset($item['dec']) ? $item['dec'] : $faker->text(10);

            $model->jan = isset($item['jan']) ? $item['jan'] : $faker->text(10);

            $model->feb = isset($item['feb']) ? $item['feb'] : $faker->text(10);

            $model->mar = isset($item['mar']) ? $item['mar'] : $faker->text(10);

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

    public function getInvestment()
    {
        return $this->hasOne(Investment::class, [
            'year' => 'year',
            'employee_id' => 'employee_id'
        ]);
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }

    public static function getAddVisibility()
    {
        if (User::isAdmin()) {
            return true;
        }
        $last_investment = Investment::find()->where([
            'employee_id' => User::getCurrentUser()
        ])
            ->orderBy('id DESC')
            ->one();
        if ($last_investment) {
            if (in_array(date('m'), [
                '1',
                '2',
                '3'
            ])) {
                $current_year = date('Y', strtotime('-1 year')) . '-' . date('Y');
            } else {
                $current_year = date('Y') . '-' . date('Y', strtotime('+1 year'));
            }
            if ($last_investment->year == $current_year) {
                return false;
            }
        }
        return true;
    }

    public static function calculateTax($investment)
    {
        $setting = Setting::findActive()->one();

        $tax = $investment->tax;

        if ($tax == null) {

            $tax = new self();
            $tax->employee_id = $investment->employee_id;
            $tax->year = $investment->year;
        }

        $package = $investment->employee->currentPackage;

        // 1. HRA deductions
        $hra_deduction = $tax->getHraDeduction($package);

        // 2. Other deductions
        if ($investment == null) {
            $other_deductions = 0;
        } else {
            // deductions added by employee in investment
            $other_deductions = $investment->getOtherDeductionsSum();
        }

        // deductions of PF,PT and Insurance from employee Package
        $other_deductions += $tax->getFixedDeductionsFromPackage($package);

        // 3. Standard deduction
        $standard_deduction = ($setting) ? $setting->std_deduction : 50000;

        // 4. Total salary
        $total_salary = $tax->getTotalIncome($package, $investment);
        // $package->gross * 12;

        if ($investment) {
            $total_salary += $investment->getOtherIncomes();
        }

        // 5. Calculate taxable amount
        $taxable_income = round($total_salary - ($hra_deduction + $other_deductions + $standard_deduction));
        $tax_amount = 0;

        // if income greater than min. rebate amount
        $min_rebate_amount = ($setting) ? $setting->min_rebate : 50000;
        if ($taxable_income > $min_rebate_amount) {
            $tax_amount = $tax->getTaxAmount($taxable_income)['total_tax'];
        }

        // 6. Adding SES charge
        $tax_amount += (($setting) ? ($setting->ses_charge / 100) : 0.04) * $tax_amount;

        // 7.Deducting previous TDS (if any)yes

        if ($investment) {
            $tax_amount -= $investment->previous_tds;
        }

        $tax->taxable_amount = $taxable_income;
        $tax->total_tax = round($tax_amount);

        // financial year
        $monthEndTime = strtotime('-10 days');
        $curr_month = date('m', $monthEndTime);
        $current_month = strtolower(date('M', $monthEndTime));

        // tax amount divided in months
        if ($curr_month > 3) {
            $subMonth = 12 - $curr_month + 4;
        } else {
            $subMonth = 4 - $curr_month;
        }
        $user = $investment->employee->user;
        if ($investment->employee->getIsUserExitInProgress() || $user->state_id == User::STATE_DELETED) {
            self::log('state_id == getIsUserExitInProgress or User::STATE_DELETED');
            $subMonth = 1;
        }
        $tax_per_month = round($tax->total_tax / $subMonth);

        $index = array_search($current_month, $tax->month_arr);
        for ($i = 0; $i < $index; $i++) {
            $attr = $tax->month_arr[$i];
            $tax->$attr = 0;
        }
        $end = $index + $subMonth;
        for ($i = $index; $i < $end; $i++) {
            if (isset($tax->month_arr[$i])) {
                $attr = $tax->month_arr[$i];
                $tax->$attr = $tax_per_month;
            }
        }
        if (! $tax->save()) {
            echo (get_called_class() . ':' . $tax->getErrorsString());
            exit();
        }
        return $tax;
    }

    public static function getTaxAmount($income)
    {
        $setting = Setting::findActive()->one();
        $left_income = 0;
        $data = [];

        // 0-2.5 Lakh slab
        $tax_per = ($setting) ? ($setting->level_one_rate / 100) : 0;
        if ($income < 250000) {
            $tax = $tax_per * $income;
            $data['first'] = $tax;
            $data['total_tax'] = $tax;
            return $data;
        } else {
            $tax = $tax_per * 250000;
            $left_income = $income - 250000;
            $data['first'] = $tax;
        }

        // 2.5-5 lakh slab
        $tax_per = ($setting) ? ($setting->level_two_rate / 100) : 0.05;
        if ($left_income < 250000) {
            $tax += $tax_per * $left_income;
            $data['second'] = $tax_per * $left_income;
            $data['total_tax'] = $tax;
            return $data;
        } else {
            $tax += $tax_per * 250000;
            $left_income = $left_income - 250000;
            $data['second'] = $tax_per * 250000;
        }

        // 5-10 lakh Slab
        $tax_per = ($setting) ? ($setting->level_three_rate / 100) : 0.2;
        if ($left_income < 500000) {
            $tax += $tax_per * $left_income;
            $data['third'] = $tax_per * $left_income;
            $data['total_tax'] = $tax;
            return $data;
        } else {
            $tax += $tax_per * 500000;
            $left_income = $left_income - 500000;
            $data['third'] = $tax_per * 500000;
        }

        // Above 10 Lakh
        $tax_per = ($setting) ? ($setting->level_four_rate / 100) : 0.3;
        $tax += $tax_per * $left_income;
        $data['fourth'] = $tax_per * $left_income;
        $data['total_tax'] = $tax;
        return $data;
    }

    public function getFixedDeductionsFromPackage($package)
    {
        $data = $this->getPaidSalaries();
        $pt = $data['query']->sum('pt');
        $pf = $data['query']->sum('employee_pf');
        $insurance = $data['query']->sum('insurance');
        $total_salary_deductions = $pt + $pf + $insurance;
        $toal_expected_deductions = ($package->pf * $data['no_of_months']) + ($package->pt * $data['no_of_months']) + ($package->insurance * $data['no_of_months']);
        $deductions = ($total_salary_deductions + $toal_expected_deductions);
        return $deductions;
    }

    public function getTotalIncome($package, $investment = null)
    {
        $data = $this->getPaidSalaries();
        $total_paid_gross = 0;
        foreach ($data['query']->each() as $query) {
            $total_paid_gross += self::getSalaryGross($query->id);
        }
        $total_expected_gross = $package->gross * $data['no_of_months'];
        $total_salary = $total_expected_gross + $total_paid_gross;
        if ($investment) {
            $total_salary += $investment->getOtherIncomes();
        }
        return $total_salary;
    }

    public function getPaidSalaries()
    {
        list($startyear, $endYear) = explode('-', $this->year);

        $strtDate = $startyear . '-04';
        $endDate = $endYear . '-03';

        $paid_salaries = SalarySheet::find()->where([
            'employee_id' => $this->employee_id
        ])->andWhere([
            'between',
            'month',
            $strtDate,
            $endDate
        ]);

        $last_salary_month = date('Y-m');
        if ($paid_salaries->count() != 0) {
            $last_salary_month = $paid_salaries->orderBy('id DESC')->one()->month;
            $month_diff = date_diff(date_create($endDate), date_create($last_salary_month));

            if ($month_diff->d == 28) {
                $no_of_months = $month_diff->m + 1;
            } else {
                $no_of_months = $month_diff->m;
            }
        } else {
            $no_of_months = 0;
        }

        $data['start'] = $strtDate;
        $data['end'] = $endDate;
        $data['query'] = $paid_salaries;
        $data['no_of_months'] = $paid_salaries->count();
        $data['last_salary_month'] = $last_salary_month;
        return $data;
    }

    public function getTotalDeductions()
    {
        $setting = Setting::findActive()->one();
        $package = $this->employee->currentPackage;
        $investment = Investment::findActive()->andWhere([
            'employee_id' => $this->employee_id
        ])->one();
        $total_deduction = 0;
        $hra_deduction = self::getHraDeduction($package->id);

        // 2. Other deductions
        if ($investment == null) {
            $other_deductions = 0;
        } else {
            // deductions added by employee in investment
            $other_deductions = $investment->getOtherDeductionsSum();
        }

        // deductions of PF,PT and Insurance from employee Package
        $other_deductions += self::getFixedDeductionsFromPackage($package->id);

        // 3. Standard deduction
        $standard_deduction = ($setting) ? $setting->std_deduction : 50000;
        $total_deduction = ($hra_deduction + $other_deductions + $standard_deduction);
        return $total_deduction;
    }

    public function getHraDeduction($package)
    {
        $investment = $this->investment;

        $amount = 0;
        $hra_deduction = 0;
        if ($investment && ($investment->total_house_rent != 0)) {
            $hra = $package->hra * 12;
            $basic40 = ($package->basic * 12) * 0.4; // 40% of basic
            $paid_hra = $investment->total_house_rent;
            $basic10 = ($package->basic * 12) * 0.1; // 10% of basic
            $amount = $paid_hra - $basic10;
            if ($amount < 0) {
                $amount = 0;
            }

            // finding smallest value among three for hra deduction
            if ($hra <= $basic40 && $hra <= $amount) {
                $hra_deduction = $hra;
            } else if ($basic40 <= $hra && $basic40 <= $amount) {
                $hra_deduction = $basic40;
            } else {
                $hra_deduction = $amount;
            }
        }

        return $hra_deduction;
    }

    public function getEmployeeSalaryPackage($month_id)
    {
        $query = SalarySheet::find()->where([
            'employee_id' => $this->employee_id
        ])
            ->andWhere([
                'month' => $month_id
            ])
            ->orderBy('id desc');
        return $query->one();
    }

    public static function getLast12Months($month_id = null)
    {
        $years = explode('-', $month_id);
        $year = $years[1];

        $date = new \DateTime(date($year . '-03'));

        $date->modify('-' . 1 . 'years');

        $months = [];
        for ($i = 0; $i < 12; $i++) {
            $date->modify('+1 months');
            $months[] = $date->format('Y-m');
        }

        /*
         * if ($month_id) {
         * return array_search($month_id, $months);
         * }
         */

        return $months;
    }

    public function getTaxValue($month_id)
    {
        $value = $this->month_arr[$month_id];
        return $this->$value;
    }

    public static function getSalaryGross($salary_sheet)
    {
        $gross = 0;
        if ($salary_sheet) {
            $basic = (! empty($salary_sheet->basic)) ? $salary_sheet->basic : 0;
            $hra = (! empty($salary_sheet->hra)) ? $salary_sheet->hra : 0;
            $special_allowance = (! empty($salary_sheet->special_allowance)) ? $salary_sheet->special_allowance : 0;
            $conveyance_allowance = (! empty($salary_sheet->conveyance_allowance)) ? $salary_sheet->conveyance_allowance : 0;
            $medical = (! empty($salary_sheet->medical)) ? $salary_sheet->medical : 0;
            $other_reimbursement = (! empty($salary_sheet->other_reimbursement)) ? $salary_sheet->other_reimbursement : 0;
            $gross = $basic + $hra + $special_allowance;
            $gross += $conveyance_allowance + $medical + $other_reimbursement;
        }
        return $gross;
    }

    public static function getExportColumns()
    {
        return [
            [
                'class' => 'yii\grid\SerialColumn',
                'header' => '<a>S.No.<a/>'
            ],
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('employee_id');
                }
            ],
            'year',
            [
                'label' => 'Total Income',
                'format' => 'raw',
                'value' => function ($data) {
                    $package = $data->employee->currentPackage;
                    $investment = Investment::findActive()->andWhere([
                        'employee_id' => $data->employee_id
                    ])->one();
                    $total_salary = $data->getTotalIncome($package, $investment);

                    if ($investment) {
                        $total_salary += $investment->getOtherIncomes();
                    }
                    return $total_salary;
                }
            ],
            [
                'label' => 'HRA Deductions',
                'format' => 'raw',
                'value' => function ($data) {
                    $package = $data->employee->currentPackage;
                    return $data->getHraDeduction($package->id);
                }
            ],
            [
                'label' => 'Other Deductions',
                'format' => 'raw',
                'value' => function ($data) {
                    $investment = Investment::findActive()->andWhere([
                        'employee_id' => $data->employee_id
                    ])->one();
                    $package = $data->employee->currentPackage;
                    if ($investment == null) {
                        $other_deductions = 0;
                    } else {
                        $other_deductions = $investment->getOtherDeductionsSum();
                    }
                    $other_deductions += $data->getFixedDeductionsFromPackage($package->id);
                    return $other_deductions;
                }
            ],
            [
                'label' => 'Standard Deductions',
                'format' => 'raw',
                'value' => function ($data) {
                    $setting = Setting::findActive()->one();
                    return ($setting) ? $setting->std_deduction : 50000;
                }
            ],
            [
                'label' => 'HR Paid',
                'format' => 'raw',
                'value' => function ($data) {
                    $investment = Investment::findActive()->andWhere([
                        'employee_id' => $data->employee_id
                    ])->one();
                    return ($investment) ? $investment->total_house_rent : 0;
                }
            ],
            'taxable_amount',
            [
                'label' => '0-2.5 Lakh',
                'format' => 'raw',
                'value' => function ($data) {
                    $tax_amount = self::getTaxAmount($data->taxable_amount);
                    return isset($tax_amount['first']) ? $tax_amount['first'] : 0;
                }
            ],
            [
                'label' => '2.5-5 Lakh',
                'format' => 'raw',
                'value' => function ($data) {
                    $tax_amount = self::getTaxAmount($data->taxable_amount);
                    return isset($tax_amount['second']) ? $tax_amount['second'] : 0;
                }
            ],
            [
                'label' => '5-10 Lakh',
                'format' => 'raw',
                'value' => function ($data) {
                    $tax_amount = self::getTaxAmount($data->taxable_amount);
                    return isset($tax_amount['third']) ? $tax_amount['third'] : 0;
                }
            ],
            [
                'label' => 'Above 10 Lakh',
                'format' => 'raw',
                'value' => function ($data) {
                    $tax_amount = self::getTaxAmount($data->taxable_amount);
                    return isset($tax_amount['fourth']) ? $tax_amount['fourth'] : 0;
                }
            ],

            'total_tax',
            'apr',
            'may',
            'jun',
            'jul',
            'aug',
            'sep',
            'oct',
            'nov',
            'dec',
            'jan',
            'feb',
            'mar'
        ];
    }
}
