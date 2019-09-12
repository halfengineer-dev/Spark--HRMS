<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\helpdesk\models\TicketType as TicketTypeModel;

/**
 * TicketType represents the model behind the search form about `app\modules\helpdesk\models\TicketType`.
 */
class TicketType extends TicketTypeModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'state_id'], 'integer'],
            [['type_id', 'created_by_id'], 'string'],
            [['title', 'description'], 'safe'],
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
        $query = TicketTypeModel::find()->alias('h')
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
            'h.state_id' => $this->state_id,
        ]);

        $query->andFilterWhere(['like', 'h.id', $this->id])
            ->andFilterWhere(['like', 'h.title', $this->title])
            ->andFilterWhere(['like', 't.title', $this->type_id])
            ->andFilterWhere(['like', 'h.description', $this->description])
            ->andFilterWhere(['like', 'cb.full_name', $this->created_by_id]);

        return $dataProvider;
    }
}
