<?php
namespace app\modules\employee\widgets;

use app\components\TBaseWidget;

class UserExit extends TBaseWidget
{

    public $model = null;

    public function init()
    {
        parent::init();
    }

    public function renderHtml()
    {
        $current_package = $this->model->employee->currentPackage;

        if ($current_package) {
            $lock_date = $current_package->lock_date;
            $exit_date = $this->model->settlement_date;
            if ($exit_date >= $lock_date) {
                $this->visible = false;
            }
        }
        if ($this->visible) {
            ?>

<div class="alert alert-danger" style="text-align: center; color: red;">
	<h3>User exit date is less than package lock date</h3>
</div>

<?php
        }
    }
}