<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Consulta de Feriados Nacionais - BrasilAPI</title>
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

    input[type="number"] {
      padding: 10px 15px;
      font-size: 1rem;
      border-radius: 10px;
      border: none;
      width: 120px;
      margin-left: 10px;
      margin-right: 15px;
      outline: none;
      box-shadow: inset 0 0 10px rgba(147, 112, 219, 0.6);
      background: rgba(255,255,255,0.12);
      color: #ddd;
      transition: box-shadow 0.3s ease;
    }
    input[type="number"]:focus {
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
    }

    .error {
      color: #ff6b6b;
      font-weight: 700;
      margin-top: 1rem;
      user-select: none;
      text-align: center;
    }

    ul {
      list-style-type: none;
      padding-left: 0;
    }

    li {
      margin: 0.5rem 0;
    }

    .date {
      font-weight: 700;
      margin-right: 0.5rem;
      color: #cfc;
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
    <h1>Consulta de Feriados Nacionais</h1>

    <label for="ano">Ano:</label>
    <input type="number" id="ano" placeholder="Ex: 2025" min="1900" max="2100" />
    <button id="buscar">Pesquisar</button>

    <div class="result" id="resultado"></div>
  </div>

  <script>
    document.getElementById('buscar').addEventListener('click', () => {
      const ano = document.getElementById('ano').value.trim();
      const resultado = document.getElementById('resultado');
      resultado.innerHTML = '';

      if (!ano || isNaN(ano) || ano < 1900 || ano > 2100) {
        resultado.innerHTML = '<p class="error">Por favor, insira um ano válido entre 1900 e 2100.</p>';
        return;
      }

      const url = `https://brasilapi.com.br/api/feriados/v1/${encodeURIComponent(ano)}`;

      fetch(url)
        .then(response => {
          if (!response.ok) {
            throw new Error(`Erro na requisição (status: ${response.status})`);
          }
          return response.json();
        })
        .then(data => {
          if (!Array.isArray(data) || data.length === 0) {
            resultado.innerHTML = `<p class="error">Nenhum feriado encontrado para o ano ${ano}.</p>`;
            return;
          }

          const lista = data.map(f =>
            `<li><span class="date">${f.date}</span>— ${f.name} <em>(${f.type})</em></li>`
          ).join('');

          resultado.innerHTML = `
            <h2>Feriados em ${ano}:</h2>
            <ul>${lista}</ul>
          `;
        })
        .catch(err => {
          resultado.innerHTML = `<p class="error">Erro: ${err.message}</p>`;
        });
    });
  </script>
</body>
</html>
