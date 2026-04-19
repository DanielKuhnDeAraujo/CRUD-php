<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $pdo = new PDO("mysql:host=localhost;dbname=test", "root","",array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    // FAZENDO UM SELECT

    //impedir erros
    try {
    // prepara e executa o select
    $stmt = $pdo->prepare("SELECT * FROM tb_clientes");
    $stmt->execute();
        // mostra cada uma das linhas
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "Nome: " . $row['primeiro_nome'] . " " . $row['sobre_nome'] . "<br>";
        }
    // se der erro
    } catch (PDOException $e) {
        echo "Erro ao buscar dados: " . $e->getMessage();
    }
    ?>
    <h2>Select seletivo</h2>
    <h3>Objeto</h3>
    <?php
    $id = 1;
    try{
        $comando = $pdo->prepare("Select * from tb_clientes where id = :id");
        $comando -> bindValue(':id',$id , PDO::PARAM_INT);
        if ($comando->execute()){
            while ($rs = $comando->fetch(PDO::FETCH_OBJ)) {
                var_dump($rs);
                echo "<br>";
                foreach ($rs as $key => $value) {
                    echo "O valor de $key é $value <br>";
                }
            }
        }
        else {
            echo "Não foram encontrados resultados no banco de dados";
        }
    }
    catch (PDOException $e) {
        echo "Erro : " . $e->getMessage() . "<br>";
    }
    ?>
    <h3>Vetor Associativo</h3>
    <?php
    //
    $id = 1;
    try{
        $comando = $pdo->prepare("Select * from tb_clientes where id = :id");
        $comando -> bindValue(':id',$id , PDO::PARAM_INT);
        if ($comando->execute()){
            while ($rs = $comando->fetch(PDO::FETCH_ASSOC)) {
                var_dump($rs);
                echo "<br>";
                foreach ($rs as $key => $value) {
                    echo "O valor de $key é $value <br>";
                }
            }
        }
        else {
            echo "Não foram encontrados resultados no banco de dados";
        }
    }
    catch (PDOException $e) {
        echo "Erro : " . $e->getMessage() . "<br>";
    }
    ?> 
    <h2>Bindando 2 valores</h2>
    <?php
        $p_nome = "João";
        $s_nome = "Santos";
        // bindando dois valores
        try {
            $stmt = $pdo->prepare("SELECT * FROM tb_clientes WHERE primeiro_nome LIKE :p_nome OR sobre_nome LIKE :s_nome");
            $stmt->bindValue(':p_nome', '%' . $p_nome . '%', PDO::PARAM_STR);
            $stmt->bindValue(':s_nome', '%' . $s_nome . '%', PDO::PARAM_STR);
        
            if ($stmt->execute()) {
                while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
                    var_dump($rs); // O resultado neste caso gera um objeto por linha
                }
            } else {
                echo "Erro: Não foi possível recuperar os dados do banco de dados";
            }
        } 
        catch (PDOException $erro) {
            echo "Erro: " . $erro->getMessage();
        }
    ?>
    <?php
    echo  $senha = password_hash("rasmuslerdorf", PASSWORD_DEFAULT);
    if (password_verify("rasmuslerdorf",$senha)){
        echo "Tudo certo";  
    }
    else {
        echo "n é resenha";
    }
    ?>
    
</body>
</html>