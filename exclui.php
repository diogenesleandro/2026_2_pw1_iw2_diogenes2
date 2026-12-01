<?php
include("conecta.php");
include("exibe_v.php");
try {
    $sql = "delete from tb_contato where cd_contato = :id";
    $stmt = $pdo->prepare($sql);

    $id     = $_POST['id'] ?? null;
    

    $stmt->bindParam(':id', $id);
    

    $stmt->execute();

    exibe();
} catch (PDOException $e) {
    echo "Erro ao inserir: " . $e->getMessage();
}
?>