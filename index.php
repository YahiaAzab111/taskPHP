<?php
// Q1: Age check for login approval

$age = 20;

if ($age >= 18) {
    echo "Allowed to login";
} else {
    echo "Not allowed to login";
}






// Q2: Function to multiply, subtract and divide two numbers

function calc($a, $b) {
    echo "Multiply: " . ($a * $b) . "<br>";
    echo "Difference: " . ($a - $b) . "<br>";
    echo "Division: " . ($a / $b) . "<br>";
}

calc(10, 2);

// Q3: Function that returns sum of array elements

function sumArray($arr) {
    $sum = 0;
    foreach ($arr as $num) {
        $sum += $num;
    }
    return $sum;
}

echo sumArray([1,2,3,4]);

// Q4: Search for a film inside array (yes/no result)

function searchFilm($films, $keyword) {
    foreach ($films as $film) {
        if ($film == $keyword) {
            return "yes";
        }
    }
    return "no";
}

$films = array("Fast","Predestination","Persuit","Prestige");
echo searchFilm($films, "Prestige");


// Q4 (extra): Bubble Sort function (RouteBubble)

function RouteBubble($arr) {
    $n = count($arr);

    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
    return $arr;
}

print_r(RouteBubble([5,2,9,1]));


// Q6: Find maximum number in array

$tests = array(5,4,9,3,1,7,5,8,6);

$max = $tests[0];

foreach ($tests as $num) {
    if ($num > $max) {
        $max = $num;
    }
}

echo $max;


// Q7: Count how many times a film appears in array

$films = array("avatar","Prestige","avatar","Prestige");
$keyword = "avatar";

$count = 0;

foreach ($films as $film) {
    if ($film == $keyword) {
        $count++;
    }
}

echo $count;


// Q8: Generate random password with given length

function RouteRandomPass($length) {
    $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $pass = "";

    for ($i = 0; $i < $length; $i++) {
        $pass .= $chars[rand(0, strlen($chars)-1)];
    }

    return $pass;
}

echo RouteRandomPass(8);


// Q9: Display array values except boolean (convert boolean to Yes/No) using FOR loop

$tests = array(1,"tariq",1.5,true,7,'s',false);

for ($i = 0; $i < count($tests); $i++) {
    if (is_bool($tests[$i])) {
        echo $tests[$i] ? "Yes" : "No";
    } else {
        echo $tests[$i];
    }
    echo "<br>";
}



// Q9: Same logic using WHILE loop

$i = 0;

while ($i < count($tests)) {
    if (is_bool($tests[$i])) {
        echo $tests[$i] ? "Yes" : "No";
    } else {
        echo $tests[$i];
    }
    echo "<br>";
    $i++;
}


// Q10: Sort array of numbers ascending

$tests = array(6,4,9,3,12,8,7);
sort($tests);

foreach ($tests as $num) {
    echo $num . " ";
}


// Q11: Find common values between two arrays

$arr1 = array('a','b','c','d');
$arr2 = array('c','d','e','f');

foreach ($arr1 as $value) {
    if (in_array($value, $arr2)) {
        echo $value . " - ";
    }
}




// Q12: Commerce system - calculate total price + discount + validation

$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $price = $_POST["price"];
    $qty = $_POST["qty"];

    if (!is_numeric($price) || !is_numeric($qty)) {
        $result = "You must enter numbers only";
    }
    elseif ($price < 0 || $qty < 0) {
        $result = "No negative numbers allowed";
    }
    else {
        $total = $price * $qty;

        if ($total < 1000) {
            $discount = 0.10;
        } else {
            $discount = 0.15;
        }

        $final = $total - ($total * $discount);

        $result = "Before discount: $total <br> After discount: $final";
        echo $result;

    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Price Calculator</title>
</head>
<body>

<form method="post">
    Price: <input type="text" name="price"><br><br>
    Quantity: <input type="text" name="qty"><br><br>
    <input type="submit" value="Calculate">
</form>

</body>
</html>

