<?php
// include 'database.php'; 
require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');

session_start();

// Registration validation
if(isset($_POST['reg_btn'])){

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $password = $_POST['password'];

    if(username_exists($name) || email_exists($email)){
        $_SESSION['reg_error'] = "User already exists!";
        header('location: register.php');
        exit;
    }

    $userdata = array(
        'user_login' => $name,
        'user_email' => $email,
        'user_pass'  => $password,
        'role'       => 'subscriber' 
    );

    $user_id = wp_insert_user($userdata);

    if(is_wp_error($user_id)){
        $_SESSION['reg_error'] = $user_id->get_error_message();
    } else {
        $_SESSION['reg_success'] = "Your registration is successful!";
    }

    header('location: wp-login.php');
    exit;
}

// Login validayion
if(isset($_POST['log_btn'])){

    $creds = array(
        'user_login'    => sanitize_text_field($_POST['log_email']),
        'user_password' => $_POST['log_password'],
        'remember'      => true
    );

    $user = wp_signon($creds, false);

    if(is_wp_error($user)){
        $_SESSION['login_unsuccess'] = $user->get_error_message();
        header('location: login.php');
        exit;
    } else {
        wp_redirect(home_url('/wp-admin/'));
        exit;
    }
}
?>
