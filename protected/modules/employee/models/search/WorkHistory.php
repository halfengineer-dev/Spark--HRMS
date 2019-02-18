<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\WorkHistory as WorkHistoryModel;

/**
 * WorkHistory represents the model behind the search form about `app\modules\employee\models\WorkHistory`.
 */
class WorkHistory extends WorkHistoryModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'relieving_type_id', 'created_by_id', 'employee_id'], 'integer'],
            [['company_name', 'is_current_job', 'designation', 'salary', 'work_description', 'projects_done', 'leaving_reason', 'start_date', 'end_date', 'create_time'], 'safe'],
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
        $query = WorkHistoryModel::find();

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
            'relieving_type_id' => $this->relieving_type_id,
            'created_by_id' => $this->created_by_id,
            'employee_id' => $this->employee_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'company_name', $this->company_name])
            ->andFilterWhere(['like', 'is_current_job', $this->is_current_job])
            ->andFilterWhere(['like', 'designation', $this->designation])
            ->andFilterWhere(['like', 'salary', $this->salary])
            ->andFilterWhere(['like', 'work_description', $this->work_description])
            ->andFilterWhere(['like', 'projects_done', $this->projects_done])
            ->andFilterWhere(['like', 'leaving_reason', $this->leaving_reason])
            ->andFilterWhere(['like', 'start_date', $this->start_date])
            ->andFilterWhere(['like', 'end_date', $this->end_date])
            ->andFilterWhere(['like', 'create_time', $this->create_time]);

        return $dataProvider;
    }
}
