<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\company\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\company\models\Branch as BranchModel;

/**
 * Branch represents the model behind the search form about `app\modules\company\models\Branch`.
 */
class Branch extends BranchModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'type_id', 'state_id'], 'integer'],
            [['company_id', 'created_by_id'], 'string'],
            [['title', 'open_date', 'address', 'country', 'created_on'], 'safe'],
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
        $query = BranchModel::find()->alias('b')
        ->joinWith('company as c')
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
            'b.type_id' => $this->type_id,
            'b.state_id' => $this->state_id
        ]);

        $query->andFilterWhere(['like', 'b.id', $this->id])
            ->andFilterWhere(['like', 'b.title', $this->title])
            ->andFilterWhere(['like', 'b.open_date', $this->open_date])
            ->andFilterWhere(['like', 'b.address', $this->address])
            ->andFilterWhere(['like', 'b.country', $this->country])
            ->andFilterWhere(['like', 'b.created_on', $this->created_on])
            ->andFilterWhere(['like', 'c.title', $this->company_id])
            ->andFilterWhere(['like', 'cb.full_name', $this->created_by_id]);

        return $dataProvider;
    }
}
