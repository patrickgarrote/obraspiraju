<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css?v=40">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Cadastrar Usuário</title>
</head>

<body >

<form action="conexao.php" method="post">

    <div class="pagina">
        <section class="lado-esquerdo">
            <div class="cadastropiraju">
                <a href="login.php"><img src="fotos/logotipo.png" alt=""></a>

                <div class="rodape-esquerdo">
                    <i class="bi bi-shield"></i>

                    <div>
                        <strong>Sistema de Chamados de Obras</strong>
                        <span>Prefeitura de Piraju - SP</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="lado-direito">   
            <div class="cadastro-box">    
                    <div class="cabecalho">

                    <div class="icone-cabecalho">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>

                    <div>
                        <h2>Cadastro de Usuário</h2>
                        <p>
                            Preencha os dados abaixo para se cadastrar no sistema.
                        </p>
                    </div>

                </div>

                <div class="titulo-secao">
                        <i class="bi bi-person-fill"></i>
                        <span>Dados Pessoais</span>
                        <div></div>
                </div>

                <div class="separar-cadastro">
                    <div class="campo">
                        <label for="cpf">CPF</label>

                        <div class="input-box">
                            <input 
                                placeholder="Digite seu CPF"
                                type="text"
                                name="cpf"
                                id="cpf"
                                maxlength="14"
                                autocomplete="off"
                                value="<?= htmlspecialchars($_SESSION['dados_cadastro']['cpf'] ?? '') ?>"
                            >
                        </div>

                        <span id="cpf-mensagem" class="erro-campo">
                            <?php if (!empty($_SESSION['erro_cpf'])): ?>
                                <?= htmlspecialchars($_SESSION['erro_cpf']) ?>
                                <?php unset($_SESSION['erro_cpf']); ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <div class="campo">
                        <label for="">Nome</label>
                        <div class="input-box">
                            <input
                                maxlength="60"
                                placeholder="Digite seu Nome"
                                type="text"
                                name="nome"
                                id="nome"
                                autocomplete="off"
                            >
                        </div>
                    </div>
                        
                    <div class="campo">
                        <label for="nascimento">Data de Nascimento</label>

                        <div class="input-box">
                            <input
                                type="date"
                                name="nascimento"
                                id="nascimento"
                                required
                                value="<?= htmlspecialchars($_SESSION['dados_cadastro']['nascimento'] ?? '') ?>"
                            >
                        </div>

                        <?php if (!empty($_SESSION['erro_nascimento'])): ?>
                            <span class="erro-nascimento">
                                <?= htmlspecialchars($_SESSION['erro_nascimento']) ?>
                            </span>

                            <?php unset($_SESSION['erro_nascimento']); ?>
                        <?php endif; ?>
                    </div>
      

                    <div class="campo">
                        <label for="email">Email</label>

                        <div class="input-box">
                            <input
                                placeholder="Digite seu Email"
                                name="email"
                                type="email"
                                value="<?= htmlspecialchars($_SESSION['dados_cadastro']['email'] ?? '') ?>"
                            >
                        </div>

                        <?php if (!empty($_SESSION['erro_email'])): ?>

                            <span class="erro-campo">
                                <?= htmlspecialchars($_SESSION['erro_email']) ?>
                            </span>

                            <?php unset($_SESSION['erro_email']); ?>

                        <?php endif; ?>
                    </div>
                </div>    

                <div class="titulo-secao">
                        <i class="bi bi-person-fill"></i>
                        <span>Endereço</span>
                        <div></div>
                </div>
                <div class="separar-cadastro">
                        <div class="campo">
                            <label>CEP</label>
                            
                            <div class="input-box">
                                <input
                                    maxlength="9"
                                    placeholder="Digite seu CEP"
                                    name="cep"
                                    id="cep"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="off"
                                >
                            </div>
                        </div>
                            
                        <div class="campo">
                            <label for="">Buscar CEP</label>
                            <div class="input-box">
                                <button  type="button" id="btnBuscar">Buscar CEP</button>
                            </div>
                        </div>

                        <div class="campo">
                            <label>Cidade</label>
                            <div class="input-box">
                                <input
                                    maxlength="60"
                                    placeholder="Cidade"
                                    type="text"
                                    name="cidade"
                                    id="cidade"
                                    autocomplete="address-level2"
                                >
                            </div>
                        </div>

                        <div class="campo">
                            <label>Rua</label>
                            <div class="input-box">
                                <input
                                    placeholder="Digite sua Rua"
                                    type="text"
                                    name="rua"
                                    id="rua"
                                    maxlength="100"
                                    autocomplete="address-line1"
                                >
                            </div>
                        </div>       
                </div>

                    <div class="separar-cadastro">  
                        <div class="campo">
                            <label>Número</label>
                            <div class="input-box">
                                <input
                                    placeholder="Digite o Número da Casa"
                                    name="numero-casa"
                                    id="numero-casa"
                                    type="text"
                                    inputmode="numeric"
                                    maxlength="10"
                                    autocomplete="off"
                                >
                            </div>
                        </div>

                        <div class="campo">
                            <label>Bairro</label>
                            <div class="input-box">
                                <input
                                    placeholder="Digite seu Bairro"
                                    type="text"
                                    name="bairro"
                                    id="bairro"
                                    maxlength="60"
                                    autocomplete="address-level3"
                                >
                            </div>
                        </div>  
                    </div>
    
                    <div class="titulo-secao">
                        <i class="bi bi-person-fill"></i>
                        <span>Senha</span>
                        <div></div>
                    </div>

                    <div class="separar-cadastro">

                        <div class="campo">
                            <label for="senha">Crie sua Senha</label>

                            <div class="input-box">
                                <input
                                    placeholder="Digite sua Senha"
                                    type="password"
                                    name="senha"
                                    id="senha"
                                >
                            </div>

                            <span class="erro-campo">
                                <?php if (!empty($_SESSION['erro_senha'])): ?>
                                    <?= htmlspecialchars($_SESSION['erro_senha']) ?>
                                    <?php unset($_SESSION['erro_senha']); ?>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="campo">
                            <label for="confirma-senha">Confirme sua Senha</label>

                            <div class="input-box">
                                <input
                                    placeholder="Confirme sua Senha"
                                    type="password"
                                    name="confirma-senha"
                                    id="confirma-senha"
                                    required
                                >
                            </div>
                        </div>

                    </div>
                    <div class="container-botao">
                            <button  class="btn-cadastro" type="submit" name="cadastrar" id="cadastrar">Cadastrar</button>
                    </div>
            </div>        
        </section>
    </div> 
