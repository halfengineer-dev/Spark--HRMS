<?php $styleHeader = 'bg-primary';?>  <!--background-class  such as bg-success, bg-warning, bg-primary , bg-purple , bg-info , bg-danger , bg-white , bg-dark , bg-azure , bg-light-green , bg-pink-->
<?php $styleSidebar = 'bg-white';?> <!-- background-color of sidebar bg-white , bg-dark -->
<?php $styleNavbrand ='bg-primary';?>  <!-- background-color of navbrand bg-success, bg-warning, bg-primary , bg-purple , bg-info , bg-danger , bg-white , bg-dark -->
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta name="fragment" content="!">
<title>AdminPro</title>
<meta name="description" content="Responsive Admin Web App">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

<link href="http://fonts.googleapis.com/css?family=Open+Sans:700,600,400" rel="stylesheet" type="text/css">

<!-- Needs images, font... therefore can not be part of main.css -->
<link rel="stylesheet" href="css/font-awesome.css">
<link href="css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/main.css">

</head>
<body>
	<div id="app" class="app">
	 <?php include_once 'navbar.php'; ?>
     <div class="main-container">
        	<?php include_once 'sidebar.php'; ?>
	 <div id="content" class="content-container">

  

   