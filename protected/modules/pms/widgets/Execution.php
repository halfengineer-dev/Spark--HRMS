<?php
namespace app\modules\pms\widgets;

use app\components\TBaseWidget;
use app\modules\pms\models\Project;
use yii\base\InvalidConfigException;

class Execution extends TBaseWidget
{

    public $model = null;

    public $project = null;

    public function init()
    {
        parent::init();

        if ($this->project == null) {

            if ($this->model != null && $this->model->hasProperty('project')) {
                $this->project = $this->model->project;
            }
            if ($this->project == null) {
                throw new InvalidConfigException(" project cannot be null");
            }
        }

        $date = date('Y-m-d', strtotime('+7 days', strtotime($this->project->created_on)));

        $this->visible = $this->project->state_id == Project::STATE_PLAN && $date < date('Y-m-d');
    }

    public function renderHtml()
    {
        ?>

<div class="alert alert-danger" style="text-align: center; color: red;">
	<h3>Project execution plan pending</h3>
	<p>Please contact project manager for more details.</p>
</div>

<?php
    }
}