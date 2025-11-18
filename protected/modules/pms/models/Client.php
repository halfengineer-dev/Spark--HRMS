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
namespace app\modules\pms\models;

use app\components\helpers\TRegExHelper;
use app\components\helpers\World;
use app\models\User;
use app\modules\calling\models\Log;
use app\modules\calling\models\Message;
use app\modules\company\models\Company;
use app\modules\emailreader\models\Email;
use app\modules\emailreader\models\Rule;
use app\modules\finance\models\Currency;
use app\modules\mailer\helpers\CampaignHelper;
use app\modules\mailer\models\Contact;
use app\modules\mailer\models\Contact as MailerContact;
use borales\extensions\phoneInput\PhoneInputValidator;
use Yii;
use kartik\rating\StarRating;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\helpers\Html;
use yii\helpers\StringHelper;

/**
 * This is the model class for table "tbl_pms_client".
 *
 * @property integer $id
 * @property string $name
 * @property string $email
 * @property string $total_paid
 * @property string $phone
 * @property string $alternate_email
 * @property string $company_name
 * @property string $skype_id
 * @property string $address
 * @property string $country
 * @property string $total_time
 * @property string $rating_id
 * @property integer $state_id
 * @property integer $company_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property Agreement[] $agreements
 * @property User $createdBy
 * @property Invoice[] $invoices
 * @property Project[] $projects
 */
class Client extends \app\components\TActiveRecord implements CampaignHelper
{

    public $count = 0;

    public $total_paid_country = 0;

