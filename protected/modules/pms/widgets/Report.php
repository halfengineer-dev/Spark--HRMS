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
            $this->visible = $this->reportsQuery->count() == 0;
        }
    }

    public function renderHtml()
    {
        ?>

<div class="alert alert-danger" style="text-align: center; color: red;">
	<h3>Project Report Missing</h3>
	<p>Please create project report now. <?php echo Html::a('Report',Url::to(['/pms/project-report/add/','id'=>$this->project->id]))?></p>
</div>

<?php
    }
}