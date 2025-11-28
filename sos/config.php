<?php
// Configurações do Banco de Dados
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Altere para o seu usuário do MySQL
define('DB_PASSWORD', '');     // Altere para a sua senha do MySQL
define('DB_NAME', 'sos_comunidade'); // Altere para o nome do seu banco de dados

// Tentativa de conexão com o banco de dados MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verifica a conexão
if($link === false){
    die("ERRO: Não foi possível conectar ao banco de dados. " . mysqli_connect_error());
}
/*else{
    echo("Conexão realizada com sucesso!");
}*/

// Define o charset para UTF-8
mysqli_set_charset($link, "utf8");
?>
