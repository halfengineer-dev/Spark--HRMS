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
namespace app\modules\employee\models;

use app\models\User;
use Yii;
use app\modules\asset\models\Log;

/**
 * This is the model class for table "tbl_employee_wfh_request".
 *
 * @property integer $id
 * @property string $description
 * @property integer $user_id
 * @property string $conclusion
 * @property string $alternate_contact
 * @property string $address
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property string $approved_on
 * @property string $completed_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Type $type
 */
class WfhRequest extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->assignTo;
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_NOT_REQUIRED => "I have my own PC and Internet. No Asset Required",
            self::TYPE_REQUIRED => "Need Assets"
        ];
    }

    const STATE_NEW = 0;

    const STATE_APPROVED = 1;

    const STATE_ISSUED = 2;

    const STATE_CLOSED = 3;

    const STATE_CANCEL = 4;

    const TYPE_NOT_REQUIRED = 0;

    const TYPE_REQUIRED = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_APPROVED => "Approved",
            self::STATE_ISSUED => "Issued/Working",
            self::STATE_CLOSED => "Closed",
            self::STATE_CANCEL => "Cancel"
        ];
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_NEW => [
                self::STATE_APPROVED,
                self::STATE_ISSUED,
                self::STATE_CLOSED,
                self::STATE_CANCEL
            ],
            self::STATE_APPROVED => [
                self::STATE_ISSUED,
                self::STATE_CLOSED,
                self::STATE_CANCEL
            ],
            self::STATE_ISSUED => [
                self::STATE_APPROVED,
                self::STATE_CLOSED,
                self::STATE_CANCEL
            ],
            self::STATE_CLOSED => [
                self::STATE_NEW,
                self::STATE_APPROVED,
                self::STATE_ISSUED,
                self::STATE_CANCEL
            ],
            self::STATE_CANCEL => [
                self::STATE_NEW,
                self::STATE_APPROVED,
                self::STATE_ISSUED,
                self::STATE_CLOSED
            ]
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_NEW => "secondary",
            self::STATE_APPROVED => "success",
            self::STATE_ISSUED => "primary",
            self::STATE_CLOSED => "danger",
            self::STATE_CANCEL => "danger"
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
            self::STATE_NEW => "New",
            self::STATE_APPROVED => "Approved",
            self::STATE_ISSUED => "Issued",
            self::STATE_CLOSED => "Closed",
            self::STATE_CANCEL => "Cancel"
        ];
    }

    public function getAssignTo()
    {
        return $this->hasOne(User::class, [
            'id' => 'user_id'
        ]);
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->description)) {
                $this->getActiveDevices();
            }
        } else {
            if (empty($this->description)) {
                $this->getActiveDevices();
            }
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_wfh_request}}';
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
                    'description'
                ],
                'string'
            ],
            [
                [
                    'user_id',
                    'type_id',
                    'created_on',
                    'state_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'user_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'approved_on',
                    'completed_on',
                    'type_id'
                ],
                'safe'
            ],
            [
                [
                    'conclusion'
                ],
                'string',
                'max' => 256
            ],
            [
                [
                    'alternate_contact'
                ],
                'string',
                'max' => 20
            ],
            [
                [
                    'address'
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
                    'conclusion',
                    'alternate_contact',
                    'address'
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
            'description' => Yii::t('app', 'Description'),
            'user_id' => Yii::t('app', 'AssignedTo'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'alternate_contact' => Yii::t('app', 'Alternate Contact'),
            'address' => Yii::t('app', 'Address'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'approved_on' => Yii::t('app', 'Approved On'),
            'completed_on' => Yii::t('app', 'Completed On'),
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

    public function getUser()
    {
        return $this->hasOne(User::class, [
            'id' => 'user_id'
        ])->cache();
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
        $relations['user_id'] = [
            'user',
            'User',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'Type',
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

        if (\Yii::$app instanceof yii\console\Application) {
            return true;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($this->state_id == self::STATE_APPROVED && ! User::isAdmin()) {
            $this->addError('description', 'You are not allowed to  update in this state.');
            return false;
        }

        if ($old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_NEW:
                    break;
                case self::STATE_APPROVED:
                    break;
                case self::STATE_ISSUED:
                    $this->approved_on = date('Y-m-d H:i:s');

                    break;
                case self::STATE_CLOSED:
                    Yii::$app->response->redirect($this->getUrl('conclusion'))
                        ->send();
                    $this->completed_on = date('Y-m-d H:i:s');
                    return true;
                    break;
            }
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['description'] = $this->description;
        $json['user_id'] = $this->user_id;
        $json['conclusion'] = $this->conclusion;
        $json['alternate_contact'] = $this->alternate_contact;
        $json['address'] = $this->address;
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
            // type
            $list = $this->type;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['type'] = $relationData;
            } else {
                $json['type'] = $list;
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
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->description = $faker->text;
            $model->user_id = 1;
            $model->conclusion = $faker->text(10);
            $model->alternate_contact = $faker->text(10);
            $model->address = $faker->text(10);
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

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->conclusion = isset($item['conclusion']) ? $item['conclusion'] : $faker->text(10);

            $model->alternate_contact = isset($item['alternate_contact']) ? $item['alternate_contact'] : $faker->text(10);

            $model->address = isset($item['address']) ? $item['address'] : $faker->text(10);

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
        if ($this->hasAttribute('user_id') && $this->user_id == Yii::$app->user->id) {
            return true;
        }
        if (User::hasDepartment('HR') && User::hasRankGreaterThan(5000)) {
            return true;
        }
        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_NEW:
                    break;
                case self::STATE_APPROVED:
                    $user = $this->user;
                    if (! empty($user) && ! empty($user->profile)) {
                        $roaster = $user->profile->getCurrentRoaster();

                        if (! $roaster->is_on_site) {
                            // Stopp access;
                            $roaster->is_on_site = 1;
                            $roaster->updateAttributes([
                                'is_on_site'
                            ]);
                        }
                    }
                    break;
                case self::STATE_ISSUED:
                    break;
                case self::STATE_CLOSED:
                case self::STATE_CANCEL:
                    $user = $this->user;
                    if (! empty($user) && ! empty($user->profile)) {
                        $roaster = $user->profile->getCurrentRoaster();

                        if (! $roaster->is_on_site) {
                            // Stopp access;
                            $roaster->is_on_site = 0;
                            $roaster->updateAttributes([
                                'is_on_site'
                            ]);
                        }
                    }
                    break;
            }
        }
    }

    /**
     * Sets the description field with active devices list
     */
    public function getActiveDevices()
    {
        $assets = Log::find()->where([
            'user_id' => $this->user_id
        ])->andWhere([
            'state_id' => Log::STATE_ACTIVE
        ]);
        if ($assets->count() > 0) {
            foreach ($assets->each() as $asset) {
                $this->description = $this->description . '<br>' . $asset->device;
            }
        }
    }

    public function getPreviousAll()
    {
        return self::find()->where([
            'user_id' => $this->user_id
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
    }
}
