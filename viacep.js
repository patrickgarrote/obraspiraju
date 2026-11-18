// ==========================================
// FORMATAÇÃO AUTOMÁTICA DO CEP
// ==========================================

const campoCep = document.getElementById('cep');

campoCep.addEventListener('input', function () {

    let numeros = this.value.replace(/\D/g, '');

    // Limita a 8 números
    numeros = numeros.substring(0, 8);

    // Insere o hífen após o quinto número
    if (numeros.length > 5) {
        this.value = numeros.substring(0, 5) + '-' + numeros.substring(5);
    } else {
        this.value = numeros;
    }

});


// ==========================================
// BUSCAR CEP AUTOMATICAMENTE
// ==========================================

document.getElementById('btnBuscar').addEventListener('click', async function () {

    const botao = this;

    // Remove o hífen antes de consultar a API
    const cep = campoCep.value.replace(/\D/g, '');

    if (cep.length !== 8) {
        alert('Por favor, digite um CEP válido com 8 dígitos.');
        campoCep.focus();
        return;
    }

    const url = `https://viacep.com.br/ws/${cep}/json/`;

    botao.disabled = true;
    botao.textContent = 'Buscando...';

    try {

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error(`Erro HTTP ${response.status}`);
        }

        const data = await response.json();

        if (data.erro) {

            alert('CEP não encontrado na base de dados.');

            document.getElementById('rua').value = '';
            document.getElementById('bairro').value = '';
            document.getElementById('cidade').value = '';

            campoCep.focus();
            return;
        }

        // Preenche os campos
        document.getElementById('rua').value = data.logradouro || '';
        document.getElementById('bairro').value = data.bairro || '';
        document.getElementById('cidade').value = data.localidade || '';

        // Mantém o formato 00000-000
        campoCep.value = cep.substring(0, 5) + '-' + cep.substring(5);

        // Vai para o número da casa
        document.getElementById('numero-casa').focus();

    } catch (error) {

        console.error('Erro detalhado na consulta do CEP:', error);

        alert('Não foi possível consultar o CEP. Verifique sua conexão com a internet e tente novamente.');

    } finally {

        botao.disabled = false;
        botao.textContent = 'Buscar CEP';

    }

});