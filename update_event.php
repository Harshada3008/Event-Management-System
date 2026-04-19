<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Event Update</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <!-- Custom Stylesheet -->
    <link href="./plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
    <!-- Page plugins css -->
    <link href="./plugins/clockpicker/dist/jquery-clockpicker.min.css" rel="stylesheet">
    <!-- Color picker plugins css -->
    <link href="./plugins/jquery-asColorPicker-master/css/asColorPicker.css" rel="stylesheet">
    <!-- Date picker plugins css -->
    <link href="./plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet">
    <!-- Daterange picker plugins css -->
    <link href="./plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
    <link href="./plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <link href="./plugins/summernote/dist/summernote.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="ckeditor/ckeditor.js"></script>
    <script type="text/javascript" src="js/tableexport/tableExport.js"></script>
</head>

<body>
 
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">
        <?php include "header.php"; 
                include "config.php"; ?>
        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">

            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Event</a></li>
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Update Event</a></li>
                    </ol>
                </div>
            </div>
            <!-- row -->

            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-validation">

                                <?php
                                    if (isset($_GET['event_id'])) {
                                    $b=mysqli_query($connect,"select * from  events where event_id='".$_GET['event_id']."'") or die(mysqli_error($connect));
                                    $fetch=mysqli_fetch_array($b);
                                    extract($fetch);
                                ?>
                                    <form id="customers2" class="form-valide" action="#" method="post">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="val-username">
                                                Event Name <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" id="event_name" name="event_name" 
                                                value="<?php echo $fetch['event_name']; ?>"  placeholder="Enter a Event Name.">
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="val-username">
                                                Event Start Date <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="date" value="<?php echo $fetch['event_start_date']; ?>" placeholder="Event Start Date" class="form-control" name="event_start_date" id="event_start_date"> 
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="val-username">
                                                Event End Date <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                                <input value="<?php echo $fetch['event_end_date']; ?>" type="date" placeholder="Event End Date" class="form-control" name="event_end_date" id="event_end_date"> 
                                            </div>
                                            </div>
                                        </div>


                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label" for="val-username">
                                                Event Description <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-8">
                                            <textarea class="form-control" name="event_description" placeholder="Enter Event Description " 
                                            required="" id="event_description"><?php echo $fetch['event_description'];?></textarea>
                                            <p class="help-block" style="color: red">Please use &amp;#39; for apostrophe (') or single quote (' ') or &amp;#34; for  double quote (" ").</p>
                                            <script>
                                                CKEDITOR.replace('event_description');
                                            </script>
                                            </div>
                                        </div>

                                        <!-- <div class="form-group row">
                                            <div class="col-lg-6 ml-auto">
                                                <a href="#" onClick ="$('#customers2').tableExport({type:'pdf',escape:'false'});">
                                                    <button type="submit" name="update" class="btn btn-primary">Export Data</button>
                                                </a>                          
                                            </div>
                                        </div> -->

                                        <div class="form-group row">
                                            <div class="col-lg-6 ml-auto">
                                                <button type="submit" name="update" class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                    <?php } ?>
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
        
       <?php include "footer.php"; ?>
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <script src="plugins/common/common.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/gleek.js"></script>
    <script src="js/styleSwitcher.js"></script>

    <script src="./plugins/moment/moment.js"></script>
    <script src="./plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="./plugins/clockpicker/dist/jquery-clockpicker.min.js"></script>
    <!-- Color Picker Plugin JavaScript -->
    <script src="./plugins/jquery-asColorPicker-master/libs/jquery-asColor.js"></script>
    <script src="./plugins/jquery-asColorPicker-master/libs/jquery-asGradient.js"></script>
    <script src="./plugins/jquery-asColorPicker-master/dist/jquery-asColorPicker.min.js"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="./plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="./plugins/timepicker/bootstrap-timepicker.min.js"></script>
    <script src="./plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="./js/plugins-init/form-pickers-init.js"></script>
    <script src="./plugins/summernote/dist/summernote.min.js"></script>
    <script src="./plugins/summernote/dist/summernote-init.js"></script>
    
</body>
</html>

<?php 

if(isset($_POST['update']))
{
	extract($_POST);
    $query_add="update events set
    event_name='".$event_name."',
    event_start_date='".$event_start_date."',
    event_end_date='".$event_end_date."',
    event_description='".$event_description."'
    where event_id='".$_GET['event_id']."'";

    $add=mysqli_query($connect,$query_add) or die(mysqli_error($connect));

    if($add)
	{
		echo "<script>";
		echo "alert('Event is Updated Succesfully');";
		echo "window.location.href='view_event.php';";
		echo "</script>";
	}
	else 
	{
		echo "<script>";
		echo "alert('Event Not Updated');";
		echo "window.location.href='view_event.php';";
		echo "</script>";
	}


}

?>
