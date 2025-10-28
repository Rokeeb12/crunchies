<?php
include "connect_to_mysqli.php";
	        if (isset( $_POST['file1'])){
		$file1Name = basename($_FILES["file1"]["name"]);
		 $code = $_POST['code'];
            }
	  
	 $sql = "SELECT * from kod where code= '".$code."'" ;
		  $sql2 = mysqli_query($con,$sql);
	  
		       while ($row = mysqli_fetch_array($sql2))
		          {
			         $d_pass = $row['code'];
                     $image = $row['filename'];
                             $cats = $row['category'];
			         if($code != $d_pass)
			            {  
        				   echo '<script>alert("item not found."); window.location.href = "menu.php";</script>';
							
		            	}
						
		        	if($d_pass!="")
					 
					 
					
            			{
			                $insert = mysqli_query($con,"UPDATE kod SET  filename = '$file1Name', where code='$code'") or die ('Could not connect: ' .mysqli_error($con)); 


                           
                            echo '<script>alert("image edited successfully."); window.location.href = "menu.php";</script>';
                          
	
                     	  }

                         
                            
							
		          }
		  
		
			 
		   
	  
	  
	  ?>