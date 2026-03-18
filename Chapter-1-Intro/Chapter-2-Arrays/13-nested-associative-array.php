<?php
   $menu = array(
                'salads'=>array('green','fruit'),
                'pizzas'=>array(
                    '1 topping'=>array('cheese','suasage'),
                    '2 toppings'=>array('cheese and sausage')

                    )
                );
              
              // 1st nested array of $menu
              echo '<h2>1st nested array of $menu</h2>';
              var_dump($menu['salads']);
              
              echo "<br/><br/><br/>";
              // 2nd nested array of $menu
              echo '<h2>2nd nested array of $menu</h2>';
              var_dump($menu['pizzas']);

              echo "<br/><br/><br/>";
              // 1st array of $menu['pizzas']
              echo '<h2>1st array of $menu[\'pizzas\']</h2>';
              var_dump($menu['pizzas']['2 toppings']);

              echo "<br/><br/><br/>";

?>