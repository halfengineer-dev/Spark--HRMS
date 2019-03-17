# promis-one-1066

#### About 
This project is replacement for ProMIS .  

## INSTALLATION

1. Go to ***htdocs*** or ***html*** folder.
2. Open your terminal by ***ctrl+alt+t*** , navigate to *htdocs* or *html* folder.
3. Type ***bash scripts/setup.sh***  in terminal. Wait till installation complete.
4. Change you folder permission. Then checkout dev branch by ***git checkout dev***
5. Again type ***bash ./scripts/clone-submodules.sh*** 

> If in case database not uploaded completely run this command ***php console.php installer/install database*** . Remember if you run this command, your previuos data will format completely. I recommend you to never run this comman on live server.

> If you face database credentials permission error, then run command ***php console.php installer/install/database -du admin -dp admin@123*** in my case **admin** is my database username and **admin@123** is my databse password.

> Install default data using : ***php console.php clear/default

#### # RUN PROJECT
1. Goto url http://localhost/
1. Create an admin account. I recommend you to use email as **admin@toxsl.in** and password as **admin@123**
