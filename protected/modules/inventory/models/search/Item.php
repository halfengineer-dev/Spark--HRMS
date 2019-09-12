<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\inventory\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\inventory\models\Item as ItemModel;

/**
 * Item represents the model behind the search form about `app\modules\inventory\models\Item`.
 */
class Item extends ItemModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'min_threshold', 'max_threshold', 'state_id', 'current_stock', 'company_id'], 'integer'],
            [['type_id', 'created_by_id'], 'string'],
            [['title', 'created_on'], 'safe'],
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
        $query = ItemModel::find()->alias('i')
        ->joinWith('type as t')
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
            'i.min_threshold' => $this->min_threshold,
            'i.max_threshold' => $this->max_threshold,
            'i.state_id' => $this->state_id,
            'i.current_stock' => $this->current_stock,
            'i.company_id' => $this->company_id,
        ]);

        $query->andFilterWhere(['like', 'i.id', $this->id])
            ->andFilterWhere(['like', 'i.title', $this->title])
            ->andFilterWhere(['like', 'i.created_on', $this->created_on])
            ->andFilterWhere(['like', 't.title', $this->type_id])
            ->andFilterWhere(['like', 'cb.full_name', $this->created_by_id]);

        return $dataProvider;
    }
}
