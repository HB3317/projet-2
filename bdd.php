<?php

function connexion(): PDO
{
    return new PDO(
        'mysql:host=localhost;dbname=artbox;charset=utf8mb4',
        'root',
        ''
    );
}
?>