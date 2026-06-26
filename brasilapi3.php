<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Municípios por Estado - BrasilAPI</title>
  <style>
    /* Reset */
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
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 40px 20px;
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
      font-size: 1.1rem;
      color: #ddd;
      user-select: none;
      display: block;
      margin-bottom: 10px;
    }

    input[type="text"] {
      padding: 14px 18px;
      border-radius: 10px;
      border: none;
      font-size: 1.1rem;
      outline: none;
      width: 100px;
      box-shadow: inset 0 0 8px rgba(147, 112, 219, 0.7);
      background: rgba(255, 255, 255, 0.12);
      color: #eee;
      transition: box-shadow 0.3s ease;
      user-select: text;
      margin-right: 12px;
    }

    input[type="text"]:focus {
      box-shadow: inset 0 0 12px #d6bcf0;
      background: rgba(255, 255, 255, 0.2);
    }

    button {
      background-color: #6a0dad;
      border: none;
      padding: 14px 28px;
      font-size: 1.1rem;
      font-weight: 700;
      color: #eee;
      border-radius: 10px;
      cursor: pointer;
      box-shadow: 0 6px 20px rgba(106, 13, 173, 0.7);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      user-select: none;
      vertical-align: middle;
    }

    button:hover,
    button:focus {
      background-color: #9370db;
      box-shadow: 0 8px 24px rgba(147, 112, 219, 0.9);
      outline: none;
    }

    .form-row {
      display: flex;
      align-items: center;
      margin-bottom: 25px;
    }

    .result {
      background: rgba(255, 255, 255, 0.12);
      padding: 20px 25px;
      border-radius: 12px;
      box-shadow: inset 0 0 15px rgba(147, 112, 219, 0.7);
      max-height: 400px;
      overflow-y: auto;
      color: #ddd;
      font-size: 1rem;
      line-height: 1.5;
      user-select: text;
    }

    .result h2 {
      color: #cfc;
      margin-bottom: 15px;
      user-select: none;
    }

    .error {
      color: #ff6b6b;
      font-weight: 700;
      user-select: none;
    }

    ul {
      list-style-type: none;
      padding-left: 0;
      max-height: 300px;
      overflow-y: auto;
      margin: 0;
    }

    li {
      margin: 0.3rem 0;
      user-select: text;
    }

    /* Scrollbar estilizado */
    .result::-webkit-scrollbar,
    ul::-webkit-scrollbar {
      width: 8px;
    }
    .result::-webkit-scrollbar-thumb,
    ul::-webkit-scrollbar-thumb {
      background-color: #9370db;
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Consultar Municípios por Estado</h1>

    <div class="form-row">
      <label for="uf">Sigla do Estado (UF):</label>
      <input type="text" id="uf" placeholder="Ex: SP" maxlength="2" />
      <button id="buscar">Buscar</button>
    </div>

    <div class="result" id="resultado"></div>
  </div>

  <script>
    document.getElementById('buscar').addEventListener('click', () => {
      const uf = document.getElementById('uf').value.trim().toUpperCase();
      const resultado = document.getElementById('resultado');
      resultado.innerHTML = '';

      if (!uf || uf.length !== 2) {
        resultado.innerHTML = '<p class="error">Digite uma sigla de estado válida (ex: SP, RJ, MG).</p>';
        return;
      }

      const url = `https://brasilapi.com.br/api/ibge/municipios/v1/${encodeURIComponent(uf)}?providers=dados-abertos-br,gov,wikipedia`;

      fetch(url)
        .then(response => {
          if (!response.ok) {
            throw new Error(`Erro na requisição: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          if (!Array.isArray(data) || data.length === 0) {
            resultado.innerHTML = `<p class="error">Nenhum município encontrado para a UF ${uf}.</p>`;
            return;
          }

          const lista = data.map(mun => `<li>${mun.nome}</li>`).join('');
          resultado.innerHTML = `
            <h2>Municípios de ${uf} (${data.length} encontrados):</h2>
            <ul>${lista}</ul>
          `;
        })
        .catch(error => {
          resultado.innerHTML = `<p class="error">Erro: ${error.message}</p>`;
        });
    });
  </script>
</body>
</html>
