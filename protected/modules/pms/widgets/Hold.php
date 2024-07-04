<?php
namespace app\modules\pms\widgets;

use app\components\TBaseWidget;
use app\modules\pms\models\Project;
use yii\base\InvalidConfigException;

class Hold extends TBaseWidget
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

        $this->visible = $this->project->state_id == Project::STATE_HOLD;
    }

    public function renderHtml()
    {
        ?>

<div class="alert alert-danger" style="text-align: center; color: red;">
	<h3>Project on HOLD. Don't work on it.</h3>
	<p>Please contact project manager for more details.</p>
</div>

<?php
    }
}