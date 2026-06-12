<?php
include 'config.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

// Extract login logic here since it was missing in actions.php originally
if(isset($_POST['login'])){
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM `user` WHERE email = ? AND password = ?");
   $select_user->execute([$email, $pass]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if($select_user->rowCount() > 0){
      $_SESSION['user_id'] = $row['id'];
      header('location:index.php');
      exit;
   }else{
      $message[] = 'incorrect email or password!';
   }
}

// Include the rest of the actions
include 'includes/actions.php';
?>

<?php include 'includes/head.php'; ?>
<body>

<?php
   if(isset($message) && !empty($message)){
      echo '<script>window.backendMessages = ' . json_encode($message) . ';</script>';
   }
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/modals.php'; ?>

<?php include 'sections/home.php'; ?>
<?php include 'sections/menu.php'; ?>
<?php include 'sections/order.php'; ?>
<?php include 'sections/about.php'; ?>
<?php include 'sections/faq.php'; ?>
<?php include 'sections/reviews.php'; ?>

<?php include 'includes/footer.php'; ?>