# employee

Allow manage Employee data.

#Installation Steps

##Steps

 git clone http://192.168.10.21/yii2/modules/employee.git
 
add below code in your .gitmodule file.


    [submodule "protected/modules/employee"]
    path = protected/modules/employee
    url = http://192.168.10.21/yii2/modules/employee.git
	
add below code in web.php file, located at *protected/config/web.php* 


    $config['modules']['employee'] = [
        'class' => 'app\modules\employee\Module'
    ];
    
 add module in side nav bar, located at *protected/base/TBaseController.php*


     if (yii::$app->hasModule('employee'))
                $this->nav_left[] = \app\modules\employee\Module::subNav();


// commands
 - employee/profile/probation-complete (Sync probation for user on complete)
 - employee/profile/hris-to-employee (Migrate claim,fine,wfh,benefit data from hris to employees)
 - employee/xs-sync/users [state] (Sync users to XS remote server. e.g. php console.php employee/xs-sync/users  1)