<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php include('exibe_v.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Cadastro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <div class="container mt-4">
        <form id="formCadastro">
            <div class="form-group">
                <label for="nome">Nome Completo</label>
                <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite seu nome" required>
            </div>
            <div class="form-group">
                <label for="gmail">G-mail</label>
                <input type="email" class="form-control" id="gmail" name="gmail" placeholder="seu@gmail.com" required>
            </div>
            <button id="gravar" type="button" class="btn btn-primary">Gravar</button>
            <button id="limpar" type="reset" class="btn btn-secondary">Limpar</button>
        </form>

        <div id="resposta" class="mt-3">
            <?php
                exibe();
            ?>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $("#gravar").on("click", function() {
                var nome = $("#nome").val().trim();
                var gmail = $("#gmail").val().trim();

                if (nome === "" || gmail === "") {
                    alert("Por favor, preencha todos os campos.");
                    return false;
                }

                var request = $.ajax({
                    url: "insert.php",
                    type: "POST",
                    data: { nome: nome, gmail: gmail },
                    dataType: "html"
                });

                request.done(function(resposta) {
                    $("#resposta").html(resposta);
                    $("#formCadastro")[0].reset();
                });

                request.fail(function(jqXHR, textStatus) {
                    console.log("Erro na requisição: " + textStatus);
                });
            });

            // Delegação de evento para elementos carregados dinamicamente
            $(document).on("click", ".excluir", function() {
                var id = $(this).attr("id");
                var request = $.ajax({
                    url: "exclui.php",
                    type: "POST",
                    data: { id: id },
                    dataType: "html"
                });

                request.done(function(resposta) {
                    $("#resposta").html(resposta);
                    $("#formCadastro")[0].reset();
                });

                request.fail(function(jqXHR, textStatus) {
                    console.log("Erro na requisição: " + textStatus);
                });
            });
        });
    </script>
</body>
</html>
