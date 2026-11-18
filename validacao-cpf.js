document.addEventListener("DOMContentLoaded", function () {

    const cpfInput = document.getElementById("cpf");
    const cpfMensagem = document.getElementById("cpf-mensagem");

    // Verifica se a página possui o campo CPF
    if (!cpfInput) {
        return;
    }

    // ==========================================
    // IDENTIFICA A PÁGINA
    // ==========================================

    const paginaAtual = window.location.pathname.toLowerCase();

    // Login = não bloqueia o envio
    const ehLogin = paginaAtual.includes("login");

    // Cadastro = bloqueia CPF inválido
    const ehCadastro = paginaAtual.includes("cadastrar");


    // ==========================================
    // VALIDAÇÃO DO CPF
    // ==========================================

    function validarCPF(cpf) {

        cpf = cpf.replace(/\D/g, "");

        if (cpf.length !== 11) {
            return false;
        }

        // Impede CPFs com todos os números iguais
        if (/^(\d)\1{10}$/.test(cpf)) {
            return false;
        }

        let soma = 0;

        // Primeiro dígito
        for (let i = 0; i < 9; i++) {
            soma += parseInt(cpf.charAt(i)) * (10 - i);
        }

        let resto = soma % 11;
        let digito1 = resto < 2 ? 0 : 11 - resto;

        if (digito1 !== parseInt(cpf.charAt(9))) {
            return false;
        }

        soma = 0;

        // Segundo dígito
        for (let i = 0; i < 10; i++) {
            soma += parseInt(cpf.charAt(i)) * (11 - i);
        }

        resto = soma % 11;
        let digito2 = resto < 2 ? 0 : 11 - resto;

        if (digito2 !== parseInt(cpf.charAt(10))) {
            return false;
        }

        return true;
    }


    // ==========================================
    // FORMATAÇÃO DO CPF
    // ==========================================

    cpfInput.addEventListener("input", function () {

        let cpf = this.value.replace(/\D/g, "");

        // Limita a 11 números
        if (cpf.length > 11) {
            cpf = cpf.substring(0, 11);
        }

        // 000.000.000-00
        if (cpf.length > 9) {

            cpf = cpf.replace(
                /(\d{3})(\d{3})(\d{3})(\d{1,2})/,
                "$1.$2.$3-$4"
            );

        } else if (cpf.length > 6) {

            cpf = cpf.replace(
                /(\d{3})(\d{3})(\d{1,3})/,
                "$1.$2.$3"
            );

        } else if (cpf.length > 3) {

            cpf = cpf.replace(
                /(\d{3})(\d{1,3})/,
                "$1.$2"
            );
        }

        this.value = cpf;


        // ==========================================
        // MOSTRA A MENSAGEM
        // ==========================================

        if (!cpfMensagem) {
            return;
        }

        const numeros = cpf.replace(/\D/g, "");

        if (numeros.length === 11) {

            if (validarCPF(numeros)) {

                cpfMensagem.textContent = "✓ CPF válido";
                cpfMensagem.className = "cpf-valido";

            } else {

                cpfMensagem.textContent = "✕ CPF inválido";
                cpfMensagem.className = "cpf-invalido";
            }

        } else {

            cpfMensagem.textContent = "";
            cpfMensagem.className = "";
        }

    });


    // ==========================================
    // VERIFICA AO SAIR DO CAMPO
    // ==========================================

    cpfInput.addEventListener("blur", function () {

        if (!cpfMensagem) {
            return;
        }

        const numeros = this.value.replace(/\D/g, "");

        if (numeros.length === 0) {

            cpfMensagem.textContent = "";
            cpfMensagem.className = "";

        } else if (validarCPF(numeros)) {

            cpfMensagem.textContent = "✓ CPF válido";
            cpfMensagem.className = "cpf-valido";

        } else {

            cpfMensagem.textContent = "✕ CPF inválido";
            cpfMensagem.className = "cpf-invalido";
        }

    });


    // ==========================================
    // ENVIO DO FORMULÁRIO
    // ==========================================

    const formulario = cpfInput.closest("form");

    if (formulario) {

        formulario.addEventListener("submit", function (event) {

            const numeros = cpfInput.value.replace(/\D/g, "");


            // ==========================================
            // LOGIN
            // ==========================================
            //
            // No login, NÃO bloqueia CPF inválido.
            // O PHP verifica se o CPF existe.
            //
            if (ehLogin) {
                return;
            }


            // ==========================================
            // CADASTRO
            // ==========================================
            //
            // No cadastro, CPF inválido BLOQUEIA.
            //

            if (ehCadastro && !validarCPF(numeros)) {

                event.preventDefault();

                if (cpfMensagem) {

                    cpfMensagem.textContent =
                        "✕ CPF inválido. Digite um CPF válido.";

                    cpfMensagem.className = "cpf-invalido";
                }

                cpfInput.focus();

                return false;
            }

        });

    }

});