<?php 

// include('dbcon.php');
// session_start();

 
//  if(isset($_POST['data_contact'])){

//  	$added_on=date('Y-m-d');

//   $query="INSERT INTO `contact_us`(`first_name`, `last_name`, `email`, `subject`, `message`,`created_at`) VALUES ('$_POST[first_name]','$_POST[last_name]','$_POST[email]','$_POST[subject]','$_POST[message]','$added_on')";

//   $iquery=mysqli_query($conn,$query);

//   if($iquery){
  
//    $_SESSION['mesge'] = "Message Sent!";

//      echo"
//          <script>
//             window.location.href='contact';
//           </script>

//          ";

//   }else{

//      echo"
//          <script>
//             window.location.href='404';
//           </script>

//          ";


//  }

// }




// if(isset($_POST['service_data'])){

//  	$added_on=date('Y-m-d');

//   $iquery="INSERT INTO `our_services`(`service`,`name`, `email`, `phone`, `comment`,`created_at`) VALUES ('$_POST[service]','$_POST[name]','$_POST[email]','$_POST[phone]','$_POST[comment]','$added_on')";

//   $i_query=mysqli_query($conn,$iquery);

//   if($i_query){
  
//    $_SESSION['mesg'] = "Message Sent!";

//     header('Location: ' . $_SERVER['HTTP_REFERER']);

//   }else{

//      echo"
//          <script>
//             window.location.href='404';
//           </script>

//          ";


//  }

// }



?>