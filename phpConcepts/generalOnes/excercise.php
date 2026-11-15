<?php 
//add() function with two parameter  
function add($x,$y)    
{  
$sum=$x+$y;  
echo "Sum = $sum <br><br>";  
}  
//sub() function with two parameter  
function sub($x,$y)    
{  
$sub=$x-$y;  
echo "Diff = $sub <br><br>";  
}

    function mul($x,$y ){
        $mul=$x*$y;
        echo "Multiplication = $mul <br><br>";
    }




//call function, get  two argument through input box and click on add or sub button  
if(isset($_POST['add']))  
{  
//call add() function  
 add($_POST['first'],$_POST['second']);  
}     
if(isset($_POST['sub']))  
{  
//call add() function  
sub($_POST['first'],$_POST['second']);  
}  

//callthe mul() function when the multiplication button is clicked
 if(isset($_POST['mul'])){
    
    mul($_POST['first'],$_POST['second']);
 }



function displayInfo(...$info){
    $sum = 0;
    foreach($info as $key=>$value){
        echo "The value of $key is: $value <br>";
        $sum  += $value; 
    }
    echo "The sum of the nummbers is: $sum";
}

$fruits = [1,2,3,4,5,6,7];
displayInfo(...array_values($fruits));






//processing mixed adata
function processData(...$data){
    $sum = 0;
    $concatenatedString = " ";
    foreach($data as $key => $value){
        if(is_numeric($value)){
         
            $sum  += $value; 
        }elseif(is_string($value)){
            $arr = [];
            array_push($arr,$value);
                   $concatenatedString = join(" ",$arr); 
                   
                   }
    } 
     return[
        
        "sum"=>$sum,
        "concatenatedString"=>trim($concatenatedString),
     ];
}


$result = processData(1,2,3,4,5,"Wooorld","Hello");
echo "The sum of the numbers is: ".$result['sum']."<br>";
echo "The concatenated string is: ".$result['concatenatedString']."<br>";

echo "<br><br>";
 
//$data as $key => $value =means that we are iterating over the $data array, and for each element in the array, we are assigning the key to the variable $key and the value to the variable $value. 
//This allows us to access both the key and value of each element in the array during the iteration.
 


$data = array("jane"=>"15", "john"=>"20", "doe"=>"25", "smith"=>"30");
$sum = 0;
foreach($data as $key => $value){
    echo "The value of $key is: $value <br>";
     $sum+=$value;
     }
     echo $sum;
     echo "The sum of the age is: ".array_sum($data)."<br>";

echo "\n<br>";
//2d array
$table = [

    ["*"],
    ["*","*"],
    ["*","*","*"],
    ["*","*","*","*"],
    ["*","*","*","*","*"],
    ["*","*","*","*","*","*"],
    ["*","*","*","*","*","*"]
    
    ];
    echo "\n<br>";
 foreach($table as $row){
   foreach($row as $value){
   // $formattedValue = sprint; //means that the value will be formatted to occupy a width of 5 characters, and if the value has fewer than 5 characters, it will be padded with spaces on the left.
    echo $value;
   }

   echo "\n<br>";
   }
   echo "\n<br>";
$arr = array(
    array(1, 2, 3),
    array(4, 5, 6),
    array(7, 8, 9)
);
//recurive function to print a 2d array
function showArray($arr){

foreach($arr as $key => $value){
    if(is_array($value)){
        showArray($value);
}else{
    echo "The value of ". $key." is: ".$value." <br>";
}
}
echo "\n<br>";
}
showArray($arr);

//array_reduce syntax and example
// 
$Profile = array(   
    " f-name " => " ABC ",   
    " l-name " => " DEF ",  
    array(   
        " email " => " abc@def.com ",   
        " mobile " => " abcdefghij ",  
        array(" address " =>" klmnopqrst ",  
              " city " => " OAB ",  
              " pincode " => " 110090 ",  
              )  
    )   
);
$json = json_encode($Profile);
echo $json;

echo "<br/>";
$m=25;
var_dump($m);

echo "<br/>";
class Car {
    function Car(){
        $this->model = "BMW";
    }
}
//create an object
$car1 = new Car();
echo $car1->Car();


?>
<form method="post">  
Enter first number: <input type="number" name="first"/><br><br>  
Enter second number: <input type="number" name="second"/><br><br>  
<input type="submit" name="add" value="ADDITION"/>  
<input type="submit" name="sub" value="SUBTRACTION"/>  
<input type="submit" name="mul" value="MULTIPLICATION"/>  
</form>  




