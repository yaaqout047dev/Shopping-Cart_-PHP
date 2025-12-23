<?php


function setMessages($type,$message){
  $_SESSION['message'] = [
    'type' => $type,
    'message' => $message,
  ];
}

function showMessages(){
  if(isset($_SESSION['message'])){
    $type = $_SESSION['message']['type'];
    $message = $_SESSION['message']['message'];
    
    
    echo "<div class='alert alert-$type'>$message</div>";
    unset($_SESSION['message']); 
  }
}


function sanitizeInput($input){
  return trim(htmlspecialchars(htmlentities($input)));
}


function registerUser($name, $email, $password){
  $usersJsonFile = realpath(__DIR__ . "/../data/users.json");
    $users = file_exists($usersJsonFile) ? json_decode(file_get_contents($usersJsonFile),true) : [];
    $hashedPassword = password_hash($password,PASSWORD_DEFAULT);

      $newUser = [
        "name" => $name,
        "email" => $email,
        "password" => $hashedPassword,
    ];


    $users[] = $newUser;

      file_put_contents($usersJsonFile,json_encode($users,JSON_PRETTY_PRINT));



          $_SESSION['user'] = [
        $name,
        $email,
    ];

    header("Location: ../../index.php");
    exit;
}


function loginUser($email, $password) {
    $usersJsonFile = realpath(__DIR__ . "/../data/users.json");
    if (!$usersJsonFile || !file_exists($usersJsonFile)) {
        return false;
    }

    $users = json_decode(file_get_contents($usersJsonFile), true);

    foreach ($users as $user) {
        if ($user['email'] === $email) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'name' => $user['name'],
                    'email' => $user['email']
                ];
                return true;
            }
            return false; 
        }
    }

    return false; 
}

// ================ Products . =================== 

function createProduct($name,$old_price ,$new_price, $description, $type){
    $productsJsonFile = realpath(__DIR__ . "/../data/products.json");

    $products = file_exists($productsJsonFile) ? json_decode(file_get_contents($productsJsonFile),true) : [];

    if(empty($products)){
      $newId = 1;
    }else{
      $newId = max(array_column($products, 'id')) + 1;
    }
          $newProduct = [
        "id" => $newId,
        "name" => $name,
        "old_price" => $old_price,
        "new_price" => $new_price,
        "description" => $description,
        "type" => $type,
    ];

    $products[] = $newProduct;

      file_put_contents($productsJsonFile,json_encode($products,JSON_PRETTY_PRINT));

  return true;
}


function getAllProducts(){
  $productsJsonFile = realpath(__DIR__ . "/../data/products.json");
  $products = file_exists($productsJsonFile) ? json_decode(file_get_contents($productsJsonFile),true) : [];
  return $products;
}




function updateProduct($id, $name, $old_price ,$new_price, $description, $type){
    $productsJsonFile = realpath(__DIR__ . "/../data/products.json");
  $products = file_exists($productsJsonFile) ? json_decode(file_get_contents($productsJsonFile),true) : [];

    $found = false;
  foreach($products as &$product){
    if($product['id'] == $id){
      $product['name'] = $name;
      $product['description'] = $description;
      $product['old_price'] = $old_price;
      $product['new_price'] = $new_price;
      $product['type'] = $type;

      $found = true;
      break;
    }
  }

  if($found === false){
    return false;
  }

  file_put_contents($productsJsonFile,json_encode($products,JSON_PRETTY_PRINT));
  return true;
}


function deleteProducts($id){
  $productsJsonFile = realpath(__DIR__ . "/../data/products.json");
  $products = file_exists($productsJsonFile) ? json_decode(file_get_contents($productsJsonFile),true) : [];

  $found = false;
  foreach($products as $index => $product){
    if($product['id'] == $id){
      unset($products[$index]);
      $found = true;
      break;
    }
  }

  if($found === false){
    return false;
  }
  $products = array_values($products);
  file_put_contents($productsJsonFile,json_encode($products,JSON_PRETTY_PRINT));
  return true;
}

// ========================  Shopping Cart . ===================== 

  function getOneProduct($id){
    $productsJsonFile = realpath(__DIR__ . "/../data/products.json");
    $products = file_exists($productsJsonFile) ? json_decode(file_get_contents($productsJsonFile),true) : [];
    foreach($products as $product){
      if($product['id'] == $id){
        return $product;
      }
    }
    return false;

  }