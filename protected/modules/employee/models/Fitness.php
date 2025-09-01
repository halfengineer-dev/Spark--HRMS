<?php

/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */

namespace app\modules\employee\models;

use app\models\User;
use Yii;
use app\components\TPdfWriter;
use app\components\helpers\TFileHelper;

/**
 * This is the model class for table "tbl_employee_fitness".
 *
 * @property integer $id
 * @property integer $blood_group
 * @property string $allergic_to
 * @property string $bp
 * @property string $sugar
 * @property string $eyesight_left
 * @property string $eyesight_right
 * @property string $disability
 * @property string $major_illness
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $employee_id
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class Fitness extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->getBlood();
    }

    public static function getBloodOptions()
    {
        return [
            "O+",
            "O-",
            "A+",
            "A-",
            "B+",
            "B-",
            "AB+",
            "AB-"
        ];
    }

    public function getBlood()
    {
        $list = self::getBloodOptions();
        return isset($list[$this->blood_group]) ? $list[$this->blood_group] : 'Not Defined';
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

    public function getActionOptions()
    {
        $states = self::getStateOptions();
        $allowed_states = [];
        foreach (self::getStateWorkflow()[$this->state_id] as $id) {
            $allowed_states[$id] = $states[$id];
        }
        return $allowed_states;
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
            ]
        ];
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

    public static function getEmployeeOptions()
    {
        /*
         * return [
         * "TYPE1",
         * "TYPE2",
         * "TYPE3"
         * ];
         */
        return self::listData(Profile::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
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
        return '{{%employee_fitness}}';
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
                    'blood_group',
                    'type_id',
                    'state_id',
                    'employee_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'blood_group',
                    'employee_id',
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
                    'allergic_to',
                    'bp',
                    'sugar',
                    'eyesight_left',
                    'eyesight_right',
                    'disability',
                    'major_illness'
                ],
                'string',
                'max' => 255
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
                    'allergic_to',
                    'bp',
                    'sugar',
                    'eyesight_left',
                    'eyesight_right',
                    'disability',
                    'major_illness'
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
            'blood_group' => Yii::t('app', 'Blood Group'),
            'allergic_to' => Yii::t('app', 'Allergic To'),
            'bp' => Yii::t('app', 'Bp'),
            'sugar' => Yii::t('app', 'Sugar'),
            'eyesight_left' => Yii::t('app', 'Eyesight Left'),
            'eyesight_right' => Yii::t('app', 'Eyesight Right'),
            'disability' => Yii::t('app', 'Disability'),
            'major_illness' => Yii::t('app', 'Major Illness'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'employee_id' => Yii::t('app', 'Employee'),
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

        $relations['id'] = [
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
        if (! User::hasAccess(5000, 'HR')) {
            return false;
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['blood_group'] = $this->blood_group;
        $json['allergic_to'] = $this->allergic_to;
        $json['bp'] = $this->bp;
        $json['sugar'] = $this->sugar;
        $json['eyesight_left'] = $this->eyesight_left;
        $json['eyesight_right'] = $this->eyesight_right;
        $json['disability'] = $this->disability;
        $json['major_illness'] = $this->major_illness;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['employee_id'] = $this->employee_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // createdBy
            $list = $this->createdBy;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['createdBy'] = $relationData;
            } else {
                $json['createdBy'] = $list;
            }
            // employee
            $list = $this->employee;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['employee'] = $relationData;
            } else {
                $json['employee'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/employee/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $group = array_keys(self::getBloodOptions());
        $employee = array_keys(self::getEmployeeOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();
            $model->blood_group = $group[rand(0, count($group) - 1)];
            $model->allergic_to = $faker->text(10);
            $model->bp = $faker->text(10);
            $model->sugar = $faker->text(10);
            $model->eyesight_left = $faker->text(10);
            $model->eyesight_right = $faker->text(10);
            $model->disability = $faker->text(10);
            $model->major_illness = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->employee_id = $employee[rand(0, count($employee) - 1)];

            $model->save();
        }
    }

    public static function addData($data)
    {
        $faker = \Faker\Factory::create();
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();

            $model->blood_group = isset($item['blood_group']) ? $item['blood_group'] : $faker->text(10);

            $model->allergic_to = isset($item['allergic_to']) ? $item['allergic_to'] : $faker->text(10);

            $model->bp = isset($item['bp']) ? $item['bp'] : $faker->text(10);

            $model->sugar = isset($item['sugar']) ? $item['sugar'] : $faker->text(10);

            $model->eyesight_left = isset($item['eyesight_left']) ? $item['eyesight_left'] : $faker->text(10);

            $model->eyesight_right = isset($item['eyesight_right']) ? $item['eyesight_right'] : $faker->text(10);

            $model->disability = isset($item['disability']) ? $item['disability'] : $faker->text(10);

            $model->major_illness = isset($item['major_illness']) ? $item['major_illness'] : $faker->text(10);

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
            $model->save();
        }
    }

    public function getPdfFile($watermark = false)
    {
        $mpdf = new TPdfWriter();
        $content = Yii::$app->view->render('/fitness/export-pdf.php', [
            'model' => $this
        ]);

        $pre_interview = Template::findOne([
            'type_id' => 9
        ]);

        if ($watermark) {
            $mpdf->enableWaterMark('TOXSL');
        }
        $mpdf->WriteHTML($pre_interview->content);

        $footerDescription = "<table name='footer' width=\"1000\">
           <tr>
             <td style='font-size: 20px; padding-bottom: 20px;'>Employee Signature</td>
           </tr>
         </table>";

        $mpdf->SetHTMLFooter($footerDescription);
        $mpdf->AddPage();
        $mpdf->WriteHTML($content);

        $footer = "<table name='footer' width=\"1000\">
           <tr>
             <td style='font-size: 20px; padding-bottom: 20px;'>Signature of the candidate<br><br> Date:_____________</td>
             <td style='font-size: 20px; padding-bottom: 20px;' align='right'>Name and Signature of Medical Officer<br>with seal</td>
           </tr>
         </table>";

        $mpdf->SetHTMLFooter($footer);

        $path = TFileHelper::getTempDirectory() . '/' . $this->id . '.pdf';
        $mpdf->Output($path, 'F');
        return $path;
    }

    public function isAllowed()
    {
        if (User::hasAccess(1000, 'HR')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id) {
            return true;
        }
        return false;
    }
}
