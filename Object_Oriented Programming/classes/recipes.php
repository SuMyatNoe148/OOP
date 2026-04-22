<?php
require_once __DIR__ . "/Recipe.php";



$lemon_chicken = new Recipe("Italian Lemon Chicken");

$lemon_chicken->addIngredients("Pasta",1, "lb");
$lemon_chicken->addIngredients("Chicken Breast", 2, "lb");
$lemon_chicken->addIngredients("olive oil", .5, "Cup");
$lemon_chicken->addIngredients("garlic, chopped", 2, "tbsp");
$lemon_chicken->addIngredients("lemon juice",25, "Cup");
$lemon_chicken->addIngredients("sugar", 5, "tsp");
$lemon_chicken->addIngredients ("parsley", 2, "tsp");
$lemon_chicken->addIngredients("oregano", 2, "tsp");
$lemon_chicken->addIngredients ("basil", 1, "tbsp");
$lemon_chicken->addIngredients("parmesian cheese to taste");


$lemon_chicken->addInstructions("Cook pasta according to package directions");
$lemon_chicken->addInstructions("In a large skillet on medium high heat, saute garlic in olive oil for 3 minutes. Cut chicken into bite sized pieces.");
$lemon_chicken->addInstructions("Add additional items to sauce pan and cover for 5 minutes or untill chicken is almost completely white.");
$lemon_chicken->addInstructions("Remove lid and cook until reduced to a thick sauce.");
$lemon_chicken->addInstructions("Serve over pasta with parmesian cheese to taste");

$lemon_chicken->addYield("6 Servings");
$lemon_chicken->addTag("Breakfast");


$granola_muffins  = new Recipe("Granola Muffins");

$granola_muffins->addIngredients("egg", 2);
$granola_muffins->addIngredients("sugar", .25, "Cup");
$granola_muffins->addIngredients("oil", .5, "Cup");
$granola_muffins->addIngredients("milk", 1, "Cup");
$granola_muffins->addIngredients("vanilla", 1, "tsp");
$granola_muffins->addIngredients("whole wheat flour", 2, "Cup");
$granola_muffins->addIngredients("granola", 1, "Cup");
$granola_muffins->addIngredients("baking powder", 2, "tsp");
$granola_muffins->addIngredients("salt", .5, "tsp");

$granola_muffins->addInstructions("Preheat oven to 375 degrees F.");
$granola_muffins->addInstructions("Mix eggs, sugar, oil, milk, and vanilla.");
$granola_muffins->addInstructions("Add dry ingredients and stir until combined.");
$granola_muffins->addInstructions("Fold in granola.");
$granola_muffins->addInstructions("Pour into muffin pan and bake for 20 minutes.");

$granola_muffins->addYield("12 Muffins");
$granola_muffins->addTag("Breakfast");


$belgian_waffles = new Recipe("Belgian Waffles");

$belgian_waffles->addIngredients("flour", 2, "Cup");
$belgian_waffles->addIngredients("sugar", 2, "tbsp");
$belgian_waffles->addIngredients("baking powder", 2, "tsp");
$belgian_waffles->addIngredients("salt", .5, "tsp");
$belgian_waffles->addIngredients("milk", 1.5, "Cup");
$belgian_waffles->addIngredients("egg", 2);
$belgian_waffles->addIngredients("butter", .5, "Cup");

$belgian_waffles->addInstructions("Preheat waffle iron.");
$belgian_waffles->addInstructions("Mix dry ingredients.");
$belgian_waffles->addInstructions("Add wet ingredients and stir.");
$belgian_waffles->addInstructions("Cook in waffle iron until golden.");

$belgian_waffles->addYield("4 Servings");
$belgian_waffles->addTag("Breakfast");


$spicy_omelette = new Recipe("Spicy Omelette");

$spicy_omelette->addIngredients("egg", 3);
$spicy_omelette->addIngredients("onion", .25, "Cup");
$spicy_omelette->addIngredients("chili", 1, "tsp");
$spicy_omelette->addIngredients("salt", .5, "tsp");
$spicy_omelette->addIngredients("oil", 1, "tbsp");
$spicy_omelette->addIngredients("salt");

$spicy_omelette->addInstructions("Beat eggs with salt and chili.");
$spicy_omelette->addInstructions("Heat oil and cook onions.");
$spicy_omelette->addInstructions("Add eggs and cook until set.");

$spicy_omelette->addYield("1 Serving");
$spicy_omelette->addTag("Breakfast");



$scones = new Recipe("Scones");

$scones->addIngredients("flour", 2, "Cup");
$scones->addIngredients("sugar", .25, "Cup");
$scones->addIngredients("butter", .5, "Cup");
$scones->addIngredients("milk", .75, "Cup");
$scones->addIngredients("baking powder", 2, "tsp");
$scones->addIngredients("salt", .5, "tsp");

$scones->addInstructions("Preheat oven to 400 degrees F.");
$scones->addInstructions("Mix dry ingredients.");
$scones->addInstructions("Cut in butter.");
$scones->addInstructions("Add milk and mix.");
$scones->addInstructions("Bake for 15 minutes.");

$scones->addYield("8 Scones");
$scones->addTag("lunch");





?>