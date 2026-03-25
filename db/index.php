<?php
    session_start();
    if(empty($_SESSION['errors']))
    {

        }else{
            echo $_SESSION["errors"];
            unset ($_SESSION["errors"]);
    }
    if empty ($_SESSION["ok"])
    {

        }else{
            echo $_SESSION["ok"]
        }

?>



<form action="create_user.php" method="POST">
    <input type="text" name="password" placeholder="password">
    <button type="submit">create user</button>
</form>


   