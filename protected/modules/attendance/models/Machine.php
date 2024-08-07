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
namespace app\modules\attendance\models;

use app\models\User;
use app\modules\company\models\Company;
use Yii;
use yii\helpers\IpHelper;

/**
 * This is the model class for table "tbl_attendance_machine".
 *
 * @property integer $id
 * @property string $title
 * @property integer $gate_no
 * @property integer $company_id
 * @property string $ip_address
 * @property string $message
 * @property string $unique_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 */
class Machine extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function getCompany()
    {
        return $this->hasOne(Company::className(), [
            'id' => 'company_id'
        ]);
    }

    const TYPE_GATE = 0;

    const TYPE_DOOR = 1;

    const TYPE_CAFETERIA = 2;

    public static function getTypeOptions()
    {
        return [
            "GATE",
            "DOOR",
            "CAFETERIA"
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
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
        return '{{%attendance_machine}}';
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
                    'title',
                    'company_id',
                    'ip_address',
                    'message',
                    'unique_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'gate_no',
                    'company_id',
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
                    'title',
                    'ip_address',
                    'message',
                    'unique_id'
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
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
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
                    'title',
                    'ip_address',
                    'message',
                    'unique_id'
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
            'title' => Yii::t('app', 'Title'),
            'gate_no' => Yii::t('app', 'Gate No'),
            'company_id' => Yii::t('app', 'Company'),
            'ip_address' => Yii::t('app', 'IP Address'),
            'message' => Yii::t('app', 'Message'),
            'unique_id' => Yii::t('app', 'Unique'),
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

    public function getEvents()
    {
        $query = Event::find()->where([
            'machine_event_id' => $this->id
        ]);
        return $query;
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
        $relations['company_id'] = [
            'company',
            'Company',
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
        $json['title'] = $this->title;
        $json['gate_no'] = $this->gate_no;
        $json['company_id'] = $this->company_id;
        $json['ip_address'] = $this->ip_address;
        $json['message'] = $this->message;
        $json['unique_id'] = $this->unique_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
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
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/attendance/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->gate_no = $faker->text(10);
            $model->company_id = 1;
            $model->ip_address = $faker->text(10);
            $model->message = $faker->text(10);
            $model->unique_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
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

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->gate_no = isset($item['gate_no']) ? $item['gate_no'] : $faker->text(10);

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;

            $model->ip_address = isset($item['ip_address']) ? $item['ip_address'] : $faker->text(10);

            $model->message = isset($item['message']) ? $item['message'] : $faker->text(10);

            $model->unique_id = isset($item['unique_id']) ? $item['unique_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasDepartment('HR') && User::hasRankGreaterThan('1000')) {
            return true;
        }
        return parent::isAllowed();
    }

    public function getClientID($device = 'gate')
    {
        $user_ip = \Yii::$app->request->getUserIP();

        return $device . $this->id . $user_ip . rand();
    }

    /**
     * getEventId Event ID
     *
     * @return string
     */
    public function getEventId()
    {
        return \Yii::$app->id . '/attendance/machine' . $this->id;
    }

    /**
     * notifyGate MQTT publish
     *
     * @param string $msg
     */
    public function notifyGate($msg = null)
    {
        $mqtt = Yii::$app->mqtt;
        $mqtt->send($this->getEventId(), $msg ?? $this->getAbsoluteUrl('display'));
    }

    public static function checkIP()
    {
        $ip = \Yii::$app->getRequest()->getUserIP();

        if (IpHelper::inRange($ip, '127.0.0.0/8')) {
            return true;
        }

        foreach (\Yii::$app->getRequest()->trustedHosts as $iprange) {
            if (IpHelper::inRange($ip, $iprange)) {
                return true;
            }
        }
        return false;
    }
}
