<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Consulta FIPE - BrasilAPI</title>
  <style>
    /* Reset básico */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #6a0dad, #1e3c72);
      color: #ddd;
      min-height: 100vh;
      padding: 40px 20px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      user-select: none;
    }

    .container {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      max-width: 600px;
      width: 100%;
      padding: 30px 40px;
      box-shadow: 0 8px 24px rgba(26, 0, 72, 0.8);
    }

    h1 {
      font-weight: 700;
      font-size: 2rem;
      color: #cfc;
      margin-bottom: 25px;
      text-align: center;
      text-shadow: 0 0 10px #9370db;
      user-select: none;
    }

    label {
      font-size: 1rem;
      color: #ddd;
      user-select: none;
    }

    input[type="text"] {
      padding: 10px 15px;
      font-size: 1rem;
      border-radius: 10px;
      border: none;
      width: 250px;
      margin-left: 10px;
      margin-right: 15px;
      outline: none;
      box-shadow: inset 0 0 10px rgba(147, 112, 219, 0.6);
      background: rgba(255,255,255,0.12);
      color: #ddd;
      transition: box-shadow 0.3s ease;
    }
    input[type="text"]:focus {
      box-shadow: 0 0 12px #9370db;
      background: rgba(255,255,255,0.2);
    }

    button {
      background-color: #6a0dad;
      border: none;
      padding: 12px 25px;
      font-size: 1rem;
      font-weight: 700;
      color: #eee;
      border-radius: 10px;
      cursor: pointer;
      box-shadow: 0 6px 20px rgba(106, 13, 173, 0.7);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      user-select: none;
    }

    button:hover,
    button:focus {
      background-color: #9370db;
      box-shadow: 0 8px 24px rgba(147, 112, 219, 0.9);
      outline: none;
    }

    .result {
      margin-top: 30px;
      background: rgba(255, 255, 255, 0.12);
      padding: 20px 25px;
      border-radius: 12px;
      box-shadow: inset 0 0 15px rgba(147, 112, 219, 0.7);
      color: #ddd;
      font-size: 1rem;
      line-height: 1.6;
      user-select: text;
      max-height: 400px;
      overflow-y: auto;
      white-space: pre-wrap;
    }

    .error {
      color: #ff6b6b;
      font-weight: 700;
      margin-top: 1rem;
      user-select: none;
      text-align: center;
    }

    /* Scrollbar estilizado */
    .result::-webkit-scrollbar {
      width: 8px;
    }
    .result::-webkit-scrollbar-thumb {
      background-color: #9370db;
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Consulta de Preço FIPE</h1>

    <label for="codigo">Código FIPE:</label>
    <input type="text" id="codigo" placeholder="Ex: 005340-6" />
    <button id="buscar">Consultar</button>

    <div class="result" id="resultado"></div>
  </div>

  <script>
    document.getElementById('buscar').addEventListener('click', () => {
      const codigo = document.getElementById('codigo').value.trim();
      const resultadoDiv = document.getElementById('resultado');
      resultadoDiv.innerHTML = '';

      if (!codigo) {
        resultadoDiv.innerHTML = '<p class="error">Por favor, insira um código FIPE.</p>';
        return;
      }

      const url = `https://brasilapi.com.br/api/fipe/preco/v1/${encodeURIComponent(codigo)}`;

      fetch(url)
        .then(response => {
          if (!response.ok) {
            throw new Error(`Erro ao buscar dados. Código: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          if (!Array.isArray(data) || data.length === 0) {
            resultadoDiv.innerHTML = '<p class="error">Nenhum dado encontrado para este código FIPE.</p>';
            return;
          }

          const veiculo = data[0]; // assume o primeiro item retornado

          resultadoDiv.innerHTML = `
            <p><strong>Marca:</strong> ${veiculo.marca}</p>
            <p><strong>Modelo:</strong> ${veiculo.modelo}</p>
            <p><strong>Ano Modelo:</strong> ${veiculo.anoModelo}</p>
            <p><strong>Combustível:</strong> ${veiculo.combustivel} (${veiculo.siglaCombustivel})</p>
            <p><strong>Valor:</strong> ${veiculo.valor}</p>
            <p><strong>Tipo de Veículo:</strong> ${veiculo.tipoVeiculo}</p>
            <p><strong>Mês de Referência:</strong> ${veiculo.mesReferencia}</p>
            <p><strong>Data da Consulta:</strong> ${veiculo.dataConsulta}</p>
          `;
        })
        .catch(error => {
          resultadoDiv.innerHTML = `<p class="error">Erro: ${error.message}</p>`;
        });
    });


</script>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
</body>
</html>
