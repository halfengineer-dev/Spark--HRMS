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
namespace app\modules\company\models;

use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_company_identity".
 *
 * @property integer $id
 * @property string $registration_no
 * @property string $registration_date
 * @property string $pan
 * @property string $gst
 * @property string $pf_no
 * @property string $esi
 * @property string $domain
 * @property string $website
 * @property string $content
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $company_id
 * @property integer $created_by_id === Related data ===
 * @property Company $company
 * @property User $createdBy
 */
class Identity extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->registration_no . '[' . $this->company . ']';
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

    public function getStateBadge()
    {
        $list = [
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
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

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->registration_date)) {
                $this->registration_date = date('Y-m-d');
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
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
        return '{{%company_identity}}';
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
                    'registration_no',
                    'registration_date',
                    'pan',
                    'gst',
                    'created_on',
                    'company_id',
                    'created_by_id',
                    'content'
                ],
                'required'
            ],
            [
                [
                    'registration_date'
                ],
                'date'
            ],
            [
                [
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'company_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'content'
                ],
                'string'
            ],
            [
                [
                    'registration_no',
                    'pan',
                    'gst',
                    'pf_no',
                    'esi',
                    'domain',
                    'website'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'company_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Company::className(),
                'targetAttribute' => [
                    'company_id' => 'id'
                ]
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
                    'registration_no',
                    'pan',
                    'gst',
                    'pf_no',
                    'esi',
                    'domain',
                    'website'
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
            'registration_no' => Yii::t('app', 'Registration No'),
            'registration_date' => Yii::t('app', 'Registration Date'),
            'pan' => Yii::t('app', 'Pan'),
            'gst' => Yii::t('app', 'Gst'),
            'pf_no' => Yii::t('app', 'Pf No'),
            'esi' => Yii::t('app', 'Esi'),
            'domain' => Yii::t('app', 'Domain'),
            'website' => Yii::t('app', 'Website'),
            'content' => Yii::t('app', 'Content'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'company_id' => Yii::t('app', 'Company'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::className(), [
            'id' => 'company_id'
        ]);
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
        $relations['company_id'] = [
            'company',
            'Company',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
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
        $json['registration_no'] = $this->registration_no;
        $json['registration_date'] = $this->registration_date;
        $json['pan'] = $this->pan;
        $json['gst'] = $this->gst;
        $json['pf_no'] = $this->pf_no;
        $json['esi'] = $this->esi;
        $json['domain'] = $this->domain;
        $json['website'] = $this->website;
        $json['content'] = $this->content;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['company_id'] = $this->company_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // company
            $list = $this->company;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['company'] = $relationData;
            } else {
                $json['company'] = $list;
            }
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
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/company/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->registration_no = $faker->text(10);
            $model->registration_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->pan = $faker->text(10);
            $model->gst = $faker->text(10);
            $model->pf_no = $faker->text(10);
            $model->esi = $faker->text(10);
            $model->domain = $faker->text(10);
            $model->website = $faker->text(10);
            $model->content = \Helper::faker()->text;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->company_id = 1;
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

            $model->registration_no = isset($item['registration_no']) ? $item['registration_no'] : $faker->text(10);

            $model->registration_date = isset($item['registration_date']) ? $item['registration_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->pan = isset($item['pan']) ? $item['pan'] : $faker->text(10);

            $model->gst = isset($item['gst']) ? $item['gst'] : $faker->text(10);

            $model->pf_no = isset($item['pf_no']) ? $item['pf_no'] : $faker->text(10);

            $model->esi = isset($item['esi']) ? $item['esi'] : $faker->text(10);

            $model->domain = isset($item['domain']) ? $item['domain'] : $faker->text(10);

            $model->website = isset($item['website']) ? $item['website'] : $faker->text(10);

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (User::hasDepartment('HR') && User::hasRankGreaterThan(5000)) {
            return true;
        }
        if (User::hasDepartment('Finance') && User::hasRankGreaterThan(5000)) {
            return true;
        }

        return false;
    }
}
