<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    
    <!-- theme meta -->
    <meta name="theme-name" content="quixlab" />
  
    <title>View Event</title>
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
        <?php include "header.php";
            include "config.php" ?>

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">

        <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">View Events</h4>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered zero-configuration">
                                        <thead>
                                            <tr>
                                                <th>Sr. No. </th>
                                                <th>Event Name</th>
                                                <th>Event Start Date</th>
                                                <th>Event End Date</th>
                                                <th>Event Description</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php 

                                            $count=1; 
                                            $query="select * from  events  where event_delete= 0  order by event_id desc ";
                                            $row=mysqli_query($connect,$query) or die(mysqli_error($connect));

                                            while($fetch=mysqli_fetch_array($row)) {

                                                extract($fetch);

                                                ?>

                                            <tr>
                                                <td><?php echo $count++; ?></td>
                                                <td><?php echo $fetch['event_name'];?></td>
                                                <td><?php echo $fetch['event_start_date'];?></td>
                                                <td><?php echo $fetch['event_end_date'];?></td>
                                                <td><?php echo $fetch['event_description'];?></td>
                                                <td>
                                                <div class="actions">
                                                    <a href="update_event.php?event_id=<?php echo $fetch['event_id']; ?>" class="btn btn-sm bg-success-light me-2" >
                                                    <i class="fa fa-edit"></i>
                                                    <a href="delete_event.php?event_id=<?php echo $fetch['event_id']; ?>" onclick="return confirm('You are sure you want to Delete')" title="Delete"  class="btn btn-sm bg-danger-light">
                                                    <i class="fa fa-trash"></i></a>
                                                   
                                                </div>
                                                </td>
                                            </tr>                            
                                        </tbody>  
                                        <?php } ?>                                     
                                    </table>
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

</html>
