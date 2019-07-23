<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa\models\search;

use app\models\User;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\qa\models\Request as RequestModel;

/**
 * Request represents the model behind the search form about `app\modules\qa\models\Request`.
 */
class Request extends RequestModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'platform_id', 'test_plan_id', 'project_id', 'type_id', 'state_id', 'priority_id', 'progress_id', 'assign_to_id', 'created_by_id'], 'integer'],
            [['title', 'description', 'build_path', 'build_access', 'check_date', 'start_date', 'end_date', 'result', 'created_on', 'update_time'], 'safe'],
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
        $query = RequestModel::find();
        if (!User::hasRole('Manager')) {
            $query->andWhere([
                'assign_to_id' =>  \Yii::$app->user->id     
            ]);
        }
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
            'platform_id' => $this->platform_id,
            'test_plan_id' => $this->test_plan_id,
            'project_id' => $this->project_id,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'priority_id' => $this->priority_id,
            'progress_id' => $this->progress_id,
            'assign_to_id' => $this->assign_to_id,
            'created_by_id' => $this->created_by_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'build_path', $this->build_path])
            ->andFilterWhere(['like', 'build_access', $this->build_access])
            ->andFilterWhere(['like', 'check_date', $this->check_date])
            ->andFilterWhere(['like', 'start_date', $this->start_date])
            ->andFilterWhere(['like', 'end_date', $this->end_date])
            ->andFilterWhere(['like', 'result', $this->result])
            ->andFilterWhere(['like', 'created_on', $this->created_on])
            ->andFilterWhere(['like', 'update_time', $this->update_time]);

        return $dataProvider;
    }
}
