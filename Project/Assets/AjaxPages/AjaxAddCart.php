<?php
include("../Connection/Connection.php");
session_start();
$selqry="select * from tbl_orderhead where user_id='".$_SESSION["uid"]."' and orderhead_status='0'";

$result=$Con->query($selqry);
if($result->num_rows>0)
{
	
	if($row=$result->fetch_assoc())
	{
		$bid = $row["orderhead_id"];
		
		
		
		$selqry="select * from tbl_orderdetails where orderhead_id='".$bid."' and food_id='".$_GET["pid"]."'";
		//echo $selqry;
		$result=$Con->query($selqry);
		if($result->num_rows>0)
		{
			 echo "Already Added to orderdetails";
			
		}
		else
		{
		
		 $insQry1="insert into tbl_orderdetails(food_id,orderhead_id)values('".$_GET["pid"]."','".$bid."')";
         if($Con->query($insQry1))
          { 
             echo "Added to orderdetails";
                        }
                        else
                        {
	                       echo"Failed";
                        }
		}
		
	}
	
}
else
{
	

$insQry=" insert into tbl_orderhead(user_id,orderhead_date)values('".$_SESSION["uid"]."',curdate())";
			if($Con->query($insQry))
			{
				$selqry1="select MAX(orderhead_id) as id from tbl_orderhead";
                $result=$Con->query($selqry1);
				if($row=$result->fetch_assoc())
				{
					$bid=$row["id"];
					
					
					$selqry="select * from tbl_orderdetails where orderhead_id='".$bid."'and food_id='".$_GET["pid"]."'";
		$result=$Con->query($selqry);
		if($result->num_rows>0)
		{
			 echo "Already Added to orderdetails";
			
		}
		else
		{
					
					
	                   $insQry1="insert into tbl_orderdetails(food_id,orderhead_id)values('".$_GET["pid"]."','".$bid."')";
                        if($Con->query($insQry1))
                        { 
                          echo "Added to orderdetails";
                        }
                        else
                        {
	                       echo"Failed";
                        }
					  
		}

                }
			}
}
?>