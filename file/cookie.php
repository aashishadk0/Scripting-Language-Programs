<?php
setcookie("username", "aashishadk", time() + 3600); // Cookie expires in 1 hour

if (isset($_COOKIE['username'])) {
    echo "<br>Cookie 'username' is set to: " . $_COOKIE['username'];
} else {
    echo "<br>Cookie 'username' is not set.";
}

?>