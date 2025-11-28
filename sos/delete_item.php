<?php
session_start();

// Verifica se está logado
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

require_once 'config.php';

if(isset($_GET['id']) && isset($_GET['type'])) {
    $id = $_GET['id'];
    $type = $_GET['type'];
    
    $sql = "";
    $msg_success = "";
    $msg_error = "";

    // Define a query baseada no tipo
    if ($type === 'familia') {
        $sql = "DELETE FROM familias WHERE id = ?";
        $msg_success = "Família removida com sucesso.";
        $msg_error = "Erro ao remover família.";
    } elseif ($type === 'doacao') {
        $sql = "DELETE FROM doacoes WHERE id = ?";
        $msg_success = "Doação removida com sucesso.";
        $msg_error = "Erro ao remover doação.";
    } else {
        // Tipo inválido
        header("location: index.php"); // ou o nome do seu arquivo dashboard
        exit;
    }

    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if(mysqli_stmt_execute($stmt)){
            $_SESSION['msg_success'] = $msg_success;
        } else{
            $_SESSION['msg_error'] = $msg_error;
        }
        mysqli_stmt_close($stmt);
    }
}

mysqli_close($link);
// Redireciona de volta para o dashboard (ajuste o nome do arquivo se não for dashboard.php)
header("location: admin_dashboard.php"); 
exit;
?>