<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\Task as TaskModel;

/**
 * Task represents the model behind the search form about `app\modules\pms\models\Task`.
 */
class Task extends TaskModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'project_id', 'type_id', 'state_id', 'platform_id', 'test_request_id', 'duplicate_id', 'priority_id', 'estimated_time', 'actual_time', 'assign_to_id', 'created_by_id'], 'integer'],
            [['title', 'description', 'conclusion', 'start_date', 'end_date', 'created_on'], 'safe'],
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
        $query = TaskModel::find();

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
            'project_id' => $this->project_id,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'platform_id' => $this->platform_id,
            'test_request_id' => $this->test_request_id,
            'duplicate_id' => $this->duplicate_id,
            'priority_id' => $this->priority_id,
            'estimated_time' => $this->estimated_time,
            'actual_time' => $this->actual_time,
            'assign_to_id' => $this->assign_to_id,
            'created_by_id' => $this->created_by_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'conclusion', $this->conclusion])
            ->andFilterWhere(['like', 'start_date', $this->start_date])
            ->andFilterWhere(['like', 'end_date', $this->end_date])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
