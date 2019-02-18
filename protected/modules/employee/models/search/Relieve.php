<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Relieve as RelieveModel;

/**
 * Relieve represents the model behind the search form about `app\modules\employee\models\Relieve`.
 */
class Relieve extends RelieveModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'employee_id', 'type_id', 'state_id', 'create_user_id'], 'integer'],
            [['title', 'submit_date', 'reason', 'last_working_date', 'settlement_date', 'settlement_amount', 'settlement_mode', 'reference_no', 'clearance_list', 'conclusion', 'create_time'], 'safe'],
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
        $query = RelieveModel::find();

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
            'employee_id' => $this->employee_id,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'create_user_id' => $this->create_user_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'submit_date', $this->submit_date])
            ->andFilterWhere(['like', 'reason', $this->reason])
            ->andFilterWhere(['like', 'last_working_date', $this->last_working_date])
            ->andFilterWhere(['like', 'settlement_date', $this->settlement_date])
            ->andFilterWhere(['like', 'settlement_amount', $this->settlement_amount])
            ->andFilterWhere(['like', 'settlement_mode', $this->settlement_mode])
            ->andFilterWhere(['like', 'reference_no', $this->reference_no])
            ->andFilterWhere(['like', 'clearance_list', $this->clearance_list])
            ->andFilterWhere(['like', 'conclusion', $this->conclusion])
            ->andFilterWhere(['like', 'create_time', $this->create_time]);

        return $dataProvider;
    }
}
