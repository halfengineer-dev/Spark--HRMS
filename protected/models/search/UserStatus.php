<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\UserStatus as UserStatusModel;

/**
 * UserStatus represents the model behind the search form about `app\models\UserStatus`.
 */
class UserStatus extends UserStatusModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'work_time', 'extra_time', 'final_time', 'state_id', 'type_id', 'created_by_id'], 'integer'],
            [['date', 'work_done', 'work_pending', 'extra_work', 'created_on'], 'safe'],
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
        $query = UserStatusModel::find();
        if( Yii::$app->controller->action->id == 'rejected'){
            $query = UserStatusModel::find()->where(['state_id' => UserStatusModel::STATE_REJECTED]);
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
            'work_time' => $this->work_time,
            'extra_time' => $this->extra_time,
            'final_time' => $this->final_time,
            'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'created_by_id' => $this->created_by_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'date', $this->date])
            ->andFilterWhere(['like', 'work_done', $this->work_done])
            ->andFilterWhere(['like', 'work_pending', $this->work_pending])
            ->andFilterWhere(['like', 'extra_work', $this->extra_work])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
