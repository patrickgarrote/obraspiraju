const express = require('express');
const mysql = require('mysql2/promise');

const app = express();

const PORT = 3000;

// Conexão com MySQL
const pool = mysql.createPool({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'chamados_piraju',
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
});

app.use(express.json());
app.use(express.static('public'));


// Testar conexão
async function testarBanco() {

    try {

        const conexao = await pool.getConnection();

        console.log('MySQL conectado com sucesso!');

        conexao.release();

    } catch (erro) {

        console.error(
            'Erro ao conectar no MySQL:',
            erro.message
        );

    }

}

testarBanco();


// Receber consulta
app.post('/api/consultar-cpf', async (req, res) => {

    try {

        const {
            cpf,
            nascimento
        } = req.body;


        if (!cpf || !nascimento) {

            return res.status(400).json({
                sucesso: false,
                mensagem: 'CPF e data de nascimento são obrigatórios.'
            });

        }


        // Remove pontuação
        const cpfLimpo = cpf.replace(/\D/g, '');


        /*
         * Por enquanto simulando os dados.
         * Depois substituímos pelos dados reais
         * obtidos da Receita.
         */

        const dados = {

            cpf: cpfLimpo,

            nascimento: nascimento,

            nome: 'RICARDO DA SILVA ZANATA',

            situacao: 'REGULAR',

            dataInscricao: '18/05/2000'

        };


        // Converter datas DD/MM/YYYY para YYYY-MM-DD
        function converterData(data) {

            const partes = data.split('/');

            return `${partes[2]}-${partes[1]}-${partes[0]}`;

        }


        const nascimentoMySQL =
            converterData(dados.nascimento);

        const inscricaoMySQL =
            converterData(dados.dataInscricao);


        // Inserir no banco
        const [resultado] = await pool.execute(

            `INSERT INTO consultas
            (
                cpf,
                nascimento,
                nome,
                situacao,
                data_inscricao
            )
            VALUES (?, ?, ?, ?, ?)`

            ,

            [
                dados.cpf,
                nascimentoMySQL,
                dados.nome,
                dados.situacao,
                inscricaoMySQL
            ]

        );


        console.log(
            'Consulta salva. ID:',
            resultado.insertId
        );


        res.json({

            sucesso: true,

            mensagem:
                'Consulta realizada e salva no banco.',

            dados: dados,

            id: resultado.insertId

        });


    } catch (erro) {

        console.error(erro);

        res.status(500).json({

            sucesso: false,

            mensagem:
                'Erro ao salvar consulta.',

            erro: erro.message

        });

    }

});


// Listar consultas
app.get('/api/consultas', async (req, res) => {

    try {

        const [rows] = await pool.execute(`

            SELECT
                id,
                cpf,
                DATE_FORMAT(nascimento, '%d/%m/%Y') AS nascimento,
                nome,
                situacao,
                DATE_FORMAT(data_inscricao, '%d/%m/%Y') AS data_inscricao,
                criado_em

            FROM consultas

            ORDER BY id DESC

        `);

        res.json(rows);

    } catch (erro) {

        console.error(erro);

        res.status(500).json({

            sucesso: false,

            mensagem: 'Erro ao consultar banco.'

        });

    }

});


app.listen(PORT, () => {

    console.log(
        `Servidor rodando em http://localhost:${PORT}`
    );

});
