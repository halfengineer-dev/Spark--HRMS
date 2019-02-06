<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ProjectInvoice as ProjectInvoiceModel;

/**
 * ProjectInvoice represents the model behind the search form about `app\models\ProjectInvoice`.
 */
class ProjectInvoice extends ProjectInvoiceModel
{

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'amount',
                    'gst',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'currency_id',
                    'project_id',
                    'invoiced_on',
                    'paid_on',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function beforeValidate()
    {
        return true;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = ProjectInvoiceModel::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('currency as c');
        
        if (! User::isAdmin()) {
            $query->andWhere([
                'in',
                't.project_id',
                $this->isUserInTeam()
            ]);
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        
        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            't.id' => $this->id,
            't.amount' => $this->amount,
            't.gst' => $this->gst,
            't.invoiced_on' => $this->invoiced_on,
            't.paid_on' => $this->paid_on,
            't.state_id' => $this->state_id,
            't.type_id' => $this->type_id,
            't.created_on' => $this->created_on,
            't.updated_on' => $this->updated_on,
            't.created_by_id' => $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'p.title',
            $this->project_id
        ])
            ->andFilterWhere([
            'like',
            'c.name',
            $this->currency_id
        ]);
        
        return $dataProvider;
    }
}
