<?php
    $arr = array('pizza','olives','mushroom'); // create the array and initializes the array.

    $arr[3] = 'cheeseburger'; // adds a 4th elements with index value 3

    // var_dump($arr);

    $arr[0] = 'apples'; // modifies the 1st element to the value of apple

    // var_dump($arr);

    $arr[] = 'candy'; // adds a new element  empty on increment index.

    // var_dump($arr);

    unset($arr[2]); // unsets (delete) the 3rd index => value pair
    echo '<pre>';
    var_dump($arr);
    echo '</pre>';
?>