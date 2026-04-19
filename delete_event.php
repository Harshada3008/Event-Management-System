<?php 

	include "config.php";
	if (isset($_GET['event_id'])) 
	{
		$delete=mysqli_query($connect,"update events set event_delete=1 where 
        event_id='".$_GET['event_id']."'") or die(mysqli_error($connect));

		if ($delete) 
		{
			echo "<script>";
			echo "alert('Event is Deleted');";
			echo "window.location.href='view_event.php';";
			echo "</script>";
		}

		else
		{
			echo "<script>";
			echo "alert('Error in Deletion');";
			echo "window.location.href='view_event.php';";
			echo "</script>";
		}
	}

?>
