<?php
//We must start the session first in order to have access to destroy it
session_start();

//Clear all the variables inside the $_SESSION array 
session_unset();

//Completely destroy the session itself on the server
session_destroy();

//Send the user back to the main public homepage
header("Location: index.php");
exit();
?>