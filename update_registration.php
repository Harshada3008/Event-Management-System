<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    
    <!-- theme meta -->
    <meta name="theme-name" content="quixlab" />
  
    <title>Update Student Registration</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <!-- Pignose Calender -->
    <link href="./plugins/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet">
    <!-- Chartist -->
    <link rel="stylesheet" href="./plugins/chartist/css/chartist.min.css">
    <link rel="stylesheet" href="./plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css">
    <!-- Custom Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

</head>

<body>

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">
        <?php include "header.php"; include "config.php"; ?>

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">

            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Student Registration</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Add Student Registration</a></li>
                    </ol>
                </div>
            </div>
            <?php 
                $query=mysqli_query($connect,"select * from student where sid='".$_GET['sid']."'") or die(mysqli_error($connect));
                $fetch=mysqli_fetch_array($query) 
            ?> 
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-validation">
                                    <form class="form-valide" action="#" method="post">
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="name">Student Name 
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input value="<?php echo $fetch['sname']; ?>" type="text" class="form-control" id="sname" name="sname" placeholder="Enter a name..">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="email">Email 
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input value="<?php echo $fetch['semail']; ?>" type="text" class="form-control" id="semail" name="semail" placeholder="Your valid email.">
                                            </div>
                                        </div>                                      
                                                                               
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="class">Class <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <select name="sclass" class="form-control" id="sclass" required="">
                                            <option value="">Select Class</option>
                                                <?php
                                
                                                $query1=mysqli_query($connect,"select * from student order by sclass asc");
                                                while($row=mysqli_fetch_array($query1)){
                                                    extract($row);

                                                ?>
                                            <option value="<?php echo $row['sclass'];?>" 
                                            <?php if($row['sid']==$fetch['sid']) {echo "selected";} ?>>
                                            <?php echo $row['sclass'];?></option>
                                            <?php  }?>
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="rolll no">Roll No <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input value="<?php echo $fetch['sroll_no']; ?>" type="text" class="form-control" id="sroll_no" name="sroll_no" placeholder="Enter you roll number">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-website">Event <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                            <select name="event_name" class="form-control" id="event_id" required="">
                                            <option value="">Select Event</option>
                                                <?php
                                
                                                $query1=mysqli_query($connect,"select * from student order by sname asc");
                                                while($row=mysqli_fetch_array($query1)){
                                                    extract($row);

                                                ?>
                                            <option value="<?php echo $row['event_name'];?>" 
                                            <?php if($row['sid']==$fetch['sid']) {echo "selected";} ?>>
                                            <?php echo $row['event_name'];?></option>
                                            <?php  }?>
                                            </select>   
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="smobile">Mobile no <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input value="<?php echo $fetch['smobile']; ?>" type="text" class="form-control" id="smobile" name="smobile" placeholder="Enter mobile no">
                                            </div>
                                        </div>                                       
                
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" name="update" class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #/ container -->

        </div>
        <!--**********************************
            Content body end
        ***********************************-->
        
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->
    <?php include "footer.php"; ?>
    <!--**********************************
        Scripts
    ***********************************-->
    <script src="plugins/common/common.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/gleek.js"></script>
    <script src="js/styleSwitcher.js"></script>

    <!-- Chartjs -->
    <script src="./plugins/chart.js/Chart.bundle.min.js"></script>
    <!-- Circle progress -->
    <script src="./plugins/circle-progress/circle-progress.min.js"></script>
    <!-- Datamap -->
    <script src="./plugins/d3v3/index.js"></script>
    <script src="./plugins/topojson/topojson.min.js"></script>
    <script src="./plugins/datamaps/datamaps.world.min.js"></script>
    <!-- Morrisjs -->
    <script src="./plugins/raphael/raphael.min.js"></script>
    <script src="./plugins/morris/morris.min.js"></script>
    <!-- Pignose Calender -->
    <script src="./plugins/moment/moment.min.js"></script>
    <script src="./plugins/pg-calendar/js/pignose.calendar.min.js"></script>
    <!-- ChartistJS -->
    <script src="./plugins/chartist/js/chartist.min.js"></script>
    <script src="./plugins/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js"></script>
    <script src="./js/dashboard/dashboard-1.js"></script>
</body>


<?php 
if(isset($_POST['update']))
{
	extract($_POST);
    $query_add="update student set
    sname='".$sname."',
    semail='".$semail."',
    sclass='".$sclass."',
    sroll_no='".$sroll_no."',
    event_name='".$event_name."',
    smobile='".$smobile."'
    where sid='".$_GET['sid']."'";

    $add=mysqli_query($connect,$query_add) or die(mysqli_error($connect));

    if($add)
	{
		echo "<script>";
		echo "alert('Student Record is Updated Succesfully');";
		echo "window.location.href='view_registration.php';";
		echo "</script>";
	}
	else 
	{
		echo "<script>";
		echo "alert('Activity Not Updated');";
		echo "window.location.href='view_registration.php';";
		echo "</script>";
	}


}
?>

</html>
