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
namespace app\modules\vaccination\models;

use Yii;
use app\models\Feed;
use app\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/**
 * This is the model class for table "tbl_vaccination_record".
 *
 * @property integer $id
 * @property string $day
 * @property integer $dose_type_id
 * @property integer $vaccine_type_id
 * @property integer $user_id
 * @property string $place
 * @property string $next_date
 * @property string $certificate_file
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property User $user
 */
class Record extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->user;
    }

    public static function getDoseTypeOptions()
    {
        return [
            self::DOSE_1 => "Dose 1",
            self::DOSE_2 => "Dose 2"
        ];
    }

    public function getDoseType()
    {
        $list = self::getDoseTypeOptions();
        return isset($list[$this->dose_type_id]) ? $list[$this->dose_type_id] : 'Not Defined';
    }

    public static function getVaccineTypeOptions()
    {
        return [
            self::VACCINE_COVISHIELD => "Covishield",
            self::VACCINE_COVAXIN => "Covaxin",
            self::VACCINE_SPUTNIK => "Sputnik V"
        ];
    }

    public function getVaccineType()
    {
        $list = self::getVaccineTypeOptions();
        return isset($list[$this->vaccine_type_id]) ? $list[$this->vaccine_type_id] : 'Not Defined';
    }

    public static function getUserOptions()
    {
        return self::listData(User::findActive()->all());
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

    const DOSE_1 = 0;

    const DOSE_2 = 1;

    const VACCINE_COVISHIELD = 0;

    const VACCINE_COVAXIN = 1;

    const VACCINE_SPUTNIK = 2;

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

    public function getStateBadge()
    {
        $list = [
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge badge-' . $list[$this->state_id]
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
        return '{{%vaccination_record}}';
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
                    'day',
                    'next_date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'dose_type_id',
                    'vaccine_type_id',
                    'user_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'user_id',
                    'created_on',
                    'created_by_id',
                    'day',
                    'dose_type_id',
                    'vaccine_type_id'
                ],
                'required'
            ],
            [
                [
                    'place'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'certificate_file'
                ],
                'string',
                'max' => 1024
            ],
            [
                [
                    'created_by_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'user_id' => 'id'
                ]
            ],
            [
                [
                    'place',
                    'certificate_file'
                ],
                'trim'
            ],
            [
                [
                    'dose_type_id'
                ],
                'in',
                'range' => array_keys(self::getDoseTypeOptions())
            ],
            [
                [
                    'vaccine_type_id'
                ],
                'in',
                'range' => array_keys(self::getVaccineTypeOptions())
            ],
            [
                [
                    'certificate_file'
                ],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg,jpeg'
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
            ],
            [
                [
                    'user_id'
                ],
                'unique',
                'targetAttribute' => [
                    'user_id',
                    'dose_type_id'
                ]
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
            'day' => Yii::t('app', 'Day'),
            'dose_type_id' => Yii::t('app', 'Dose Type'),
            'vaccine_type_id' => Yii::t('app', 'Vaccine Type'),
            'user_id' => Yii::t('app', 'User'),
            'place' => Yii::t('app', 'Place'),
            'next_date' => Yii::t('app', 'Next Date'),
            'certificate_file' => Yii::t('app', 'Certificate File'),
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
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), [
            'id' => 'user_id'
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
        $relations['user_id'] = [
            'user',
            'User',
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

        // Delete actual file
        $filePath = UPLOAD_PATH . $this->certificate_file;

        if (is_file($filePath)) {
            unlink($filePath);
        }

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
        $json['day'] = $this->day;
        $json['dose_type_id'] = $this->dose_type_id;
        $json['vaccine_type_id'] = $this->vaccine_type_id;
        $json['user_id'] = $this->user_id;
        $json['place'] = $this->place;
        $json['next_date'] = $this->next_date;
        if (isset($this->certificate_file))
            $json['certificate_file'] = Url::toRoute('record/image', [
                'id' => $this->id,
                'file' => $this->certificate_file
            ]);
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
            // user
            $list = $this->user;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['user'] = $relationData;
            } else {
                $json['user'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/vaccination/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->day = \date('Y-m-d');
            $model->dose_type_id = 0;
            $model->vaccine_type_id = 0;
            $model->user_id = 1;
            $model->place = $faker->text(10);
            $model->next_date = \date('Y-m-d H:i:s');
            $model->certificate_file = $faker->text(10);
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

            $model->day = isset($item['day']) ? $item['day'] : \date('Y-m-d');

            $model->dose_type_id = isset($item['dose_type_id']) ? $item['dose_type_id'] : 0;

            $model->vaccine_type_id = isset($item['vaccine_type_id']) ? $item['vaccine_type_id'] : 0;

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->place = isset($item['place']) ? $item['place'] : $faker->text(10);

            $model->next_date = isset($item['next_date']) ? $item['next_date'] : \date('Y-m-d H:i:s');

            $model->certificate_file = isset($item['certificate_file']) ? $item['certificate_file'] : $faker->text(10);

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        // Allowed for HR department
        if (User::hasDepartment('HR')) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }
        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }

    /**
     * returns the count of users pending for vaccination
     *
     * @return number
     */
    public static function getPendingUsers()
    {
        $data['users'] = (int) count(User::getActiveUsers());
        $data['vaccinated'] = (int) self::findActive()->select('user_id')
            ->groupBy('user_id')
            ->count();
        $data['pending'] = (int) $data['users'] - $data['vaccinated'];
        return $data;
    }

    /**
     * Get number of records created in each month
     *
     * @param integer $state
     * @param integer $created_by_id
     * @param string $dateAttribute
     * @return number[]
     */
    public static function monthly($state = null, $created_by_id = null, $dateAttribute = 'created_on')
    {
        $date = new \DateTime(date('Y-m'));

        $date->modify('-1 year');

        $count = [];
        $query = self::find();
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $year = $date->format('Y');
            $month = $date->format('m');
            
            $query->where([
                "MONTH($dateAttribute)" => $month,
                "YEAR($dateAttribute)" => $year
            ]);

            if ($created_by_id !== null) {
                $query->andWhere([
                    'created_by_id' => $created_by_id
                ]);
            }

            if ($state !== null) {
                $state = is_array($state) ? $state : [
                    $state
                ];
                $query->andWhere([
                    'in',
                    'state_id',
                    $state
                ]);
            }

            $count[$month] = (int) $query->select('user_id')
                ->groupBy('user_id')
                ->count();
        }
        return $count;
    }
}
