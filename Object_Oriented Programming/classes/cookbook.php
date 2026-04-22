<?php
include("Recipe.php");
include("render.php");
include("recipes.php");
include("recipecollection.php");

$cookbook = new Recipecollection("IT VisionHub");
$cookbook -> addRecipe($lemon_chicken);
$cookbook -> addRecipe($scones); 
$cookbook -> addRecipe($granola_muffins);
$cookbook -> addRecipe($belgian_waffles);
$cookbook -> addRecipe($spicy_omelette);

//echo Render::listTitle($cookbook ->getRecipeTitle());

$breakfast = new Recipecollection("Favourite Breakfast");
foreach($cookbook ->filterByTag("breakfast") as $recipe)
{
    $breakfast -> addRecipe($recipe);
}
$week1 = new Recipecollection("Meal Plan: Week 1");
$week1 -> addRecipe($cookbook ->filterById(2));
// $week1 -> addRecipe($cookbook ->filterById(3));
// $week1 -> addRecipe($cookbook ->filterById(0));


echo Render::listRecipe($week1 -> getRecipeTitle());
echo "\n\nShopping List\n\n"."<br>";
echo Render::listShopping($week1 ->getCombinedIngredients());




//echo Render::displayRecipe($cookbook -> filterById(2));

?>




