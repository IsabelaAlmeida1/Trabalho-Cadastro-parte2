<?php 
    session_start();
 if (!isset($_SESSION['logado'])){
    $_SESSION['erro'] = 'voce nao tem permissao para entrar, logue primeiro';
    header("location: index.php");
 }
    echo "<h1>Seja bem vindo, " . $_SESSION['nome'] . "</h1>";
    echo "<h2> o seu nivel de usuario é: " . $_SESSION['nivel'] ."</h2>"
?>

<a href="logout.php">
<button>Deslogar</button>
</a>



<?php if ($_SESSION['nivel'] == 'admin') { ?>
 <h3>tabela de usuarios</h3>
   <!-- buscar os dados dos usuarios no banco de dados -->
   <!-- SELECT * FROM usuarios --> 
   <!-- utilizar foreach nesses usuarios para criar tabela --> 

   <?php } ?>