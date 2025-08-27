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
use Yii;
use yii\caching\TagDependency;
use app\components\TPdfWriter;
use app\components\helpers\TFileHelper;

/**
 * This is the model class for table "tbl_attendance_access_card".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $card_id
 * @property string $issue_date
 * @property string $valid_till
 * @property integer $issue_card
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $user
 */
class AccessCard extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->user;
    }

    public static function getUserOptions()
    {
        return User::getActiveUsers();
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const TYPE_PERMANENT = 0;

    const TYPE_TEMPORARY = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "InActive",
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
                self::STATE_INACTIVE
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

    public static function getTypeOptions()
    {
        return [
            self::TYPE_PERMANENT => "Permanent",
            self::TYPE_TEMPORARY => "Temporary"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const IS_NOT_CARD_ISSUE = 0;

    const IS_CARD_ISSUE = 1;

    public static function getIssueCardOptions()
    {
        return [
            "NO",
            "Yes"
        ];
    }

    public function getIssuecard()
    {
        $list = self::getIssueCardOptions();
        return isset($list[$this->issue_card]) ? $list[$this->issue_card] : 'Not Defined';
    }

    public function getCreateUser()
    {
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ])->cache();
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->issue_date)) {
                $this->issue_date = date('Y-m-d');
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
        return '{{%attendance_access_card}}';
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
                    'user_id',
                    'state_id',
                    'type_id',
                    'created_by_id',
                    'issue_card'
                ],
                'integer'
            ],
            [
                [
                    'card_id',
                    'issue_date',
                    'valid_till',
                    'created_by_id',
                    'state_id'
                ],
                'required'
            ],
            [
                [
                    'issue_date',
                    'valid_till',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'issue_date'
                ],
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && ($this->$attribute > date('Y-m-d', strtotime('+30 days')) || $this->$attribute < date('Y-m-d'))) {
                        $this->addError($attribute, 'Date should not be greater than 1 months date and not less than from current date');
                    }
                }
            ],
            [
                [
                    'valid_till'
                ],
                'compare',
                'compareAttribute' => 'issue_date',
                'operator' => '>='
            ],

            [
                [
                    'card_id'
                ],
                'string',
                'max' => 30
            ],
            [
                [
                    'user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'user_id' => 'id'
                ]
            ],
            [
                [
                    'card_id'
                ],
                'trim'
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
                    'type_id'
                ],
                'in',
                'range' => array_keys(self::getTypeOptions())
            ]
        ];
    }

    public function getPdfFile($watermark = false)
    {
        $mpdf = new TPdfWriter();

        $html = Yii::$app->view->render('/profile/access_card', [
            'model' => $this
        ]);
        $mpdf->WriteHTML($html);
        $path = TFileHelper::getTempDirectory() . '/' . $this->id . '.pdf';
        $mpdf->Output($path, 'F');
        return $path;
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_id' => Yii::t('app', 'User'),
            'card_id' => Yii::t('app', 'Card'),
            'issue_date' => Yii::t('app', 'Issue Date'),
            'valid_till' => Yii::t('app', 'Valid Till'),
            'issue_card' => Yii::t('app', 'Issue Card'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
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
            'createUser',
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
        if (! User::hasAccess(1000, 'HR')) {
            return false;
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($insert || $old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_INACTIVE:
                    break;
                case self::STATE_ACTIVE:
                    $cards = self::findActive()->andWhere([
                        'user_id' => $this->user_id,
                        'state_id' => self::STATE_ACTIVE
                    ])->all();
                    foreach ($cards as $card) {
                        if ($card->id == $this->id) {
                            continue;
                        }
                        $card->state_id = self::STATE_INACTIVE;
                        $card->updateAttributes([
                            'state_id'
                        ]);
                    }
                    break;
            }
        }
        TagDependency::invalidate(Yii::$app->cache, 'AccessCard');
        return parent::afterSave($insert, $changedAttributes);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['user_id'] = $this->user_id;
        $json['card_id'] = $this->card_id;
        $json['issue_date'] = $this->issue_date;
        $json['valid_till'] = $this->valid_till;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // user
            $list = $this->user;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['user'] = $relationData;
            } else {
                $json['user'] = $list;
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

            $model->user_id = 1;
            $model->card_id = 1;
            $model->issue_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->valid_till = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->created_by_id = 1;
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

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->card_id = isset($item['card_id']) ? $item['card_id'] : 1;

            $model->issue_date = isset($item['issue_date']) ? $item['issue_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->valid_till = isset($item['valid_till']) ? $item['valid_till'] : $faker->date($format = 'Y-m-d', $max = 'now');
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->created_by_id = isset($item['created_by_id']) ? $item['created_by_id'] : 1;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasDepartment('HR') && User::hasRankGreaterThan('1000')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->user_id) {
            return true;
        }
        return parent::isAllowed();
    }
}
