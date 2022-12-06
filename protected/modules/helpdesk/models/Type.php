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
namespace app\modules\helpdesk\models;

use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_helpdesk_type".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $manager_id
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $created_by_id === Related data ===
 * @property Permission[] $permissions
 * @property Ticket[] $tickets
 * @property TicketType[] $ticketTypes
 * @property User $createdBy
 * @property User $manager
 */
class Type extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getManagerOptions()
    {
        return self::listData(User::getUsersByRank(1000)->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(Department::findActive()->all());
    }

    public function getType()
    {
        return $this->hasOne(Department::className(), [
            'id' => 'type_id'
        ]);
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
            if (empty($this->manager_id)) {
                $this->manager_id = self::getCurrentUser();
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
        return '{{%helpdesk_type}}';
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
                    'manager_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'manager_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'type_id'
                ],
                'safe'
            ],
            [
                [
                    'title'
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
                    'manager_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'manager_id' => 'id'
                ]
            ],
            [
                [
                    'title'
                ],
                'trim'
            ],
          /*   [
                [
                    'type_id'
                ],
                'in',
                'range' => array_keys(self::getTypeOptions())
            ], */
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
            'description' => Yii::t('app', 'Description'),
            'manager_id' => Yii::t('app', 'Manager'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPermissions()
    {
        return $this->hasMany(Permission::className(), [
            'helpdesk_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTickets()
    {
        return $this->hasMany(Ticket::className(), [
            'helpdesk_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTicketTypes()
    {
        return $this->hasMany(TicketType::className(), [
            'type_id' => 'id'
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getManager()
    {
        return $this->hasOne(User::className(), [
            'id' => 'manager_id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Permissions'] = [
            'permissions',
            'Permission',
            'id',
            'helpdesk_id'
        ];
        $relations['Tickets'] = [
            'tickets',
            'Ticket',
            'id',
            'helpdesk_id'
        ];
        $relations['TicketTypes'] = [
            'ticketTypes',
            'TicketType',
            'id',
            'type_id'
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
        $relations['manager_id'] = [
            'manager',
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
        Permission::deleteRelatedAll([
            'helpdesk_id' => $this->id
        ]);
        Ticket::deleteRelatedAll([
            'helpdesk_id' => $this->id
        ]);
        TicketType::deleteRelatedAll([
            'type_id' => $this->id
        ]);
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
        $json['description'] = $this->description;
        $json['manager_id'] = $this->manager_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // permissions
            $list = $this->permissions;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['permissions'] = $relationData;
            } else {
                $json['permissions'] = $list;
            }
            // tickets
            $list = $this->tickets;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['tickets'] = $relationData;
            } else {
                $json['tickets'] = $list;
            }
            // ticketTypes
            $list = $this->ticketTypes;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['ticketTypes'] = $relationData;
            } else {
                $json['ticketTypes'] = $list;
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
            // manager
            $list = $this->manager;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['manager'] = $relationData;
            } else {
                $json['manager'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/helpdesk/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->description = $faker->text;
            $model->manager_id = 1;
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

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->manager_id = isset($item['manager_id']) ? $item['manager_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function remindTickets()
    {
        $query = $this->getTickets();

        $query->andWhere([
            'in',
            'state_id',
            [
                Ticket::STATE_NEW,
                Ticket::STATE_ASSIGNED,
                Ticket::STATE_INPROGRESS
            ]
        ]);

        $query->andWhere([
            'DATE(`created_on`)' => date('Y-m-d', strtotime('-1 days'))
        ]);

        if ($query->count() > 0) {

            $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticketList.php', [
                'ticketsQuery' => $query
            ]);

            $sub = '[Tickets] :' . "List of tickets not considered yet.";

            EmailQueue::add([
                'to' => $this->manager->email,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    public function remindPermissions()
    {
        $query = $this->getPermissions();

        $query->andWhere([
            'in',
            'state_id',
            [
                Ticket::STATE_NEW,
                Ticket::STATE_ASSIGNED,
                Ticket::STATE_INPROGRESS
            ]
        ]);

        $query->andWhere([
            'DATE(`created_on`)' => date('Y-m-d', strtotime('-1 days'))
        ]);

        if ($query->count() > 0) {

            $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticketList.php', [
                'ticketsQuery' => $query
            ]);

            $sub = '[Tickets] :' . "List of Permissions not considered yet.";

            EmailQueue::add([
                'to' => $this->manager->email,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }

        if ($this->isWorkflowAllowed()) {
            return true;
        }

        return false;
    }
}
