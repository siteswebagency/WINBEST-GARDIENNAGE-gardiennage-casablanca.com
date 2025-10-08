
<?php
	$nomPrenom = $_POST['nomPrenom'];
	$ville = $_POST['ville'];
	$tel = $_POST['tel'];
	$email = $_POST['email'];
	$typeDeLocal = $_POST['typeDeLocal'];
    $message = $_POST['message'];
    
    if($typeDeLocal=='particulier'){
		$sujet = $_POST['pr'];
	}
	else {
		$sujet = $_POST['pf'];

	}

    $autre='';
	if($sujet=='10' || $sujet=='5'){
		$sujet='autre sujet';
		$autre=$_POST['atr'];

	}

	// Database connection
	$conn = new mysqli('localhost','root','1234','nettoyagecasabla_hvnet_nettoyage');
	if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} 
	
	else 
	{
		
		$stmt = $conn->prepare("insert into devis(nomPrenom, ville, tel, email, typeDeLocal,sujet,message,autre) values (?,?,?, ?, ?,?,?,?)");
		$stmt->bind_param("ssisssss", $nomPrenom, $ville, $tel, $email, $typeDeLocal,$sujet,$message,$autre);
		$execval = $stmt->execute();
		//echo $execval;
		
	   
		$stmt->close();
		$conn->close();
	}

	
?>