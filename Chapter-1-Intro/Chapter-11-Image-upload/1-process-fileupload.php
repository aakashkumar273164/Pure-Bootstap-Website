 <?php
  
  // Check if the form was submitted.
 
  
  if($_SERVER["REQUEST_METHOD"] == "POST")
  {
    // Check if there is any upload error

    if(isset($_FILES["myfile"]) && $_FILES["myfile"]["error"]==0)
    {

       $allowedfiletypes = array("jpg"=>"image/jpg","jpeg"=>"image/jpeg","gif"=>"image/gif","png"=>"image/png");

        $filename = $_FILES["myfile"]["name"];

       $filetype = $_FILES["myfile"]["type"];

        $filesize = $_FILES["myfile"]["size"];

       $maxsize = 5000000;

       $ext = pathinfo($filename,PATHINFO_EXTENSION);

       if(!array_key_exists($ext,$allowedfiletypes))
       {
        header('Location:index.php?invalid_format');
        exit;
       }

       if($filesize > $maxsize)
       {
        header('Location:index.php?file_size_exceeded');
        exit;
        // die("Error: File size exceeds maximum size limit (5MB)");
       }

       if(file_exists("upload/".$filename))
       {
        header('Location:index.php?error_file_exists');
      //  echo "File Already exists!";
       }
       else
       {
        if(move_uploaded_file($_FILES["myfile"]["tmp_name"], "upload/".$filename))
        {
          header('Location:index.php?success_uploaded'); 
          //  echo "File Uploaded Successfully!";
        }
        else
        {
         echo "There was an error uploading the file!";
        }
        
      }
    }
    else
    {
      echo "<script>window.location='index.php?missing_file'</script>";
      // header('Location:index.php?missing_file');

    }
      
        
 }
   
?>