<?php
//get data from form  
$name = $_POST['name'];
$email= $_POST['email'];
$phone = $_POST['phone'];
$message= $_POST['message'];
$to = "simaran.t@cybaemtech.com";
$subject = $_POST['subject'];
$txt ="Name = ". $name . "\r\n  Email = " . $email . "\r\n Message =" . $message . "\r\n  Phone =". $phone ;
$headers = "From: info@denasaindia.com";
if($email!=NULL){
    mail($to,$subject,$txt,$headers);
}
//redirect

header("Location: https://www.denasabuildcon.com/Thank_You.html");
//echo "Message Sent Successfully";

?>