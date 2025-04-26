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

/**
 * This is the model class for table "tbl_employee_award_event".
 *
 * @property integer $id
 * @property string $date
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property AwardNominee[] $awardNominees
 * @property User $createdBy
 */
class AwardEvent extends \app\components\TActiveRecord
{

    const TYPE_QUARTERLY = 0;

    const TYPE_YEARLY = 1;

    public function __toString()
    {
        return (string) $this->date . ' [' . $this->getType() . ']';
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_QUARTERLY => "Quarterly",
            self::TYPE_YEARLY => "Yearly"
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

    const STATE_CLOSED = 3;

    const STATE_COMPLETED = 4;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "Draft",
            self::STATE_ACTIVE => "Nomination Opened",
            self::STATE_CLOSED => "Nomination Closed",
            self::STATE_COMPLETED => "Completed",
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
            self::STATE_CLOSED => "primary",
            self::STATE_COMPLETED => "success",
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
                self::STATE_CLOSED,
                self::STATE_COMPLETED,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_CLOSED,
                self::STATE_COMPLETED,
                self::STATE_DELETED
            ],
            self::STATE_CLOSED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_COMPLETED,
                self::STATE_DELETED
            ],
            self::STATE_COMPLETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_CLOSED,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_CLOSED,
                self::STATE_COMPLETED
            ]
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
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_award_event}}';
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
                    'date',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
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
            'date' => Yii::t('app', 'Date'),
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
    public function getAwardNominees()
    {
        return $this->hasMany(AwardNominee::class, [
            'event_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAwards()
    {
        return $this->hasMany(Award::class, [
            'event_id' => 'id'
        ]);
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

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['AwardNominees'] = [
            'awardNominees',
            'AwardNominee',
            'id',
            'event_id'
        ];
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
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        AwardNominee::deleteRelatedAll([
            'event_id' => $this->id
        ]);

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
        $json['date'] = $this->date;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // awardNominees
            $list = $this->awardNominees;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['awardNominees'] = $relationData;
            } else {
                $json['awardNominees'] = $list;
            }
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
            $model->date = \date('Y-m-d');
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

            $model->date = isset($item['date']) ? $item['date'] : \date('Y-m-d');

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

        return User::isUser();
    }

    public function activeApprovedAwards()
    {
        $approved_awards = $this->getAwards()->andWhere([
            'state_id' => Award::STATE_APPROVED
        ]);

        foreach ($approved_awards->each() as $approved_award) {
            $approved_award->state_id = Award::STATE_ACTIVE;
            $approved_award->save();
        }
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_COMPLETED:
                    $this->activeApprovedAwards();
                    break;
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }
}
