<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


    //$filenameee =  $_FILES['file']['name'];
    // $fileName = $_FILES['file']['tmp_name']; 
    // $name = $_POST['name'];
    // $email = $_POST['email'];
    // $phone = $_POST['phone'];
    // $usermessage = $_POST['message'];
    
    // $message ="Name = ". $name . "\r\n  Email = " . $email . "\r\n Message =" . $usermessage . "\r\n phone =" . $phone; 
    
    // $subject ="Application";
    // $fromname = $name;
    // $fromemail = $email;  //if u dont have an email create one on your cpanel

    // $mailto = 'simarantembhurnikar@gmail.com';  //the email which u want to recv this email

    // $content = file_get_contents($fileName);
    // $content = chunk_split(base64_encode($content));
    // // a random hash will be necessary to send mixed content
    // $separator = md5(time());
    // // carriage return type (RFC)
    // $eol = "\r\n";
    // // main header (multipart mandatory)
    // $headers = "From: ".$fromname." <".$fromemail.">" . $eol;
    // $headers .= "MIME-Version: 1.0" . $eol;
    // $headers .= "Content-Type: multipart/mixed; boundary=\"" . $separator . "\"" . $eol;
    // $headers .= "Content-Transfer-Encoding: 7bit" . $eol;
    // $headers .= "This is a MIME encoded message." . $eol;
    // // message
    // $body = "--" . $separator . $eol;
    // $body .= "Content-Type: text/plain; charset=\"iso-8859-1\"" . $eol;
    // $body .= "Content-Transfer-Encoding: 8bit" . $eol;
    // $body .= $message . $eol;
    // // attachment
    // $body .= "--" . $separator . $eol;
    // $body .= "Content-Type: application/octet-stream; name=\"" . $filenameee . "\"" . $eol;
    // $body .= "Content-Transfer-Encoding: base64" . $eol;
    // $body .= "Content-Disposition: attachment" . $eol;
    // $body .= $content . $eol;
    // $body .= "--" . $separator . "--";
    // //SEND Mail
    // if (mail($mailto, $subject, $body, $headers)) {
    //     echo "Mail sent "; // do what you want after sending the email
        
        
    // } else {
    //     echo "mail send ... ERROR!";
    //     print_r( error_get_last() );
    // }


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all form fields and file upload are set
    // if (!isset($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['message']) || !isset($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
    //     echo "All form fields and file upload are required.";
    //     exit;
    // }

    // Collect form fields
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $usermessage = isset($_POST['message']) ? $_POST['message'] : '';

    // File upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpName = $_FILES['file']['tmp_name'];
        $fileName = $_FILES['file']['name'];
        $fileType = $_FILES['file']['type'];
        $fileContent = file_get_contents($fileTmpName);
        $encodedFile = chunk_split(base64_encode($fileContent));
    } else {
        echo "File upload failed or no file was uploaded.";
        exit;
    }

    // Email content
    $message = "Name: $name\r\nEmail: $email\r\nPhone: $phone\r\nMessage: $usermessage";
    $subject = "Application";
    $fromname = $name;
    $fromemail = $email;

    $mailto = 'hr@denasaindia.com'; // Recipient's email address

    // Boundary and line endings
    $separator = md5(time());
    $eol = "\r\n";

    // Email headers
    $headers = "From: $fromname <$fromemail>" . $eol;
    $headers .= "MIME-Version: 1.0" . $eol;
    $headers .= "Content-Type: multipart/mixed; boundary=\"$separator\"" . $eol;

    // Email body
    $body = "--$separator" . $eol;
    $body .= "Content-Type: text/plain; charset=\"iso-8859-1\"" . $eol;
    $body .= "Content-Transfer-Encoding: 7bit" . $eol;
    $body .= $message . $eol;

    // Attachment
    $body .= "--$separator" . $eol;
    $body .= "Content-Type: $fileType; name=\"$fileName\"" . $eol;
    $body .= "Content-Transfer-Encoding: base64" . $eol;
    $body .= "Content-Disposition: attachment; filename=\"$fileName\"" . $eol;
    $body .= $encodedFile . $eol;
    $body .= "--$separator--";

    // Send mail
    if (mail($mailto, $subject, $body, $headers)) {
        header("Location: https://www.denasabuildcon.com/Thank_You.html");
        echo "Mail sent successfully.";
    } else {
        echo "Failed to send mail.";
        print_r(error_get_last());
    }
}

