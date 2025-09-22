
## electricity

## INSTALLATION 

## If you need to install single module 

Steps-
1. Go to ***htdocs*** or ***html*** folder.
2. Then, Go to your project->protected->modules and Open your terminal by ***ctrl+alt+t*** . 
3. Type ***git clone  http://192.168.10.21/bootstrap5/modules/electricity.git*** in your terminal. Wait till installation complete.
4. After clone run (project->protected->modules) this command php console.php installer/install/module -m=api in termianl. Open your terminal by ctrl+alt+t .4. 

> add below code in your .gitmodule file.

        [submodule "protected/modules/electricity"]
        path = protected/modules/electricity        url = http://192.168.10.21/bootstrap5/modules/electricity.git

> add below code in web.php file, located at protected/config/web.php

        $config['modules']['electricity'] = [
         'class' => 'app\modules\electricity\Module'
        ];

> add module in side nav bar, located at protected/base/TBaseController.php

         if (yii::$app->hasModule('electricity'))
                   $this->nav_left[] = \app\modules\electricity\Module::subNav();

## During setup new project > you need to use these steps

Steps- 
1. Go to ***htdocs*** or ***html*** > you project .
2. 1st check  .gitmodule file electricity module lines ( exists or not)

        [submodule "protected/modules/electricity"]
        path = protected/modules/electricity        url = http://192.168.10.21/boot/modules/electricity.git

3. Then, run (in your project root)  ***bash ../scripts/clone-submodules.sh*** in your terminal.



### Cleanup Process

**Purpose:**  Automated cleanup is crucial for maintaining performance and preventing storage issues.
**Usage:** //todo 


### Commands

**Purpose:**  Automated data expiration maintains data freshness and storage efficiency.
**Usage:** //todo 


### Widget Details

This section outlines the architecture and implementation details of the available widgets.

**Widget List:**

*   **Widget Name:** `widget-name`
    *   **Module:** `widgets/widget-name`
    *   **Description:** Provides a high-level overview of key metrics.
    *   **Usage:** how to use with syntax.
    *   **Dependencies:** //todo


 
