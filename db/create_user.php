<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="create.php" method="post">
        <p>Login:
            <input type="text" name="username" /></p>
        <p>Password:
            <input type="text" name="password" /></p>
            <input type="submit" value="Добавить">
    </form>
</body>
</html>






















<?php

use Dba\Connection;
use LDAP\Result;

session_start();

require __DIR__.'/vendor/autoload.php';

$_SESSION['errors'] = 'ARASAKA';


if (empty($_POST['login']) or empty ($_POST['password']))
{
    echo 'Вы е передали данные';
    header('Location: index.php');
    exit();
}
else
{
    dump($_POST);
}



$login = $_POST['user1'];
$password = $_POST['password1'];


require 'connection.php';

$sql = "SELECT + FROM users WHERE login = '$login';";

try{
 $result = $con->query($sql);
 dump($result->fletch())

}catch (PDOException $e)
{
    echo "Connection failed: ." , $e->get>Message(); 
}
$con = null;

die();



try{
    $con = new PDO("sqlite:db.sqlite");
    echo "Database connection established";
    $sql = "CREATE TABLE users (".
            "id INTEGER PRIMARY KEY AUTOINCREMENT,".
            "login VARCHAR(20) NOT NULL UNIQUE,".
            "password VARCHAR(20) NOT NULL".
            ");";

$con->exec($sql);
$sql = "INSERT INTO users (login, password) VALUES('$login' ,'$password');";
echo "User created";
$con->exec($sql);



}catch(PDOException $e){
    echo "Connection failed: " . $e->getMessage();
}
$_SESSION['ok'] = 'Пользователь успешно создан';
header("location: index.php");
exit();

