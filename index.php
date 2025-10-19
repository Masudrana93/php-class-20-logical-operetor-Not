<h1> Logical Operetor 'Not ( ! )' </h1> 

 
<?php
/*==================================
     Logical Operetor 'Not ( ! )'
==================================*/

//******I have to watch this video again and write the informations below ******************

/* 



how 'Not ( ! )' operator works:


/*
Note:

jodi kono true data er age Not(!) boshiye dey tahole output a false dekhabe. Ex: !true -----false
jodi kono false data er age Not(!) boshiye dey tahole output a true dekhabe. Ex: !false----- true

*/

$username = "Masud";


if ( !($username == "abcd") ) {
   echo "Hello"; // output ----> ture  // because, Not(!) er kaj e hochche, j data dewa ache tar biporid output a dekhano.
}


echo "<br>";

//Example: username jodi 4 characters er beshi hoy tahole error return korbe.

$user_name = "rana_123";

$user_length = strlen($user_name);


// echo strlen($user_name);   //output --- 8    // strlen() er kaj holo variable a store kora data modde koto golo characters ache ta count kora. 


if ( !($user_length >= 3 && $user_length <= 8) ) {
   echo "Invalid Username";
} else{
   echo "Valid Username";
}



?> 