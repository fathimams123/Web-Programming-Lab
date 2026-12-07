<?php

$num=1234;
$reverse=0;
$original=$num;

while($num>0)
{
 $rem=$num%10;
 $reverse=($reverse*10)+$rem;
 $num=(int)($num/10);
}

echo "Reverse of $original = ".$reverse;

?>
