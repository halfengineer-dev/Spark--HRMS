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
<div class="pms-banner-widget banner-hold">
	<div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
		<div class="d-flex align-items-center">
			<div class="rounded-circle bg-white text-danger d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 48px; height: 48px; font-size: 1.4rem; flex-shrink: 0; color: #dc2626;">
				<i class="fa fa-pause-circle"></i>
			</div>
			<div>
				<h4 class="font-weight-bold mb-1 text-white"><?= \Yii::t('app', 'Project is currently on HOLD') ?></h4>
				<p class="mb-0 small text-white opacity-90"><?= \Yii::t('app', 'Development activity is suspended. Please contact the project manager before logging time or tasks.') ?></p>
			</div>
		</div>
		<span class="badge bg-white text-danger font-weight-bold px-3 py-2 shadow-sm" style="color: #dc2626; border-radius: 20px;">
			<i class="fa fa-lock mr-1"></i> STATUS: HOLD
		</span>
	</div>
</div>
<?php
    }
}