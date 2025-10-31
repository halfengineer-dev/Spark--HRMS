<?php
namespace app\modules\employee\widgets;

use app\components\TBaseWidget;
use yii\base\InvalidConfigException;

class Probation extends TBaseWidget
{

    public $model = null;

    public function init()
    {
        parent::init();

        if ($this->model === null) {
            throw new InvalidConfigException("Model cannot be null");
        }

        $this->visible = empty($this->model->probation_completed);
    }

    public function renderHtml()
    {
        ?>
<div class="alert alert-warning"
	style="text-align: center; color: #b36b00;">
	<h3>User is under probation period.</h3>
	<p>
		Probation till: <strong>
                    <?= !empty($this->model->probation_till) ? date('d M Y', strtotime($this->model->probation_till)) : 'N/A' ?>
                </strong>
	</p>
</div>
<?php
    }
}
