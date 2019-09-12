<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\finance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\finance\models\ChequeTemplate as ChequeTemplateModel;

/**
 * ChequeTemplate represents the model behind the search form about `app\modules\finance\models\ChequeTemplate`.
 */
class ChequeTemplate extends ChequeTemplateModel
{

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'type_id',
                    'state_id',
                ],
                'integer'
            ],
            [
                [     
                   'created_by_id',
                ],
                'string'
            ],
            [
                [
                    'title',
                    'content_file',
                    'content',
                    'created_on'
                ],
                'safe'
            ]
        ];
    }

    /**
     *
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function beforeValidate()
    {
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
        $query = ChequeTemplateModel::find()->alias('v')->joinWith('createdBy as cb');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'v.type_id' => $this->type_id,
            'v.state_id' => $this->state_id,
        ]);

        $query->andFilterWhere([
            'like',
            'v.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'v.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'v.content_file',
            $this->content_file
        ])
            ->andFilterWhere([
            'like',
            'v.content',
            $this->content
        ])
            ->andFilterWhere([
            'like',
            'v.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);

        return $dataProvider;
    }
}
