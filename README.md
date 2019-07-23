[![pipeline status](http://192.168.10.21/yii2/promis-one-1066/badges/master/pipeline.svg)](http://192.168.10.21/yii2/promis-one-1066/commits/master)

#### About 
This project is   ProMIS .  

Installation
------------

- The minimum required PHP version of Yii is PHP 5.4.
- It works best with PHP 7.
- [Follow the Installation Guide](http://192.168.10.21/yii2/promis-one-1066/blob/master/docs/installation.md)
in order to get step by step instructions.

Documentation
-------------

- A [Definitive Guide](https://www.yiiframework.com/doc/guide/2.0) cover specifically detail
of the framework.

### Reporting Security issues

Please refer to a [special page at the website](http://192.168.10.33/document/view/id/202)
describing proper workflow for security issue reports.

### Directory Structure

```
config/              all modules paths and application configuration 
docs/                documentation
protected/           core framework code
tests/               tests of the core framework code
```

**In projects**

If you are using Yii 2 base as part of your project there are some important points that you need to takecare throught out of your whole development phase .    

### CheckList

> NOTE: Refer the [CheckList](http://192.168.10.21/yii2/promis-one-1066/blob/master/docs/checklist.md) for details on all the security concerns and other important parameters of the project before its actual releasing.

### Coding Guidelines

> NOTE: Refer the [Coding Guidelines](http://192.168.10.21/yii2/promis-one-1066/blob/master/docs/coding-guidelines.md) for details on all the security concerns and other important parameters of the project before its actual releasing.

### To Run TestCase

> 1st - copy .gitlab-ci.yml and paste in root

> 2nd - upadte composer.json with
	
	"require-dev" : {
	...
	"phpunit/phpunit": "6.*"
	
	}
	
> 3rd - Run this command     ./vendor/bin/codecept run -g guest -v




