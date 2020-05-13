<?php
namespace app\base;

use Yii;
use yii\base\Component;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

/**
 * Class Adldap
 *
 * @package alexeevdv\adldap
 */
class Adldap extends Component
{

    /**
     * Options that will be passed to original Adldap class
     */
    public $options = [];

    /**
     * Original class instance
     */
    private $_instance;

    /**
     *
     * @inheritdoc
     */
    public function init()
    {

        // create a log channel
        $log = new Logger('ldap');
        $log->pushHandler(new StreamHandler(RUNTIME_PATH . '/ldap.log', Logger::WARNING));


        \Adldap\Adldap::setLogger($log);

        $this->_instance = Yii::createObject(\Adldap\Adldap::class, [
            $this->options
        ]);

        parent::init();
    }

    /**
     *
     * @inheritdoc
     */
    public function __call($methodName, $methodParams)
    {
        if (method_exists($this->_instance, $methodName)) {
            return call_user_func_array([
                $this->_instance,
                $methodName
            ], $methodParams);
        }
        return parent::__call($methodName, $methodParams);
    }
}
