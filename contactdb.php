<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $index = $_POST['index_number'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $to = "mohrecruitment2020@gmail.com";

    $body = "Name: $name\n";
    $body .= "Index Number: $index\n";
    $body .= "Phone: $phone\n\n";
    $body .= "Message:\n$message";

    mail($to, $subject, $body);

    echo "Message sent.";
}
?>