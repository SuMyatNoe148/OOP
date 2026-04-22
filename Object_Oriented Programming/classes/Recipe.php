<?php
// class like blueprint
class Recipe
{
    // properties / field
    private $title;
    private $ingredients = array();
    private $instructions = array();
    private $yield;
    private $tag = array();
    private $resource = 'Kate';

    private $measurement = array(
        "tsp",
        "tbsp",
        "cup",
        "oz",
        "lb",
        "fl oz",
        "pint",
        "quart",   
        "gallon",
    );
    // constructor
    public function __construct($title = null)
    {
        $this -> setTitle($title);
    }   
    //To string (Magic method)
    public function __tostring()
    {
        $output = "You are calling a ". __CLASS__." object with the title /";
        $output .= $this -> getTitle()."/".PHP_EOL;
        $output .= "It is stored in ". basename(__FILE__). "at" .__DIR__ . ".".PHP_EOL;
        $output .= "This display is from " . __LINE__ . "in method " . __METHOD__ .PHP_EOL;
        $output .= "The following method are available for object o this class : \n";
        $output .= implode("\n",get_class_methods(__CLASS__));
        return $output;
       
        
    }
    //Method
    public function addIngredients($item, $amount = null, $measure = null)
{
    if ($amount !== null && !is_int($amount) && !is_float($amount)) {
        throw new InvalidArgumentException(
            "Amount must be int or float, " . gettype($amount) . " given"
        );
    }

    if ($measure !== null) {
        $measure = strtolower($measure);

        if (!in_array($measure, $this->measurement)) {
            throw new InvalidArgumentException(
                "Please enter a valid measurement: " . implode(", ", $this->measurement)
            );
        }
    }

    $this->ingredients[] = [
        "item"    => ucwords($item),
        "amount"  => $amount,
        "measure" => $measure
    ];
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
     public function getIngredients()
    {
        return $this -> ingredients;
    }

    public function addInstructions($string)
    {
        $this ->instructions[] = $string;
    }
    public function getInstructions()
    {
        return $this ->instructions;
    }
    public function addTag($tag)
    {
        $this -> tag[] = strtolower($tag);
    }

    public function getTag()
    {
        return $this -> tag;
    }

    public function addYield($yield)
    {
        $this -> yield = $yield;
    }
    public function getYield()
    {
        return $this -> yield;
    }

    public function addResource($resource)
    {
        $this -> resource = $resource;
    }
    public function getResource()
    {
        return $this -> resource;
    }
   
}



?>