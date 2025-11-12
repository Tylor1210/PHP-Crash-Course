<!-- PHP crash course 
Variables have $ prefix
they are also wrapped in a < ? php CODE IN HERE ?> tag 
strings can have single or double quotes
concatenation is done using . instead of + 

-->
<?php
$name = "Tylor";
$greet = 'Hello Link.me ';
$age = 27;

$flag = true;

// arrays
$languages = array("1. C++", "2. Python", "3. Javascript");
$jobs = array("1. US ARMY ", "2. Bartender / Social Media Marketing ", "3. Freelance", "4. 71Lbs");


//Conditionals 
if($flag == true){
    echo $greet . PHP_EOL;
    echo "I'm " . $name . " a SWE currently wrapping up his AS in computer programming and analysis." . PHP_EOL;
    echo "Preparing for my BA in Data Analytics & AI." . PHP_EOL;
    echo "I'm " . $age . " Years old." . PHP_EOL;


}else {
    
}
echo "------" . PHP_EOL;
echo "Langages I know: " . PHP_EOL;
foreach ($languages as $language) {
    echo $language . PHP_EOL; 
    
}
echo "------" . PHP_EOL;
echo "Jobs I have had: " . PHP_EOL;
foreach ($jobs as $job) {
    echo $job . PHP_EOL; 
}

echo "Please enter your name: ";

$user_input_name = readline(); 

echo "Hello, " . $user_input_name . "It was great meeting you, cant wait to join the team!";
?>
