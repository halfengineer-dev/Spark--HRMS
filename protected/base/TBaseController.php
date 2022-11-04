<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\base;

use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use Yii;
use yii\helpers\StringHelper;
use yii\web\Controller;
use yii\web\HttpException;

abstract class TBaseController extends Controller
{
    use SidebarMenu;

    public $allowedIPs = [
        '127.0.0.1',
        '::1',
        '192.168.*.*'
    ];

    public $layout = '//guest-main';

    public $menu = [];

    public $top_menu = [];

    public $side_menu = [];

    public $user_menu = [];

    public $tabs_data = null;

    public $tabs_name = null;

    public $dryRun = false;

    public $assetsDir = '@webroot/assets';

    public $ignoreDirs = [];

    public $nav_left = [];

    protected $_author = '@jiWebTech';

    // nav-left-medium';
    protected $_pageCaption = '';

    protected $_pageDescription = 'ProMIS.ONE ERP software for managing projects, tasks, employees, payroll, helpdesk and more.';

    protected $_pageKeywords = 'ProMIS.ONE';

    public function beforeAction($action)
    {
        $this->layout = 'main';
        if (Yii::$app->user->isGuest) {
            $this->layout = 'guest-main';
        }

        if (YII_ENV == 'prod' && defined('ENABLE_LDAP') && ! Yii::$app->user->isGuest) {

            $user = Yii::$app->user->identity;
            if (! empty($user) && ! empty($user->profile)) {
                $roaster = $user->profile->getCurrentRoaster();
                if (! $user->hasRank(100000) && ! empty($roaster)) {
                    // check if user not local and onsite not set
                    $ip = Yii::$app->getRequest()->getUserIP();
                    if (! StringHelper::startsWith($ip, '192.168.') && ! $roaster->is_on_site) {
                        // Stopp access;
                        Yii::$app->user->logout();
                        throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page outside office.'));
                    }
                }
            }
        }

        if (defined('ENABLE_IP_LOCK') && Yii::$app->hasModule('security')) {
            if (! Yii::$app->getModule('security')->ipAccessAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page outside office.'));
            }
        }

        if (\Yii::$app->controller->route != '/dashboard/index') {

            $this->menu[] = array(
                'label' => '<i class="fa fa-backward"> </i> Back',
                'title' => 'Back',
                'url' => null,
                'htmlOptions' => [
                    'onclick' => 'window.history.back()'
                ],
                'icon' => 'fa fa-backward',
                'id' => 'back_btn'
            );
        }

        // checks if local access control file exists
        $access = $this->checkLocalAccess();
        if ($access) {
            $this->detachBehavior('access');
            $this->attachBehavior('access', [
                'class' => AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className()
                ],
                'rules' => $access
            ]);
        }

        return parent::beforeAction($action);
    }

    public function checkLocalAccess()
    {
        $class = '\\app\\access\\' . $this->module->id . '\\' . ucfirst($this->id);
        if (class_exists($class)) {
            return $class::getAccessFilters();
        }
        return null;
    }

    public static function moduleList()
    {
        $config = include (DB_CONFIG_PATH . 'web.php');
        // $configConsole = include (DB_CONFIG_PATH . 'console.php');

        $modules = $config['modules'];

        return $modules;
    }
}