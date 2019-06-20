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
* PMS Module
* Comments Module
* Installer Module
* Sitemap Module
* Training Module
* Quote Module
* Shadow Module
* Backup Module
* Social Module
* Media Module
* Help Module
* Gitlab Module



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

If in case database not uploaded completely run this command

```
php console.php installer/install/database
```

Remember if you run above command, your previous data will format completely. I recommend you to never run this command on live server.

If you face database credentials permission error, then run command php console.php installer/install/database -du admin -dp admin@123 in my case admin is my database username and admin@123 is my database password.


Install default data using : 

``` 
php console.php clear/default
```

if you have composer.json

```
composer install --prefer-dist --prefer-stable
```

if you need to update vendor again you can use following commands 

```
composer update --prefer-dist --prefer-stable
```





## Usage
Once setup is done you need to follow the final setup with the installer .

```
make sure you give READ/WRITE permission to your folder.
```

## License

**www.toxsl.com** 


**Dashboard**

No need to show IT, BDE, HR, DEVELOPER for everyone, it will be for admin only as well as View will change for every indvidual user

Stats will also changes same like the previous promis with pending approval, all stats will show in even sequence not in odd.

**Helpdesk**
 
 1. Help desk module will create for Ticket genration and View where we can add ticket, can see list of tickets, Created ticket and closed tickets.

2. There will be diffrent type Departments we can choose for ticket genration :

**IT**

**HR**

**ADMIN**


3. NOTIFICATIONS : 

Whenever ticket will be created then notification will be send to that person who is assigned for that particular ticket.

Email will be come to that person as well who has genrated the ticket.

Number of days allowed for acess email send to user who has created ticket under permission Type Ticket 

Email notifications will send to Assigned user as well for no of due days.

email will be come for state change for example (rejected/assigned/underreview) 

Once allowed days about to expire then day before email will be send to user as reminder.



4. When we create ticket then there is two type categories :

Permission based : where user will request for the login credintional and it has some timeline for the  user for acess for eg: 

How many days allowed to that user for the acess. 
il
Report Based : Where user will explain Complete reason. 

5. Add ticket: 

Title feild (it will show suggestions, if ticket is created already or not, if already created then it will not create new one if previous one exsit)

It will show Help suggestions as well if there is similar kind of ticket will be genrated. 

Text area : User will explain all the details.

6. Ticket Code : 

Once ticket will be created then there will be Tikcet Code will be genrated for that particular ticket. 


7. State: 

There should be State also defined that it is on NEW, ASSIGNED, INPROGRESS, REJECTED, FIXED, UNDERREVIEW. 

Fixed action can be perform from that user who has genrate the ticket.

8. Comment section 

This section will be like Threat where reply can be done. Everything will be done under one ticket all discussion. 

**Trainings**


There are sessions only and everything will be under sessions not show out of the session like attendies, feedback, skills.

If training will create then it will be current date to 7 days.

View of session feilds need to improve. 

State should be correct everywhere. 

Approved, scahdeule 

Agenda will be on first even the form layout should be improve.

View, add attandies, skills 

**Clone**


If we will clone then there should be option for checkbox to ask if you want to continue previous data or not.

**PMS**


It should be very specific for every  There should not be any other things, user can see thier own tasks  as well as user can see pending tasks.

Platform should be linked

everything should be in proper layout and show on up which is more important For example END DATE, START DATE.


>Task Links

Task ID 
Correct task
Relation with previous tasks.


If there is any duplicay then there should be an option to Mark as duplicate. 

Option for add link.

ADD/VIEW/ DELETE 



