<?php
require_once __DIR__ . "/Recipe.php";
class Recipecollection
{
    private $title;
    private $recipes = array();

    public function __construct($title = null)
    {
        $this -> setTitle($title);
    }   

    public function setTitle($title)
    {
        if(empty($title))
            {
                $this -> title = null;
            }
            else
                {
                    $this -> title = ucwords($title);
                }
    }

    public function getTitle()
    {
        return $this->title;
    }  

    public function addRecipe($recipes)
    {
        $this -> recipes[] = $recipes;
    }
    public function getRecipe ()
    {
        return $this -> recipes;
    }

   public function getRecipeTitle(): array
{
    $titles = [];

    foreach ($this->recipes as $recipe) {
       $titles[] = $recipe->getTitle(); // ✅ now safe
    }

    return $titles;
}

public function filterByTag($tag)
{
    $taggedRecipe = [];
    foreach ($this -> recipes as $recipe)
    {
        if(in_array(strtolower($tag), $recipe -> getTag()))
        {
            $taggedRecipe [] = $recipe;
        }
    }
    return $taggedRecipe;
}
public function getCombinedIngredients()
{
    $ingredients = [];
    foreach ($this -> recipes as $recipe)
    {
        foreach ($recipe -> getIngredients() as $ing)
        {
            $item = $ing["item"];
            if(strpos($item,","))
            {
                $item = strstr("$item",",",true);
            }
            if(in_array($item."s",$ingredients))
            {
                $item .="s";
            }
            else if(in_array(substr($item,0,-1),$ingredients))
            {
                $item = substr($item,0,-1);
            }

            $ingredients [$item] = array (
                $ing["amount"],
                $ing["measure"]
            );
        }
    }
    return $ingredients;

}

public function filterById($id)
{
    return $this -> recipes[$id];
}
}




?>