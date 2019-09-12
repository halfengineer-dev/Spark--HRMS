<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\finance\models\CurrencyLog as CurrencyLogModel;

/**
 * CurrencyLog represents the model behind the search form about `app\modules\finance\models\CurrencyLog`.
 */
class CurrencyLog extends CurrencyLogModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'state_id', 'type_id'], 'integer'],
            [['currency_id'], 'string'],
            [['ex_rate'], 'number'],
            [['created_on'], 'safe'],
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
        $query = CurrencyLogModel::find()->alias('cl')->joinWith('currency as c');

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
            'cl.ex_rate' => $this->ex_rate,
            'cl.state_id' => $this->state_id,
            'cl.type_id' => $this->type_id,
        ]);

        $query->andFilterWhere(['like', 'cl.id', $this->id])
            ->andFilterWhere(['like', 'cl.created_on', $this->created_on])
            ->andFilterWhere(['like', 'c.name', $this->currency_id]);

        return $dataProvider;
    }
}
