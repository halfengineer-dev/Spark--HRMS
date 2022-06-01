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
        ?>
<div class="alert alert-<?=$this->alertClass?>"
	style="text-align: center; color: red;">
	<h3><?=$this->remainingDaysMSG?></h3>
	<p>Please create project report now. <?=Html::a('Report', Url::to(['/pms/project-report/add/','id' => $this->project->id]))?></p>
</div>
<?php
    }
}