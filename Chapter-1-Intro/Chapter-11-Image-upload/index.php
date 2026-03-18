<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload Form</title>
    <script>
        function FormValidat()
        {
            var img_ctrl = document.getElementById('selectfile').value;
            if(img_ctrl==""){
            alert("Please Select A File For Upload First!!!");
            return false;
        }
    }
    </script>
</head>
<body>  
    
    <?php
       if(isset($_GET['error_file_exists'])){
        echo "<span style='color:red;font-weight:bold'>File Already Exists!</span>";
       }

        if(isset($_GET['success_uploaded'])){
        echo "<span style='color:green;font-weight:bold'>File Uploaded Successfully!</span>";
       }

        if(isset($_GET['missing_file'])){
        echo "<span style='color:red;font-weight:bold'>Please Select File!</span>";
       }

       if(isset($_GET['invalid_format'])){
        echo "<span style='color:red;font-weight:bold'>Please Select Valid File!</span>";
       }

       if(isset($_GET['file_size_exceeded'])){
        echo "<span style='color:red;font-weight:bold'>Please Upload File With Valid Size!</span>";
       }
?>
    <form action="1-process-fileupload.php" method="POST" enctype="multipart/form-data">
        
        <h2>Upload File</h2>
        <label for="selectfile">File name :</label>
        <input type="file" name="myfile" id="selectfile"/>
        <input type="submit" name="submit" value="upload" onclick="return FormValidat()"/>
        <p><b>Note : </b> Only .jpg, .jpeg, .png, .gif type  files with maximum 5 MB size can be uploaded</p>

</form>
</body>
</html>