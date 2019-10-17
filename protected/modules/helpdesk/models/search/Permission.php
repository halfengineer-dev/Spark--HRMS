<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk\models\search;

use app\models\User;
use app\modules\helpdesk\models\Permission as PermissionModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Permission represents the model behind the search form about `app\modules\helpdesk\models\Permission`.
 */
class Permission extends PermissionModel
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
                    'state_id',
                    'priority_id'
                ],
                'integer'
            ],
            [
                [
                    'helpdesk_id',
                    'type_id',
                    'assign_to_id',
                    'created_by_id'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'description',
                    'conclusion',
                    'start_date',
                    'end_date',
                    'expired_date',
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
        $query = PermissionModel::find()->alias('t')
            ->joinWith('helpdesk as h')
            ->joinWith('type as y')
            ->joinWith('assignTo as at')
            ->joinWith('createdBy as cb');

            if (! User::isAdmin()) {
                $query->where([
                    'or',
                    [
                        't.assign_to_id' => \Yii::$app->user->id
                    ],
                    [
                        't.created_by_id' => \Yii::$app->user->id
                    ]
                ]);
            }
            
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'state_id' => SORT_ASC,
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            't.state_id' => $this->state_id,
            't.priority_id' => $this->priority_id
        ]);

        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'h.title',
            $this->helpdesk_id
        ])
            ->andFilterWhere([
            'like',
            't.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            't.description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'y.title',
            $this->type_id
        ])
            ->andFilterWhere([
            'like',
            'at.full_name',
            $this->assign_to_id
        ])
            ->andFilterWhere([
            'like',
            't.conclusion',
            $this->conclusion
        ])
            ->andFilterWhere([
            'like',
            't.start_date',
            $this->start_date
        ])
            ->andFilterWhere([
            'like',
            't.end_date',
            $this->end_date
        ])
            ->andFilterWhere([
            'like',
            't.expired_date',
            $this->expired_date
        ])
            ->andFilterWhere([
            'like',
            't.created_on',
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
