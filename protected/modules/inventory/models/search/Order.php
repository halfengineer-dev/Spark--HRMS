<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\inventory\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\Order as OrderModel;

/**
 * Order represents the model behind the search form about `app\modules\inventory\models\Order`.
 */
class Order extends OrderModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'vendor_id', 'quantity', 'type_id', 'state_id'], 'integer'],
            [['inventory_item_id', 'created_by_id'], 'string'],
            [['detail', 'expected_date', 'created_on'], 'safe'],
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
        $query = OrderModel::find()->alias('o')
        ->joinWith('inventoryItem as i')
        ->joinWith('createdBy as cb');
        

		        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
						'defaultOrder' => [
								'id' => SORT_DESC
						]
				]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'o.vendor_id' => $this->vendor_id,
            'o.quantity' => $this->quantity,
            'o.type_id' => $this->type_id,
            'o.state_id' => $this->state_id,
        ]);

        $query->andFilterWhere(['like', 'o.id', $this->id])
            ->andFilterWhere(['like', 'o.detail', $this->detail])
            ->andFilterWhere(['like', 'o.expected_date', $this->expected_date])
            ->andFilterWhere(['like', 'o.created_on', $this->created_on])
            ->andFilterWhere(['like', 'i.title', $this->inventory_item_id])
            ->andFilterWhere(['like', 'cb.full_name', $this->created_by_id]);

        return $dataProvider;
    }
}
