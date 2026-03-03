<?php
   //variable settings
       $name=$_REQUEST["name"];
       $email=$_REQUEST["email"];
       $subject=$_REQUEST["subject"];
       $message=$_REQUEST["message"];	

       // check input fields
       if(empty($name) || empty($email) || empty($subject) || empty($message)){
           echo "Please fill the all fields";
       }
       else{
           mail("dnsfashioncornerkandy@gmail.com", $subject , $message, "From: $name <$email>");
           echo "<script type= 'text/javascript'> alert('your message sent succesfully !');
           window.history.log(-1);
           </script>";
       }
       		
                   
?>