    public function __toString()
    {
        $name = $this->id . ': ' . $this->name;
        if (! empty($this->company_name)) {
            $name .= '[' . $this->company_name . ']';
        }
        return (string) $name;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const INHOUSE = 1;

    const RATING_BAD = 1;

    const RATING_NOT_GOOD = 2;

    const RATING_AVERAGE = 3;

    const RATING_GOOD = 4;

    const RATING_EXCELLENT = 5;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "Inactive",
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
                self::STATE_ACTIVE,
                self::STATE_INACTIVE
            ]
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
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

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
        ]);
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {

            $this->created_by_id = User::getCurrentUser();

            $this->created_on = date('Y-m-d H:i:s');
        }
        if (empty($this->rating_id)) {
            $this->rating_id = self::RATING_AVERAGE;
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%pms_client}}';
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
                    'name',
                    'email',
                    'phone',
                    'address',
                    'created_by_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'state_id',
                    'company_id',
                    'total_paid',
                    'created_by_id',
                    'rating_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'total_paid',
                    'total_time',
                    'count'
                ],
                'safe'
            ],
            [
                [
                    'phone'
                ],
                PhoneInputValidator::class
            ],
            [
                [
                    'name',
                    'email',
                    'alternate_email',
                    'company_name',
                    'address'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'phone',
                    'country',
                    'tax_no',
                    'registration_no'
                ],
                'string',
                'max' => 32
            ],
            [
                [
                    'tax_no',
                    'registration_no'
                ],
                'string',
                'max' => 64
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
                    'name',
                    'email',
                    'alternate_email',
                    'country',
                    'phone',
                    'company_name',
                    'address'
                ],
                'trim'
            ],
            [
                [
                    'email'
                ],
                'email'
            ],
            [
                [
                    'email'
                ],
                'filter',
                'filter' => function ($data) {
                    return strtolower($data);
                }
            ],
            [
                [
                    'name'
                ],
                'filter',
                'filter' => function ($data) {
                    return ucwords($data);
                }
            ],
                    
            /* [
                [
                    'company_name'
                ],
                'app\components\validators\TNameValidator'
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
            'name' => Yii::t('app', 'Name'),
            'email' => Yii::t('app', 'Email'),
            'total_paid' => Yii::t('app', 'Total Paid'),
            'phone' => Yii::t('app', 'Phone'),
            'alternate_email' => Yii::t('app', 'Alternate Email'),
            'company_name' => Yii::t('app', 'Company Name'),
            'tax_no' => Yii::t('app', 'Tax No./GST'),
            'registration_no' => Yii::t('app', 'Registration No./CIN'),
            'address' => Yii::t('app', 'Address'),
            'country' => Yii::t('app', 'Country'),
            'rating_id' => Yii::t('app', 'Rating'),
            'state_id' => Yii::t('app', 'State'),
            'company_id' => Yii::t('app', 'Company'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgreements()
    {
        return $this->hasMany(Agreement::class, [
            'client_id' => 'id'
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
    public function getInvoices()
    {
        return $this->hasMany(Invoice::class, [
            'client_id' => 'id'
        ])->cache();
    }

    public function getLastPaymentDate()
    {
        $query = $this->getInvoices()
            ->andwhere([
            'state_id' => Invoice::STATE_PAID
        ])
            ->orderBy('paid_on DESC');
        return $query->one();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjects()
    {
        return $this->hasMany(Project::class, [
            'client_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLeads()
    {
        return $this->hasMany(Lead::class, [
            'client_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompletedProjects()
    {
        return $this->getProjects()->andWhere([
            'in',
            'state_id',
            [
                Project::STATE_CLOSED
            ]
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Agreements'] = [
            'agreements',
            'Agreement',
            'id',
            'client_id'
        ];
        $relations['Invoices'] = [
            'invoices',
            'Invoice',
            'id',
            'client_id'
        ];
        $relations['Projects'] = [
            'projects',
            'Project',
            'id',
            'client_id'
        ];
        $relations['id'] = [
            'feeds',
            'Feed',
            'model_id'
        ];
        $relations['Leads'] = [
            'leads',
            'Lead',
            'id',
            'client_id'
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
        Agreement::deleteRelatedAll([
            'client_id' => $this->id
        ]);
        Invoice::deleteRelatedAll([
            'client_id' => $this->id
        ]);
        Project::deleteRelatedAll([
            'client_id' => $this->id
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
        $json['name'] = $this->name;
        $json['email'] = $this->email;
        $json['total_paid'] = $this->total_paid;
        $json['phone'] = $this->phone;
        $json['alternate_email'] = $this->alternate_email;
        $json['company_name'] = $this->company_name;
        $json['tax_no'] = $this->tax_no;
        $json['registration_no'] = $this->registration_no;
        $json['address'] = $this->address;
        $json['country'] = $this->country;
        $json['rating_id'] = $this->rating_id;
        $json['state_id'] = $this->state_id;
        $json['company_id'] = $this->company_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
            // agreements
            $list = $this->agreements;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['agreements'] = $relationData;
            } else {
                $json['Agreements'] = $list;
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
                $json['CreatedBy'] = $list;
            }
            // invoices
            $list = $this->invoices;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['invoices'] = $relationData;
            } else {
                $json['Invoices'] = $list;
            }
            // projects
            $list = $this->projects;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projects'] = $relationData;
            } else {
                $json['Projects'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $companies = array_keys(self::getCompanyOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->name = $faker->text(10);
            $model->email = $faker->email;
            $model->total_paid = $faker->total_paid;
            $model->phone = $faker->phoneNumber;
            $model->alternate_email = $faker->email;
            $model->company_name = $faker->company;
            $model->address = $faker->address;
            $model->country = $faker->country;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->company_id = $companies[rand(0, count($companies) - 1)];
            $model->created_by_id = User::getCurrentUser();
            $model->save();
        }
    }

    public function getTotalClients()
    {
        $query = Client::find()->cache();
        $query->andWhere([
            'country' => $this->country
        ]);
        return $query->count();
    }

    public static function countryCount($company_id = null)
    {
        $query = self::find()->select([
            'country',
            'COUNT(id) AS count',
            'SUM(total_paid) AS total_paid_country'
        ])->groupBy([
            'country'
        ]);
        if ($company_id != null) {
            $query->andWhere([
                'company_id' => $company_id
            ]);
        }
        $query->groupBy('country');
        $query->orderBy('count DESC');

        $dataProvider = new ActiveDataProvider([
            'query' => $query
            // 'sort' => [
            // 'defaultOrder' => [
            // 'country' => SORT_DESC
            // ]
            // ]
        ]);

        return $dataProvider;
    }

    public function getTotalSpendAmount()
    {
        $query = $this->getInvoices();

        $query->where([
            'state_id' => Invoice::STATE_PAID
        ]);
        return Invoice::getTotalAmount($query);
    }

    public function getTotalPendingAmount()
    {
        $query = $this->getInvoices();

        $query->where([
            'state_id' => Invoice::STATE_SUBMITTED
        ]);
        return Invoice::getTotalAmount($query);
    }

    public function getTotalSpendFormatted()
    {
        return Yii::$app->formatter->asCurrency($this->getTotalSpendAmount(), 'USD');
    }

    public function getTotalPendingFormatted()
    {
        return Yii::$app->formatter->asCurrency($this->getTotalPendingAmount(), 'USD');
    }

    public function getTotalSpendTime()
    {
        $queryProjects = $this->getProjects();

        $queryProjects->select([
            'id'
        ]);
        $queryProjects->where([
            'not in',
            'state_id',
            [
                Project::STATE_NSY
            ]
        ]);

        $query = ProjectStatus::find()->where([
            'in',
            'project_id',
            $queryProjects
        ]);

        return round($query->sum('work_time') / 3600);
    }

    public function getTotalHoursFormatted()
    {
        return $this->total_time . ' Hours';
    }

    public function getCountry()
    {
        if (! is_numeric($this->country)) {
            return $this->country;
        }
        $countries = array_values(World::countries());
        return $countries[$this->country];
    }

    public static function getCountryOptions()
    {
        $countries = World::countries();
        return array_combine($countries, $countries);
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasRankGreaterThan(10000)) {
            return true;
        }

        return false;
    }

    public static function getEmails($states, $types)
    {
        $query = self::find()->cache();

        if (! empty($states)) {
            $query->where([
                'in',
                'state_id',
                $states
            ]);
        }
        if (! empty($types)) {
            $query->andWhere([
                'in',
                'company_id',
                $types
            ]);
        }
        return $query;
    }

    public static function getTypeOptions()
    {
        return self::getCompanyOptions();
    }

    public static function handleAction($rule, $email)
    {
        self::log("handleAction :email: " . $email . '  :rule:' . $rule);

        if ($rule->type_id == Rule::TYPE_COLLECT) {

            return self::parseEmail($email);
            // TODO hanlding for other types.
        }
        return false;
    }

    public static function parseEmail(Email $email)
    {
        $emailID = Email::cleanEmailAddress($email->from);

        if (preg_match('/paypal.com$/', $emailID)) {

            return self::parsePaypalEmail($email);
        }
        if (preg_match('/upwork.com$/', $emailID)) {

            self::log(__FUNCTION__ . ' :  :from_email :' . $emailID);
            if ($emailID == 'donotreply@upwork.com') {
                return self::parseUpworkPaymentEmail($email, $emailID);
            }
            return self::parseUpworkMessageEmail($email, $emailID);
        }
        return false;
    }

    public static function parseUpworkMessageEmail($email, $from_email)
    {
        $rooms = explode('@', $from_email);
        $room = $rooms[0];
        self::log(__FUNCTION__ . ' :  :room :' . $room);

        $dom = new \DOMDocument();
        @$dom->loadHTML($email->content);
        $xpath = new \DOMXPath($dom);

        $xpathQuery = '/html/body/table/tbody/tr/td/div/table[1]/tbody/tr/td/table/tbody/tr/td/table/tbody/tr/td/table/tbody/tr[3]';

        $nodes = $xpath->query($xpathQuery);
        self::log(__FUNCTION__ . ' :count:' . $nodes->count());
        foreach ($nodes as $node) {

            $content = $node->textContent;
            self::log(__FUNCTION__ . ' :  :content found:' . $content);
            if (preg_match('/unread/', $email->subject)) {
                $room = ProjectRoom::find()->where([
                    'like',
                    'room_id',
                    $room
                ])->one();

                if ($room) {
                    self::log(__FUNCTION__ . ' :  :room found:' . $room);
                    $project = $room->project;
                    $project->updateClientFeedback($content);
                    self::log(__FUNCTION__ . ' updateClientFeedback:  :saved:' . $project);
                }
            }
        }
        return true;
    }

    public static function parseUpworkPaymentEmail($email, $emailID)
    {
        $dom = new \DOMDocument();
        @$dom->loadHTML($email->content);

        $nodes = $dom->getElementsByTagName('a');

        self::log(__FUNCTION__ . ' :nodes:' . count($nodes));

        foreach ($nodes as $node) {
            self::log(__FUNCTION__ . 'Not matched:' . $node->textContent);
            if ($node->textContent != 'proposal') {

                continue;
            }
        }

        return true;
    }

    public static function parsePaypalEmail($email)
    {
        $subject = $email->subject;
        $content = $email->content;
        $client = null;

        if (preg_match('/paid/', $subject)) {

            $amount = self::getAmount($content);
            $address = self::getAddress($content);
            $emails = TRegExHelper::findMatching($content, TRegExHelper::PATTERN_EMAIL);
            if (! empty($emails[0])) {
                $client = Client::findByEmail($emails[0][0]);
            }
            $transactionID = self::getTxn(strip_tags($content));
            if ($transactionID) {
                $invoice = Invoice::findOne([
                    'transaction' => $transactionID
                ]);
                if ($invoice && $invoice->isPaid()) {
                    self::log("found: " . $invoice->id);
                    // TODO : update clinet info
                    if ($client == null) {
                        $client = $invoice->client;
                        $client->alternate_email = $emails[0][0];

                        if (empty($client->address)) {
                            $client->address = StringHelper::truncateWords($address, 10);
                        }
                        $client->updateAttributes([
                            'alternate_email',
                            'address'
                        ]);
                        self::log($client . " :updated:alternate_email " . $client->alternate_email);
                    }
                    return true;
                } else {
                    if ($client) {
                        $invoiceQuery = $client->getInvoices()
                            ->andWhere([
                            'amount' => $amount,
                            'state_id' => Invoice::STATE_SUBMITTED
                        ])
                            ->orderBy('id DESC');

                        if ($invoiceQuery->count() == 1) {
                            $invoice = $invoiceQuery->one();
                            if ($invoice) {
                                // lets update state;
                                $invoice->state_id = Invoice::STATE_PAID;
                                $invoice->transaction = $transactionID;
                                $invoice->paid_on = date('Y-m-d H:i:s');
                                // $invoice->created_by_id = self::getCurrentUser();
                                $invoice->save();
                                $invoice->updateHistory('Automatcially Marked paid for email is : ' . $email->id);
                                return true;
                            }
                        }
                    }
                    // TODO add transcation
                }
            }
        }
        return true;
    }

    public static function getAmount($content)
    {
        if (preg_match('/You received a(.*)\p{Sc}(?<amount>(\d{4,})|((\d+(\,|\.))+\d{2,}))\s+(?<currency>[A-Z]{3}) payment/', $content, $matches)) {

            $amount = str_replace(',', '', $matches['amount']);
            $currency = Currency::getByName($matches['currency']);

            self::log("amount :" . $amount);
            self::log("currency :" . $currency);
            return floor(floatval($amount));
        }
        return 0;
    }

    public static function getTxn($content)
    {
        if (preg_match('/Transaction ID: (?<id>[A-Z0-9]+)/', $content, $matches)) {
            $transactionID = $matches['id'];
            self::log("transactionID :" . $transactionID);
            return $transactionID;
        }
        return null;
    }

    public static function getAddress($content)
    {
        if (preg_match('/<!-- AddressDisplayWrapper : start -->(.*)<!-- AddressDisplayWrapper : end -->/', $content, $matches)) {
            $address = strip_tags($matches[0]);
            self::log("address :" . $address);
            return $address;
        }
        return null;
    }

    public static function findByEmail($email)
    {
        return self::find()->where([
            'OR',
            [
                'email' => $email
            ],
            [
                'alternate_email' => $email
            ]
        ])->one();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInboxEmails()
    {
        return $this->hasMany(Email::class, [
            'from' => 'email'
        ])->onCondition([
            'from' => 'alternate_email'
        ]);
    }

    public static function checkExt($file)
    {}

    protected function processFeed($insert, $changedAttributes)
    {
        if ($insert)
            $msg = 'Create new ' . $this->label();
        else {
            $msg = 'Modified ' . $this->label();
            $msg .= $this->getChangedContent($changedAttributes);
        }

        if ($this->hasAttribute('id')) {
            $this->updateFeeds($msg);
        }
    }

    public static function findContact($criteria = null, $onlyActive = true, $last = null)
    {
        $query = self::find();

        if ($onlyActive) {
            $query->where([
                'in',
                'state_id',
                [
                    self::STATE_ACTIVE
                ]
            ]);
        }
        if ($last == null) {
            $query->orderBy(new Expression('rand()'));
        } else {
            $query->andWhere([
                '>',
                'id',
                $last
            ]);
        }

        self::log("Reading : " . $query->count());

        $client = $query->one();

        if ($client) {
            $contact = new Contact();
            $contact->loadDefaultValues();
            $contact->email = $client->email;
            $contact->name = $client->name;
            return $contact;
        }
        return null;
    }

    public static function findContacts($criteria = null, $limit = 0, $order = 0)
    {
        $query = self::find();

        if (isset($criteria['state_id'])) {
            $query->where([
                'in',
                'state_id',
                $criteria['state_id']
            ]);
        }
        if ($order < 0) {
            $query->orderBy(new Expression('rand()'));
        } else {
            $query->andWhere([
                '>',
                'id',
                $order
            ]);
        }

        self::log("Reading : " . $query->count());

        if ($limit) {
            $query = $query->limit($limit);
        }
        $list = [];
        foreach ($query->each() as $client) {
            $contact = new Contact();
            $contact->loadDefaultValues();
            $contact->email = $client->email;
            $contact->name = $client->name;
            $list[$client->id] = $contact;
        }
        return $list;
    }

    public static function getTamplateKeys()
    {
        return [
            'name' => 'Name',
            'date' => 'Today\'s date',
            'projects' => 'Projects',
            'completedProjects' => 'completed Projects',
            'his' => 'his/her',
            'joinCallLink' => 'Video Call URL',
            'actions' => 'Actions links such as a Yes/No'
        ];
    }

    public function getCallHistory()
    {
        return Log::find()->where([
            'to_mobile' => $this->phone
        ])->cache(10);
    }

    public function getMessages()
    {
        return $this->hasMany(Message::class, [
            'to_mobile' => 'phone'
        ]);
    }

    public function getRatingOptions()
    {
        return [
            self::RATING_BAD => "Bad",
            self::RATING_NOT_GOOD => "Not Good",
            self::RATING_AVERAGE => "Average",
            self::RATING_GOOD => "Good",
            self::RATING_EXCELLENT => "Excellent"
        ];
    }

    public function getRatingBadge()
    {
        $list = [
            self::RATING_BAD => "danger",
            self::RATING_NOT_GOOD => "warning",
            self::RATING_AVERAGE => "primary",
            self::RATING_GOOD => "info",
            self::RATING_EXCELLENT => "success"
        ];
        return isset($list[$this->rating_id]) ? Html::tag('span', $this->getRating(), [
            'class' => 'badge bg-' . $list[$this->rating_id]
        ]) : 'Not Defined';
        return StarRating::widget([
            'name' => 'rating_19',
            'pluginOptions' => [
                'displayOnly' => true,
                'stars' => 5,
                'filledStar' => $this->rating_id
            ]
        ]);
    }

    public function getRating()
    {
        $list = self::getRatingOptions();
        return isset($list[$this->rating_id]) ? $list[$this->rating_id] : 'Not Defined';
    }

    /**
     * Mailer contact
     *
     * @return \app\modules\mailer\models\Contact
     */
    public function getMailerContact()
    {
        $contact = new MailerContact();
        $contact->loadDefaultValues();
        $contact->email = $this->email;
        $contact->name = $this->name;
        return $contact;
    }

    public function getProgress()
    {
        if ($this->total_paid > 0) {
            return intval($this->getTotalPendingAmount() / $this->total_paid * 100);
        }
        return 0;
    }

    public function getPerformance()
    {
        if ($this->total_time > 0) {

            return intval($this->total_paid / $this->total_time * 100 / 20);
        }
        return 0;
    }
}