</form>


<script src="validacao-cpf.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Nome, cidade e bairro: somente letras e espaços
    const camposTexto = ["nome", "cidade", "bairro"];

    camposTexto.forEach(function (id) {
        const campo = document.getElementById(id);

        if (!campo) return;

        campo.addEventListener("input", function () {
            this.value = this.value.replace(
                /[^A-Za-zÀ-ÖØ-öø-ÿ\s]/g,
                ""
            );
        });
    });

    // Rua: aceita letras, números e espaços
    const rua = document.getElementById("rua");

    if (rua) {
        rua.addEventListener("input", function () {
            this.value = this.value.replace(
                /[^A-Za-zÀ-ÖØ-öø-ÿ0-9\s]/g,
                ""
            );
        });
    }

    camposTexto.forEach(function (id) {
        const campo = document.getElementById(id);

        if (!campo) return;

        campo.addEventListener("input", function () {
            this.value = this.value.replace(
                /[^A-Za-zÀ-ÖØ-öø-ÿ\s]/g,
                ""
            );
        });
    });

    // CEP: números com hífen automático
    const cep = document.getElementById("cep");

    if (cep) {
        cep.addEventListener("input", function () {

            let numeros = this.value.replace(/\D/g, "");

            // Limita a 8 números
            numeros = numeros.substring(0, 8);

            // Adiciona o hífen após o quinto número
            if (numeros.length > 5) {
                numeros = numeros.substring(0, 5)
                    + "-"
                    + numeros.substring(5);
            }

            this.value = numeros;
        });
    }

    // Número da casa: somente números
    const numeroCasa = document.getElementById("numero-casa");

    if (numeroCasa) {
        numeroCasa.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, "");
        });
    }

});
</script>

<script src="viacep.js?v=2"></script>
</body>
</html>