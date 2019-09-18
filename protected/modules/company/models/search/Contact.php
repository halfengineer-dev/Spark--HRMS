<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\company\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\company\models\Contact as ContactModel;

/**
 * Contact represents the model behind the search form about `app\modules\company\models\Contact`.
 */
class Contact extends ContactModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'type_id', 'state_id'], 'integer'],
            [['company_id', 'created_by_id'], 'string'],
            [['name', 'landline_no', 'mobile_no', 'email', 'created_on'], 'safe'],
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
        $query = ContactModel::find()->alias('c')
        ->joinWith('company as cm')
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
            'c.type_id' => $this->type_id,
            'c.state_id' => $this->state_id
        ]);

        $query->andFilterWhere(['like', 'c.id', $this->id])
            ->andFilterWhere(['like', 'c.name', $this->name])
            ->andFilterWhere(['like', 'c.landline_no', $this->landline_no])
            ->andFilterWhere(['like', 'c.mobile_no', $this->mobile_no])
            ->andFilterWhere(['like', 'c.email', $this->email])
            ->andFilterWhere(['like', 'c.created_on', $this->created_on])
            ->andFilterWhere(['like', 'cm.title', $this->company_id])
            ->andFilterWhere(['like', 'cb.full_name', $this->created_by_id]);

        return $dataProvider;
    }
}
