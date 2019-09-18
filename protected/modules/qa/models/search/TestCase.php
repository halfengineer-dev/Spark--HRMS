<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\qa\models\TestCase as TestCaseModel;

/**
 * TestCase represents the model behind the search form about `app\modules\qa\models\TestCase`.
 */
class TestCase extends TestCaseModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'priority_id', 'platform_id', 'state_id', 'created_by_id'], 'integer'],
            [['type_id',], 'string'],
            [['title', 'description', 'expected_result', 'created_on'], 'safe'],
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
        $query = TestCaseModel::find()->alias('t')->joinWith('type as y');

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
            't.priority_id' => $this->priority_id,
            't.platform_id' => $this->platform_id,
            't.state_id' => $this->state_id,
            't.created_by_id' => $this->created_by_id,
        ]);

        $query->andFilterWhere(['like', 't.id', $this->id])
            ->andFilterWhere(['like', 't.title', $this->title])
            ->andFilterWhere(['like', 't.description', $this->description])
            ->andFilterWhere(['like', 't.expected_result', $this->expected_result])
            ->andFilterWhere(['like', 't.created_on', $this->created_on])
            ->andFilterWhere(['like', 'y.title', $this->type_id]);

        return $dataProvider;
    }
}
