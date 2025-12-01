<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php</title>
</head>
<body>
    <div class="box">
        this this my first php code
        <br>
        <?php
        define('pi',3.14); // content in php 
        echo " this is printed using php";
         $x = 34;
         $y = 24;
         echo "the value of x is =>";
         echo $x;
         echo "<br>";
        echo "the value of y is => ";
        echo $y;
        echo "<br>";
        // arith
        echo "addtion of x+y => ";
        echo $x+$y;
        echo "<br>";
        echo "sub of x-y => ";
        echo $x-$y;
        echo "<br>";
        echo "mul of x*y => ";
        echo $x*$y;
        echo "<br>";
         echo "div of x/y => ";
        echo $x/$y;
        echo "<br>";
        echo "how to print data types ";
        echo "<br>";
        $var = "this is string";
        echo "<br>";
        echo var_dump($var);
        echo var_dump($x);
        $flot = 1.22;
        echo var_dump($flot);
        $bool = true;
        echo var_dump($bool);
        echo pi;

        ?>
        
        
    </div>
   
    
</body>
</html>