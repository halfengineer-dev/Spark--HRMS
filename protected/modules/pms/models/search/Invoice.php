<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\Invoice as InvoiceModel;

/**
 * Invoice represents the model behind the search form about `app\modules\pms\models\Invoice`.
 */
class Invoice extends InvoiceModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'amount', 'currency_type_id', 'gst', 'type_id', 'state_id', 'project_id', 'milestone_id', 'client_id', 'company_id', 'created_by_id'], 'integer'],
            [['invoiced_on', 'paid_on', 'description', 'created_on'], 'safe'],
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
    public function beforeValidate(){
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
        $query = InvoiceModel::find();

		        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
						'defaultOrder' => [
								'id' => SORT_DESC
						]
				]
        ]);

        if (!($this->load($params) && $this->validate())) {
            $query->andFilterWhere([
                'in',
                'DATE(invoiced_on)',
                $params
            ]);

            return $dataProvider;
        }

        $query->andFilterWhere([
            'amount' => $this->amount,
            'currency_type_id' => $this->currency_type_id,
            'gst' => $this->gst,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'project_id' => $this->project_id,
            'milestone_id' => $this->milestone_id,
            'client_id' => $this->client_id,
            'company_id' => $this->company_id,
            'created_by_id' => $this->created_by_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'invoiced_on', $this->invoiced_on])
            ->andFilterWhere(['like', 'paid_on', $this->paid_on])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
