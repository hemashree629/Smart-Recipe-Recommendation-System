<?php
header("Content-Type: application/json");
include "db.php";
// GET DATA
$name = $_POST['name'] ?? "";
$email = $_POST['email'] ?? "";
$food = $_POST['food'] ?? "";
$ingredients = $_POST['ingredients'] ?? "";

$sql = "INSERT INTO users (name, email, food_type, ingredients)
        VALUES ('$name', '$email', '$food', '$ingredients')";
$conn->query($sql);
// Recipes (your same code ✅)
$recipes = [

  [
    "name"=>"Veg Biryani",
    "type"=>"Veg",
    "ingredients"=>["Rice","Onion","Tomato","Carrot","Beans"],
    "image"=>"https://img.magnific.com/free-psd/aromatic-vegetable-biryani-white-bowl_84443-64966.jpg?semt=ais_hybrid&w=740&q=80"
  ],

  [
    "name"=>"Paneer Butter Masala",
    "type"=>"Veg",
    "ingredients"=>["Paneer","Butter","Tomato","Onion"],
    "image"=>"https://vegecravings.com/wp-content/uploads/2017/04/paneer-butter-masala-recipe-step-by-step-instructions.jpg"
  ],

  [
    "name"=>"Palak Paneer",
    "type"=>"Veg",
    "ingredients"=>["Spinach","Paneer","Garlic"],
    "image"=>"https://thumbs.dreamstime.com/b/palak-paneer-popular-indian-dish-spinach-cheese-cubes-creamy-sauce-served-black-bowl-355174314.jpg"
  ],

  [
    "name"=>"Tomato Soup",
    "type"=>"Veg",
    "ingredients"=>["Tomato","Garlic"],
    "image"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTmhOwfFxKfBZzMnNfcX7AL-KnbFHGR-56dZw&s"
  ],

  [
    "name"=>"Grilled Cheese Sandwich",
    "type"=>"Veg",
    "ingredients"=>["Bread","Cheese","Butter"],
    "image"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSY1XzUfHc-FFfz_OTpuYEVbKGeDGCrRwCfeQ&s"
  ],

  [
    "name"=>"Chicken Biryani",
    "type"=>"Non-Veg",
    "ingredients"=>["Chicken","Rice","Onion"],
    "image"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUkFl4-e90gihmLEM7TZZ-LTbwkWQ47VaLMQ&s"
  ],

  [
    "name"=>"Egg Fried Rice",
    "type"=>"Non-Veg",
    "ingredients"=>["Egg","Rice","Garlic"],
    "image"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS6JI7E4rwNQEwgPJnuJxDL0etbZ05WuMBlzw&s"
  ],

  [
    "name"=>"Fish Curry",
    "type"=>"Non-Veg",
    "ingredients"=>["Fish","Tomato","Garlic"],
    "image"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSvTIQLZGfyrJJSCQBcTvFX4K_A3tTw2DrSMw&s"
  ],

  [
    "name"=>"Omelette",
    "type"=>"Non-Veg",
    "ingredients"=>["Egg","Onion","Capsicum"],
    "image"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSrTrj2Y6cD30OXRJgSF_wqcz6sp_Ufpmhb6g&s"
  ]

];

// Filter logic
$selected = explode(",", $ingredients);

// your $recipes array here

$result = [];
foreach ($recipes as $r) {
    if ($r['type'] == $food) {
        if (count(array_intersect($selected, $r['ingredients'])) > 0) {
            $result[] = $r;
        }
    }
}

echo json_encode($result);
?>