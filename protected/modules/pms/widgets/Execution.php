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
<div class="pms-banner-widget banner-execution">
	<div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
		<div class="d-flex align-items-center">
			<div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 48px; height: 48px; font-size: 1.4rem; flex-shrink: 0; color: #4f46e5 !important;">
				<i class="fa fa-cogs"></i>
			</div>
			<div>
				<h4 class="font-weight-bold mb-1 text-white"><?= \Yii::t('app', 'Project Execution Plan Pending') ?></h4>
				<p class="mb-0 small text-white opacity-90"><?= \Yii::t('app', 'Project planning phase has exceeded target duration. Please finalize execution plan with your project lead.') ?></p>
			</div>
		</div>
		<span class="badge bg-white text-primary font-weight-bold px-3 py-2 shadow-sm" style="color: #4f46e5; border-radius: 20px;">
			<i class="fa fa-clipboard-list mr-1"></i> PLAN PENDING
		</span>
	</div>
</div>
<?php
    }
}