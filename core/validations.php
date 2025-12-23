<?php 

function inputRequired ($input,$value){
  if(empty($value)){
    return "$input is required";
  }
    return null;
}



function nameInput($name){
  if(strlen($name) < 3){
    return "Name must be at least 3 Chars";
  }
  return null;
}

function emailInput($email){
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    return "Invalid Email";
  }
  return null;
}

function emailUnique($email,$jsonFile)
{
  
    $data = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile),true) : [];

    foreach ($data as $user){
        if($email === $user['email']){
            return "ُEmail already exists";
        }
    }
    return null;
}

function passwordInput($password){
    if (strlen($password) < 6) {
        return "password must be at least 6 chars";
    }

    if (!preg_match("/[A-Z]/", $password)) {
        return "Password must contain uppercase";
    }

    if (!preg_match("/[a-z]/", $password)) {
        return "Password must contain lowercase";
    }

    if (!preg_match("/[0-9]/", $password)) {
        return "Password must contain number";
    }

    return null;
}

function confirmPassword($password, $confirm_password){
  if($password !== $confirm_password){
    return "Password doesn't match";
  }
  return null;
}

// ------------------------------
function validateRegister($name, $email, $password, $confirm_password)
{
    $fields = [
        "name" => $name, 
        "email" => $email, 
        "password" => $password,
        "confirm_password" => $confirm_password,
    ];

    foreach ($fields as $input_name => $value) {
        if ($error = inputRequired( $input_name,$value)) {
            return $error;
        }
    }

    if ($error = nameInput($name)) {
        return $error;
    }

    if ($error = emailInput($email)) {
        return $error;
    }
      $usersJsonFile = realpath(__DIR__ . "/../data/users.json");
    if ($error = emailUnique($email,$usersJsonFile)) {
        return $error;
    }

    if ($error = passwordInput($password)) {
        return $error;
    }

    if ($error = confirmPassword($password, $confirm_password)) {
        return $error;
    }
}



// ------------------------ Login 

function validateLogin($email, $password)
{
    $fields = [
        "email" => $email, 
        "password" => $password,
    ];

    foreach ($fields as $input_name => $value) {
        if ($error = inputRequired( $input_name,$value)) {
            return $error;
        }
    }


    if ($error = emailInput($email)) {
        return $error;
    }

}

// ================== Products . ==================== 


function validateProduct($name, $old_price ,$new_price, $description, $type)
{
    $fields = [
        "name" => $name, 
        "old_price" => $old_price,
        "new_price" => $new_price,
        "description" => $description,
        "type" => $type,
    ];

    foreach ($fields as $input_name => $value) {
        if ($error = inputRequired( $input_name,$value)) {
            return $error;
        }
    }


}