<?php
namespace app\modules\pms\widgets;

use app\components\TBaseWidget;
use Yii;
use yii\base\InvalidConfigException;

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
        $this->todaysReleasesQuery = $this->project->nextRelease();

        $this->visible = $this->project->track_budget && $this->project->isActive();
    }

    public function renderHtml()
    {
        $release = $this->todaysReleasesQuery->one();
        if ($release) {
            ?>

<div
	class="alert alert-<?php  echo $release->inToday() ? 'danger':'warning'?>"
	style="text-align: center; color: red;">
	<h3>Release: <?php echo Yii::$app->formatter->asRelativeTime($release->release_date . ' 17:00:00')?></h3>
	<p>Please contact project manager for more details.</p>
</div>

<?php
        } else {
            ?>

<div class="alert alert-danger" style="text-align: center; color: red;">
	<h3>NO RELEASE PLANNED YET</h3>
	<p>Please contact project manager for more details.</p>
</div>

<?php
        }
    }
}