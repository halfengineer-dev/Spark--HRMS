##About
This project is ProMIS .

##Installation

The minimum required PHP version is PHP 8. It works best with PHP 8.2.


## INSTALLATION

* Open your terminal with in project.
* Now  run **bash ../scripts/clone-submodules.sh** for clone submodules in your project.
* Go to **protected->modules** and check all common  modules are cloned.
* Run **composer install** for install composer in your project.
* Than **php console.php module/migrate** to install your database.
* Run this command **php console.php clear/data** to default data. ( Optional )


## Installation using docker

* Open your terminal with in project.
* Now  run **bash ../scripts/clone-submodules.sh** for clone submodules in your project.
* Go to **protected->modules** and check all common  modules are cloned.
* Make sure you have docker and docker-compose installed
* Copy .env.sample file to .env file and make required changes
* Run command ** docker-compose -f docker-compose-dev.yml up **                       ## Check http://localhost:2021 (phpmyadmin)
* Run command ** docker exec promis-web-worker-1 composer install **
* Run command ** docker exec promis-web-worker-1 php console.php module/migrate **
* Run command ** docker exec promis-web-worker-1 php console.php clear/data **                 ##It create user table


## Manual Installation

* For manual installation you can refer to **docs/installation.md**


## Development Notes
1.It is neccessary to create a empty file **.dev** in your project.
2.Make sure you give READ/WRITE permission to your **assets and runtime** folder.


#### # RUN PROJECT
1. Goto url http://localhost/
2. Create an admin account. I recommend you to use email as **admin@toxsl.in** and password as **admin@123**
3.If the credential mentioned in the above statement do not work then you can get the credentials from **protected/base/TDefaultData.php**



### CheckList

> NOTE: Refer the [CheckList](docs/checklist.md) for details on all the security concerns and other important parameters of the project before its actual releasing.

### Coding Guidelines

> NOTE: Refer the [Coding Guidelines](docs/coding-guidelines.md) for details on all the security concerns and other important parameters of the project before its actual releasing.

