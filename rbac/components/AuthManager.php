<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\rbac\components;

use app\modules\rbac\models\Rule;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\caching\CacheInterface;
use yii\di\Instance;
use yii\rbac\CheckAccessInterface;

/**
 * DbManager represents an authorization manager that stores authorization information in database.
 */
class AuthManager extends Component implements CheckAccessInterface
{
    protected $defaultRoles = [];
    
    public $groupModel = 'app\models\Department';

    public $roleModel = 'app\models\UserRole';

    public $userModel = 'app\models\User';

    public $cache;

    public $cacheKey = 'rbac';

    /**
     *
     * @var Rule[] all auth rules (name => Rule)
     */
    protected $rules;

    /**
     *
     * @var array auth item parent-child relationships (childName => list of parents)
     */
    protected $parents;

    /**
     * Initializes the application component.
     * This method overrides the parent implementation by establishing the database connection.
     */
    public function init()
    {
        parent::init();
        
        if ($this->cache !== null) {
            $this->cache = Instance::ensure($this->cache, 'yii\caching\CacheInterface');
        }
    }

    private $_checkAccessAssignments = [];

    /**
     *
     * {@inheritdoc}
     */
    public function checkAccess($userId, $permissionName, $params = [])
    {
        $user = Rule::getUserModel($userId);
        
        if (isset($this->_checkAccessAssignments[$userId])) {
            $assignments = $this->_checkAccessAssignments[$userId];
        } else {
            $assignments = $this->getAssignments($userId);
            $this->_checkAccessAssignments[$userId] = $assignments;
        }
        
        $this->loadFromCache();
        if ($this->rules !== null) {
            return $this->checkAccessFromCache($user, $permissionName, $params, $assignments);
        }
        
        return $this->checkAccessRecursive($user, $permissionName, $params, $assignments);
    }

    /**
     * Performs access check for the specified user based on the data loaded from cache.
     * This method is internally called by [[checkAccess()]] when [[cache]] is enabled.
     *
     * @param string|int $user
     *            the user ID. This should can be either an integer or a string representing
     *            the unique identifier of a user. See [[\yii\web\User::id]].
     * @param string $itemName
     *            the name of the operation that need access check
     * @param array $params
     *            name-value pairs that would be passed to rules associated
     *            with the tasks and roles assigned to the user. A param with name 'user' is added to this array,
     *            which holds the value of `$userId`.
     * @param Assignment[] $assignments
     *            the assignments to the specified user
     * @return bool whether the operations can be performed by the user.
     * @since 2.0.3
     */
    protected function checkAccessFromCache($user, $itemName, $params, $assignments)
    {
        if (! isset($this->rules[$itemName])) {
            return false;
        }
        
        $item = $this->rules[$itemName];
        
        if (! $this->executeRule($user, $item, $params)) {
            return false;
        }
        
        if (isset($assignments[$itemName]) || in_array($itemName, $this->defaultRoles)) {
            return true;
        }
        
        if (! empty($this->parents[$itemName])) {
            foreach ($this->parents[$itemName] as $parent) {
                if ($this->checkAccessFromCache($user, $parent, $params, $assignments)) {
                    return true;
                }
            }
        }
        
        return false;
    }

    /**
     * Performs access check for the specified user.
     * This method is internally called by [[checkAccess()]].
     *
     * @param string|int $user
     *            the user ID. This should can be either an integer or a string representing
     *            the unique identifier of a user. See [[\yii\web\User::id]].
     * @param string $itemName
     *            the name of the operation that need access check
     * @param array $params
     *            name-value pairs that would be passed to rules associated
     *            with the tasks and roles assigned to the user. A param with name 'user' is added to this array,
     *            which holds the value of `$userId`.
     * @param Assignment[] $assignments
     *            the assignments to the specified user
     * @return bool whether the operations can be performed by the user.
     */
    protected function checkAccessRecursive($user, $itemName, $params, $assignments)
    {
        if (($item = $this->getRule($itemName)) === null) {
            return false;
        }
        
        if (! $this->executeRule($user, $item, $params)) {
            return false;
        }
        
        if (isset($assignments[$itemName]) || in_array($itemName, $this->defaultRoles)) {
            return true;
        }
        
        return false;
    }

    protected function executeRule($user, $item, $params)
    {
        if ($item === null) {
            return false;
        }
        if ($item instanceof Rule) {
            return $item->execute($user, $params);
        }
        
        throw new InvalidConfigException("Rule not found: {$item->name}");
    }

    public function getAssignments($userID)
    {
        $assignments = Rule::findActive()->andWhere([
            'user_id' => $userID
        ])->all();
        
        return $assignments;
    }

    public function getRule($name)
    {
        if ($this->rules !== null) {
            return isset($this->rules[$name]) ? $this->rules[$name] : null;
        }
        
        $data = Rule::findActive()->andWhere([
            'like',
            'name',
            $name
        ])->one();
        
        return $data;
    }

    public function getRules()
    {
        if ($this->rules == null) {
            
            $query = Rule::findActive();
            foreach ($query->each() as $rule) {
                $this->rules[$rule->name] = $rule;
            }
        }
        
        return $this->rules;
    }

    public function removeAllRules()
    {
        Rule::truncate();
        
        $this->invalidateCache();
    }

    public function invalidateCache()
    {
        if ($this->cache !== null) {
            $this->cache->delete($this->cacheKey);
            $this->rules = null;
            $this->parents = null;
        }
        $this->_checkAccessAssignments = [];
    }

    public function loadFromCache()
    {
        if (! $this->cache instanceof CacheInterface) {
            return;
        }
        
        $data = $this->cache->get($this->cacheKey);
        if (is_array($data) && isset($data[0], $data[1])) {
            list ($this->rules, $this->parents) = $data;
            return;
        }
        
        $this->getRules();
        
        $this->cache->set($this->cacheKey, [
            $this->rules,
            $this->parents
        ]);
    }
}
