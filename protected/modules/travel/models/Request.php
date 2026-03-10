<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\travel\models;

use app\models\User;
use app\modules\employee\models\Profile as EmployeeProfile;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_travel_request".
 *
 * @property integer $id
 * @property string $name
 * @property string $destination
 * @property string $travel_date
 * @property string $return_date
 * @property integer $mode
 * @property integer $employee_id
 * @property string $purpose
 * @property string $conclusion
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 * @property Accomodation[] $accomodations
 * @property Agenda[] $agendas
 * @property Booking[] $bookings
 * @property User $createdBy
 * @property EmployeeProfile $employee
 * @property Event[] $events
 * @property Expense[] $expenses
 * @property Participant[] $participants
 * @property Route[] $routes
 * @property Type $type
 */
class Request extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return trim((string) $this->destination . ' - ' . (string) $this->employee);
    }

    public static function getEmployeeOptions()
    {
        return self::listData(EmployeeProfile::findActive()->all());
    }

    const STATE_PENDING = 0;

    const STATE_APPROVED = 1;

    const STATE_REJECTED = 2;

    const STATE_CANCELLED = 3;

    const STATE_INREVIEW = 4;

    const STATE_COMPLETE = 5;

    const STATE_DELETED = 6;

    public static function getStateOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_APPROVED => "Approved",
            self::STATE_REJECTED => "Rejected",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_INREVIEW => "In Review",
            self::STATE_COMPLETE => "Completed",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadgeClassList()
    {
        return [
            self::STATE_PENDING => "secondary",
            self::STATE_APPROVED => "success",
            self::STATE_REJECTED => "danger",
            self::STATE_CANCELLED => "warning",
            self::STATE_INREVIEW => "primary",
            self::STATE_COMPLETE => "success",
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

            self::STATE_PENDING => [
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED,
                self::STATE_DELETED,
                self::STATE_COMPLETE
            ],
            self::STATE_APPROVED => [
                self::STATE_INREVIEW,
                self::STATE_CANCELLED,
                self::STATE_COMPLETE
            ],
            self::STATE_REJECTED => [
                self::STATE_PENDING,
                self::STATE_APPROVED,
                self::STATE_CANCELLED,
                self::STATE_DELETED
            ],
            self::STATE_CANCELLED => [
                self::STATE_PENDING,
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_DELETED,
                self::STATE_COMPLETE
            ],
            self::STATE_INREVIEW => [
                self::STATE_COMPLETE,
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED
            ],
            self::STATE_COMPLETE => [
                self::STATE_PENDING,
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED
            ],
            self::STATE_DELETED => [
                self::STATE_PENDING,
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED,
                self::STATE_COMPLETE,
                self::STATE_INREVIEW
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

    const MODE_FLIGHT = 0;

    const MODE_BUS = 1;

    const MODE_TRAIN = 2;

    const MODE_CAR = 3;

    const MODE_OTHER = 4;

    public static function getModeOptions()
    {
        return [

            self::MODE_FLIGHT => "Flight",
            self::MODE_BUS => "Bus",
            self::MODE_TRAIN => "Train",
            self::MODE_CAR => "Car",
            self::MODE_OTHER => "Other"
        ];
    }

    public function getMode()
    {
        $list = self::getModeOptions();
        return isset($list[$this->mode]) ? $list[$this->mode] : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return self::listData(Type::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->travel_date)) {
                $this->travel_date = date('Y-m-d');
            }
            if (empty($this->return_date)) {
                $this->return_date = date('Y-m-d');
            }
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->updated_on)) {
                $this->updated_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        } else {
            $this->updated_on = date('Y-m-d H:i:s');
        }
        return parent::beforeValidate();
    }

    public static function getRouteOptions()
    {
        $requestId = \Yii::$app->request->get('id');

        if (empty($requestId)) {
            return [];
        }

        $routes = Route::find()->where([
            'request_id' => $requestId
        ])
            ->orderBy([
            'departure_date' => SORT_ASC
        ])
            ->all();

        return ArrayHelper::map($routes, 'id', function ($route) {
            return $route->title . ' - ' . $route->destination;
        });
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%travel_request}}';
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
                    'return_date',
                    'purpose',
                    'conclusion'
                ],
                'default',
                'value' => null
            ],
            [
                [
                    'name',
                    'destination',
                    'travel_date',
                    'mode',
                    'employee_id',
                    'state_id',
                    'type_id',
                    'created_on',
                    'updated_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'travel_date',
                    'return_date',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'mode',
                    'employee_id',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'purpose',
                    'conclusion'
                ],
                'string'
            ],
            [
                [
                    'conclusion'
                ],
                'required',
                'on' => "conclusion"
            ],
            [
                [
                    'name'
                ],
                'string',
                'max' => 256
            ],
            [
                [
                    'destination'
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
                'targetClass' => EmployeeProfile::class,
                'targetAttribute' => [
                    'employee_id' => 'id'
                ]
            ],
            [
                [
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Type::class,
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'name',
                    'destination'
                ],
                'trim'
            ],
            [
                'return_date',
                'compare',
                'compareAttribute' => 'travel_date',
                'operator' => '>=',
                'enableClientValidation' => true,
                'when' => function ($model) {
                    return ! empty($model->return_date);
                },
                'message' => Yii::t('app', 'Return date cannot be before the travel date.')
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

    /**
     * Centralized validator to check if a child model's date
     * falls within this Request's travel window.
     * * @param \yii\base\Model $model The child model (Route, Expense, etc.)
     *
     * @param string $attribute
     *            The attribute to validate (e.g., 'departure_date')
     */
    public function validateDate($model, $attribute)
    {
        $childDate = strtotime($model->$attribute);
        $startDate = strtotime($this->travel_date);

        // Check against Start Date
        if ($childDate < $startDate) {
            $model->addError($attribute, Yii::t('app', "{attribute} cannot be before the Travel start date ({date}).", [
                'attribute' => $model->getAttributeLabel($attribute),
                'date' => $this->travel_date
            ]));
        }

        // Check against Return Date (if it exists)
        if (! empty($this->return_date)) {
            $returnDate = strtotime($this->return_date);
            if ($childDate > $returnDate) {
                $model->addError($attribute, Yii::t('app', "{attribute} cannot be after the Travel end date ({date}).", [
                    'attribute' => $model->getAttributeLabel($attribute),
                    'date' => $this->return_date
                ]));
            }
        }
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Title'),
            'destination' => Yii::t('app', 'Destination'),
            'travel_date' => Yii::t('app', 'Travel Date'),
            'return_date' => Yii::t('app', 'Return Date'),
            'mode' => Yii::t('app', 'Mode'),
            'employee_id' => Yii::t('app', 'Employee'),
            'purpose' => Yii::t('app', 'Purpose'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccomodations()
    {
        return $this->hasMany(Accomodation::class, [
            'request_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveAccomodations()
    {
        return $this->getAccomodations()->andWhere([
            'state_id' => [
                Accomodation::STATE_APPROVED,
                Accomodation::STATE_CONFIRMED
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgendas()
    {
        return $this->hasMany(Agenda::class, [
            'request_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookings()
    {
        return $this->hasMany(Booking::class, [
            'request_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveBookings()
    {
        return $this->getBookings()->andWhere([
            'state_id' => [
                Booking::STATE_APPROVED
            ]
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
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployee()
    {
        return $this->hasOne(EmployeeProfile::class, [
            'id' => 'employee_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEvents()
    {
        return $this->hasMany(Event::class, [
            'request_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveEvents()
    {
        return $this->getEvents()->andWhere([
            'state_id' => [
                Event::STATE_APPROVED,
                Event::STATE_CONFIRMED
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expense::class, [
            'request_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveExpenses()
    {
        return $this->getExpenses()->andWhere([
            'state_id' => [
                Expense::STATE_APPROVED
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParticipants()
    {
        return $this->hasMany(Participant::class, [
            'request_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoutes()
    {
        return $this->hasMany(Route::class, [
            'request_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveRoutes()
    {
        return $this->getRoutes()->andWhere([
            'state_id' => [
                Route::STATE_APPROVED,
                Route::STATE_COMPLETE
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(Type::class, [
            'id' => 'type_id'
        ])->cache();
    }

    /**
     * Check if model is approved or completed
     *
     * @return bool
     */
    public function isApproved()
    {
        $this->refresh();
        if (User::isAdmin() || User::hasDepartment('Finance')) {
            return true;
        }

        // For other users → allow only if state matches
        return in_array($this->state_id, [
            self::STATE_APPROVED,
            self::STATE_COMPLETE,
            self::STATE_CANCELLED
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Accomodations'] = [
            'accomodations',
            'Accomodation',
            'id',
            'request_id'
        ];
        $relations['Agendas'] = [
            'agendas',
            'Agenda',
            'id',
            'request_id'
        ];
        $relations['Bookings'] = [
            'bookings',
            'Booking',
            'id',
            'request_id'
        ];
        $relations['Events'] = [
            'events',
            'Event',
            'id',
            'request_id'
        ];
        $relations['Expenses'] = [
            'expenses',
            'Expense',
            'id',
            'request_id'
        ];
        $relations['Participants'] = [
            'participants',
            'Participant',
            'id',
            'request_id'
        ];
        $relations['Routes'] = [
            'routes',
            'Route',
            'id',
            'request_id'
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
        $relations['employee_id'] = [
            'employee',
            'EmployeeProfile',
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
        Accomodation::deleteRelatedAll([
            'request_id' => $this->id
        ]);
        Agenda::deleteRelatedAll([
            'request_id' => $this->id
        ]);
        Booking::deleteRelatedAll([
            'request_id' => $this->id
        ]);
        Event::deleteRelatedAll([
            'request_id' => $this->id
        ]);
        Expense::deleteRelatedAll([
            'request_id' => $this->id
        ]);
        Participant::deleteRelatedAll([
            'request_id' => $this->id
        ]);
        Route::deleteRelatedAll([
            'request_id' => $this->id
        ]);

        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        $old_state = $this->oldAttributes['state_id'] ?? $this->state_id;

        if ($old_state != $this->state_id) {
            if (! User::isAdmin() && ! in_array($this->state_id, [
                self::STATE_INREVIEW,
                self::STATE_PENDING
            ])) {
                return false;
            }
            switch ($this->state_id) {

                case self::STATE_INREVIEW:

                    if (empty($this->conclusion)) {
                        Yii::$app->response->redirect($this->getUrl('conclusion'))
                            ->send();

                        return false;
                    }
                    if (empty($this->return_date)) {
                        $this->return_date = date('Y-m-d H:i:s');
                    }
                    break;

                case self::STATE_PENDING:
                    // allow normally
                    break;
            }
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['name'] = $this->name;
        $json['destination'] = $this->destination;
        $json['travel_date'] = $this->travel_date;
        $json['return_date'] = $this->return_date;
        $json['mode'] = $this->mode;
        $json['employee_id'] = $this->employee_id;
        $json['purpose'] = $this->purpose;
        $json['conclusion'] = $this->conclusion;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        if ($with_relations) {
            // accomodations
            $list = $this->accomodations;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['accomodations'] = $relationData;
            } else {
                $json['accomodations'] = $list;
            }
            // agendas
            $list = $this->agendas;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['agendas'] = $relationData;
            } else {
                $json['agendas'] = $list;
            }
            // bookings
            $list = $this->bookings;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['bookings'] = $relationData;
            } else {
                $json['bookings'] = $list;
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
            // events
            $list = $this->events;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['events'] = $relationData;
            } else {
                $json['events'] = $list;
            }
            // expenses
            $list = $this->expenses;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['expenses'] = $relationData;
            } else {
                $json['expenses'] = $list;
            }
            // participants
            $list = $this->participants;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['participants'] = $relationData;
            } else {
                $json['participants'] = $list;
            }
            // routes
            $list = $this->routes;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['routes'] = $relationData;
            } else {
                $json['routes'] = $list;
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

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios['conclusion'] = [
            'conclusion'
        ];

        return $scenarios;
    }

    public function getControllerID()
    {
        return '/travel/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->name = $faker->text(10);
            $model->destination = $faker->text(10);
            $model->travel_date = \date('Y-m-d');
            $model->return_date = \date('Y-m-d');
            $model->mode = $faker->text(10);
            $model->employee_id = 1;
            $model->purpose = $faker->text;
            $model->conclusion = $faker->text;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->type_id = 0;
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

            $model->name = isset($item['name']) ? $item['name'] : $faker->text(10);

            $model->destination = isset($item['destination']) ? $item['destination'] : $faker->text(10);

            $model->travel_date = isset($item['travel_date']) ? $item['travel_date'] : \date('Y-m-d');

            $model->return_date = isset($item['return_date']) ? $item['return_date'] : \date('Y-m-d');

            $model->mode = isset($item['mode']) ? $item['mode'] : $faker->text(10);

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->purpose = isset($item['purpose']) ? $item['purpose'] : $faker->text;

            $model->conclusion = isset($item['conclusion']) ? $item['conclusion'] : $faker->text;
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if ($this->isEditAllowed()) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        if ($this->hasAttribute('employee_id') && $this->employee_id == Yii::$app->user->id) {
            return true;
        }

        return false;
    }

    public function isEditAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        return false;
    }

    /**
     * Calculates total expenses across all related tables
     *
     * @return float
     */
    public function getTotalExpenses()
    {
        $total = 0;
        foreach ($this->activeBookings as $b)
            $total += ($b->charges + $b->extra_charges);
        foreach ($this->activeAccomodations as $a)
            $total += ($a->charges + $a->extra_charges);
        foreach ($this->activeEvents as $e)
            $total += ($e->charges + $e->extra_charges);
        foreach ($this->activeExpenses as $ex)
            $total += $ex->amount;

        return $total;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($insert || $old_state != $this->state_id) {
            switch ($this->state_id) {

                case self::STATE_PENDING:
                    // TODO
                    break;

                case self::STATE_APPROVED:
                    // TODO
                    break;

                case self::STATE_REJECTED:
                    // TODO
                    break;

                case self::STATE_CANCELLED:
                    // TODO
                    break;

                case self::STATE_DELETED:
                    // TODO
                    break;
            }
        }
        Yii::$app->cache->flush();
        return parent::afterSave($insert, $changedAttributes);
    }
}
