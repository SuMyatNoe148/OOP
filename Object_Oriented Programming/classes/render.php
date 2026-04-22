<?php

class Render
{
     public function __tostring()
    {
    
        $output = "The following method are available for ". __CLASS__." object : \n";
        $output .= implode("\n",get_class_methods(__CLASS__));
        return $output;
       
        
    }

    public static function listShopping($ingredient_list)
    {
        ksort($ingredient_list);
        return implode("<br>\n",array_keys($ingredient_list));
    }

    public static function listRecipe($title)
    {
        asort($title);
        $output = "";
        foreach ($title as $key => $value)
        {
            if($output !="")
            {
                $output .= "\n";
            }
            $output .= "[$key] $value";
        }
        return $output;
    }
    
    public static function listIngredients($ingredients)
{
    $output = "";   // ✅ MUST initialize

    foreach ($ingredients as $ing) {
        $output .= " ".$ing["item"]." ".$ing["amount"]." ".$ing["measure"].PHP_EOL;
    }
    return $output;
}


    public static function displayRecipe($recipe)
    {
        $output = "";
        $output .=  $recipe -> getTitle() ." By ". $recipe -> getResource().PHP_EOL ;
        $output .= implode(", ", $recipe->getTag()) . PHP_EOL;

        $output .= self :: listIngredients($recipe -> getIngredients());

        $output .= PHP_EOL;
        $output .= implode(PHP_EOL,$recipe->getInstructions());
        $output .= $recipe ->getYield(). PHP_EOL;

        return $output;
    }


} 


?>