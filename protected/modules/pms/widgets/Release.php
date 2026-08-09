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
            $isToday = $release->inToday();
            $bannerClass = $isToday ? 'banner-release-danger' : 'banner-release-warning';
            $badgeColor = $isToday ? '#dc2626' : '#d97706';
            ?>
<div class="pms-banner-widget <?= $bannerClass ?>">
	<div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
		<div class="d-flex align-items-center">
			<div class="rounded-circle bg-white text-dark d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 48px; height: 48px; font-size: 1.4rem; flex-shrink: 0; color: <?= $badgeColor ?> !important;">
				<i class="fa fa-rocket"></i>
			</div>
			<div>
				<h4 class="font-weight-bold mb-1 text-white"><?= \Yii::t('app', 'Upcoming Release Scheduled') ?></h4>
				<p class="mb-0 small text-white opacity-90"><?= \Yii::t('app', 'Target release date: {time}. Please finalize pending pull requests and QA signoffs.', ['time' => Yii::$app->formatter->asRelativeTime($release->release_date . ' 17:00:00')]) ?></p>
			</div>
		</div>
		<span class="badge bg-white font-weight-bold px-3 py-2 shadow-sm" style="color: <?= $badgeColor ?>; border-radius: 20px;">
			<i class="fa fa-clock mr-1"></i> <?= $isToday ? \Yii::t('app', 'RELEASE TODAY') : \Yii::t('app', 'PLANNED RELEASE') ?>
		</span>
	</div>
</div>
<?php
        } else {
            ?>
<div class="pms-banner-widget banner-release-warning">
	<div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
		<div class="d-flex align-items-center">
			<div class="rounded-circle bg-white text-dark d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 48px; height: 48px; font-size: 1.4rem; flex-shrink: 0; color: #d97706 !important;">
				<i class="fa fa-calendar-times"></i>
			</div>
			<div>
				<h4 class="font-weight-bold mb-1 text-white"><?= \Yii::t('app', 'No Active Release Planned') ?></h4>
				<p class="mb-0 small text-white opacity-90"><?= \Yii::t('app', 'No upcoming release schedule found. Contact your project lead to set milestone target dates.') ?></p>
			</div>
		</div>
	</div>
</div>
<?php
        }
    }
}