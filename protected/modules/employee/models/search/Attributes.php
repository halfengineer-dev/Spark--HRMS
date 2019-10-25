<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Attributes as AttributesModel;

/**
 * Attributes represents the model behind the search form about `app\modules\employee\models\Attributes`.
 */
class Attributes extends AttributesModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'type_id', 'state_id', 'created_by_id', 'employee_id'], 'integer'],
            [['activities', 'hobbies', 'intrests', 'positive_strenghts', 'negative_strengths', 'achivements', 'goal_in_life', 'created_on'], 'safe'],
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
        $query = AttributesModel::find();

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
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'created_by_id' => $this->created_by_id,
            'employee_id' => $this->employee_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'activities', $this->activities])
            ->andFilterWhere(['like', 'hobbies', $this->hobbies])
            ->andFilterWhere(['like', 'intrests', $this->intrests])
            ->andFilterWhere(['like', 'positive_strenghts', $this->positive_strenghts])
            ->andFilterWhere(['like', 'negative_strengths', $this->negative_strengths])
            ->andFilterWhere(['like', 'achivements', $this->achivements])
            ->andFilterWhere(['like', 'goal_in_life', $this->goal_in_life])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
