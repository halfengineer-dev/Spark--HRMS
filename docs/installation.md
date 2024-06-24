<h1 align="center">
    <a href="http://toxsl.com" title="toxsl" target="_blank">
        <img width = "20%" height = "20%" src="https://toxsl.com/themes/toxsl/img/toxsl_logo.png" alt="Toxsl Logo"/>
    </a>
    <br>
   promis-one
    <hr>
</h1>

[![Stable Version](http://192.168.10.21/yii2/promis-one-1066.git)]

This is the promis-one that will help you with pre-installed modules and many more features on just one go .Few steps are going to be performed by the user to setup the project on their workspace.
This setup already has bunch of inbuild modules that are going to help you with your project and some of those are :-

* promis-one
* [PMS Module](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/pms/docs/documentation.md)
* Comments Module
* Sitemap Module
* [Training Module](http://192.168.10.21/yii2/modules/training/docs/documentation.md)
* Quote Module
* Shadow Module
* Backup Module
* Social Module
* Media Module
* Help Module
* Gitlab Module
* [Helpdesk](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/helpdesk/docs/documentation.md)
* [QA](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/qa/docs/documentation.md)
* [Inventory](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/inventory/docs/documentation.md)
* [Review](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/review/docs/documentation.md)
* [Attendance](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/attendance/docs/documentation.md)
* [Company](http:://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/company/docs/documentation.md)
* [Poll](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/poll/docs/documentation.md)
* [Favorite](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/favorite/docs/documentation.md)
* [Report](http://192.168.10.21/yii2/promis-one-1066/blob/master/protected/modules/report/docs/documentation.md)

> NOTE: This git respository will provide you enough modules that are going to help you with your on going projects.
        Make sure you follow the steps to make them working for your projects.

## Installation

The preferred way to install this BASE is through [script](http://192.168.10.21/common/scripts.git).
Make sure you place it in root of your htdocs .

To install script module

```
git clone http://192.168.10.21/common/scripts.git
```
To install promis-one-1066

```
bash script/setup.sh http://192.168.10.21/yii2/promis-one-1066.git
```

Create an empty Database and run this command in the terminal, in the project directory.

```
php console.php module/migrate
```

Run this command to add default data

``` 
php console.php clear/data
```

if you have composer.json

```
composer install --prefer-dist
```

if you need to update vendor again you can use following commands 

```
composer update --prefer-dist --prefer-stable
```

### Service Installation
> Copy   promis.service to  "/etc/systemd/system/"
systemctl enable promis.service
systemctl start promis.service


```
make sure you give READ/WRITE permission to your folder.
```

## License

**www.toxsl.com** 
