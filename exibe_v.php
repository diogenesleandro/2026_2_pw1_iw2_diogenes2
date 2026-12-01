<?php

function exibe(){
   include("conecta.php");
   $texto="";
   $sql = "SELECT * FROM tb_contato";
   $stmt = $pdo->query($sql);


   $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

   foreach ($usuarios as $usuario) {
      ?>
         <div class="card" style="width: 18rem;">
            <img class="card-img-top" src="img/icon.png" alt="Card image cap">
            <div class="card-body">
               <h5 class="card-title">Card title</h5>
               <p class="card-text">
                  <?php
                     echo $usuario['nm_nome'];
                  ?>
               </p>
               <p class="card-text">
                  <?php
                     echo $usuario['ds_email'];
                  ?>
               </p>
               <button class="btn btn-danger excluir" id= <?php echo $usuario['cd_contato'];?>>excluir</button>
            </div>
         </div>
      <?php
   };
}
?>