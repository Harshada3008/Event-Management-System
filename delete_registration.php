<?php 

	include "config.php";
	if (isset($_GET['sid'])) 
	{
		$delete=mysqli_query($connect,"update student set s_delete=1 where 
        sid='".$_GET['sid']."'") or die(mysqli_error($connect));

		if ($delete) 
		{
			echo "<script>";
			echo "alert('Student Record is Deleted');";
			echo "window.location.href='view_registration.php';";
			echo "</script>";
		}

		else
		{
			echo "<script>";
			echo "alert('Error in Deletion');";
			echo "window.location.href='view_registration.php';";
			echo "</script>";
		}
	}

?>
