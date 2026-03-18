<?php

$uploadDir = "uploads_test/";

if(!is_dir($uploadDir)){
    mkdir($uploadDir,0777,true);
}

/* Upload */
if(isset($_FILES['file'])){

    $fileName = $_FILES['file']['name'];
    $tmpName  = $_FILES['file']['tmp_name'];

    $stored = uniqid()."_".$fileName;

    if(move_uploaded_file($tmpName,$uploadDir.$stored)){
        echo "<p style='color:green;'>File Uploaded Successfully!</p>";
    }else{
        echo "<p style='color:red;'>Upload Failed</p>";
    }
}

/* Get files */
$files = array_diff(scandir($uploadDir), array('.', '..'));

?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Test</title>
<style>

body{
font-family:Arial;
padding:40px;
background:#f4f6fb;
}

.box{
background:#fff;
padding:25px;
border-radius:10px;
width:600px;
}

.file{
display:flex;
justify-content:space-between;
padding:10px;
border-bottom:1px solid #eee;
}

.btn{
padding:6px 12px;
background:#2563eb;
color:#fff;
text-decoration:none;
border-radius:5px;
}

</style>
</head>

<body>

<div class="box">

<h2>Test Upload</h2>

<form method="post" enctype="multipart/form-data">

<input type="file" name="file"
accept=".pdf,.jpg,.jpeg,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
required>

<button type="submit">Upload</button>

</form>

<hr>

<h3>Uploaded Files</h3>

<?php foreach($files as $file): ?>

<div class="file">

<span><?php echo $file; ?></span>

<a class="btn" 
href="https://view.officeapps.live.com/op/view.aspx?src=<?php echo urlencode('https://dentaldms.srivenkateshwaraa.edu.in/'.$uploadDir.$file); ?>" 
target="_blank">View</a>

</div>

<?php endforeach; ?>

</div>

</body>
</html>