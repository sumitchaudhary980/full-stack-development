<?php
if(isset($_COOKIE['username'])){
	setcookie("username","",time()-3600,"/");
	unset($_COOKIE['username']);
	echo "Cookie deleted";
}else{
	echo "No cookie available";
}