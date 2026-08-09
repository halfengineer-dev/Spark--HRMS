<?php
namespace app\modules\pms\widgets;

use app\components\TBaseWidget;
use app\modules\workflow\models\Approval;
use app\modules\workflow\models\Lock;
use Yii;
use yii\base\InvalidConfigException;
use app\modules\pms\models\Project;
use yii\helpers\Url;
use yii\helpers\Html;

class Report extends TBaseWidget
{

    public $model = null;

    public $project = null;

    public $reportsQuery = null;

    public $remainingDaysMSG = null;

    public $alertClass = 'danger';

    const REPORT_REQUIRED_MAX_DAYS = 15;

    const ALERT_LIMIT = 4;

    public function init()
    {
        parent::init();

        if ($this->project == null) {
            if ($this->model != null && $this->model instanceof Project) {
                $this->project = $this->model;
            } elseif ($this->model != null && $this->model->hasProperty('project')) {
                $this->project = $this->model->project;
            }
            if ($this->project == null) {
                throw new InvalidConfigException(" project cannot be null");
            }
        }
        $this->visible = false;
        if ($this->project->isActive() && $this->project->track_budget) {
            $this->reportsQuery = $this->project->getProjectReportsInLast15Days();

            if ($this->reportsQuery->count() == 0) {
                $this->visible = true;
                $this->remainingDaysMSG = "Project Report Missing";
            } else {
                $this->reportsQuery = $this->reportsQuery->one();
                $d1 = new \DateTime($this->reportsQuery->created_on);
                $d2 = new \DateTime(date('Y-m-d'));
                $diff = $d1->diff($d2);
                $remainingDays = self::REPORT_REQUIRED_MAX_DAYS - $diff->d;
                if ($remainingDays < self::ALERT_LIMIT) {
                    $this->alertClass = 'warning';
                    $this->remainingDaysMSG = "Submit Project Report In $remainingDays Days";
                    $this->visible = true;
                }
            }
        }
    }

    public function renderHtml()
    {
        $bannerClass = ($this->alertClass == 'danger') ? 'banner-report-danger' : 'banner-report-warning';
        ?>
<div class="pms-banner-widget <?= $bannerClass ?>">
	<div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
		<div class="d-flex align-items-center">
			<div class="rounded-circle bg-white text-dark d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 48px; height: 48px; font-size: 1.4rem; flex-shrink: 0; color: #d97706 !important;">
				<i class="fa fa-exclamation-triangle"></i>
			</div>
			<div>
				<h4 class="font-weight-bold mb-1 text-white"><?= Html::encode($this->remainingDaysMSG) ?></h4>
				<p class="mb-0 small text-white opacity-90"><?= \Yii::t('app', 'Regular status reporting keeps stakeholders aligned. Please submit your update.') ?></p>
			</div>
		</div>
		<?= Html::a('<i class="fa fa-plus-circle mr-1"></i> ' . \Yii::t('app', 'Create Project Report'), Url::to(['/pms/project-report/add/', 'id' => $this->project->id]), ['class' => 'btn btn-sm btn-light font-weight-bold shadow-sm px-3 py-2', 'style' => 'color: #d97706; border-radius: 20px;']) ?>
	</div>
</div>
<?php
    }
}