<?php
namespace app\modules\pms\widgets;

use app\components\TBaseWidget;
use app\modules\workflow\models\Approval;
use app\modules\workflow\models\Lock;
use Yii;
use yii\base\InvalidConfigException;
use app\modules\pms\models\Project;

class Release extends TBaseWidget
{

    public $model = null;

    public $project = null;

    public $todaysReleasesQuery = null;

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
        $this->todaysReleasesQuery = $this->project->inReleaseToday();

        $this->visible = $this->todaysReleasesQuery->count();
    }

    public function renderHtml()
    {
        ?>
<?php
        if ($this->project->state_id != Project::STATE_CLOSED && $this->project->state_id != Project::STATE_FAILED) {
            ?>
<div class="alert alert-danger" style="text-align: center; color: red;">
	<h3>In Release TODAY</h3>
	<p>Please contact project manager for more details.</p>
</div>
<?php }?>
<?php
    }

    protected function getPendingLocks()
    {
        $query = Lock::find()->where([
            'user_id' => Yii::$app->user->id,
            'state_id' => Lock::STATE_REQUESTED
        ]);

        return $query->count();
    }

    protected function getPendingAprovals()
    {
        $query = Approval::find()->where([
            'user_id' => Yii::$app->user->id,
            'state_id' => Approval::STATE_PENDING
        ]);

        return $query->count();
    }
}