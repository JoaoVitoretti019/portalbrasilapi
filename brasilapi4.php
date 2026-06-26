<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Taxas Econômicas - BrasilAPI</title>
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
      padding: 30px 20px;
    }

    .container {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      max-width: 700px;
      width: 100%;
      padding: 30px 40px;
      box-shadow: 0 8px 24px rgba(26, 0, 72, 0.8);
    }

    h1 {
      font-weight: 700;
      font-size: 2rem;
      color: #cfc;
      margin-bottom: 20px;
      user-select: none;
      text-align: center;
      text-shadow: 0 0 10px #9370db;
    }

    button {
      display: block;
      margin: 0 auto 30px auto;
      padding: 14px 28px;
      background-color: #6a0dad;
      border: none;
      border-radius: 10px;
      color: #eee;
      font-size: 1.1rem;
      font-weight: 600;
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
      max-height: 400px;
      overflow-y: auto;
      padding-right: 10px;
    }

    .taxa {
      margin-bottom: 25px;
      border-bottom: 1px solid rgba(147, 112, 219, 0.6);
      padding-bottom: 15px;
    }

    .taxa h3 {
      color: #d4cfff;
      margin-bottom: 8px;
      font-weight: 700;
      user-select: none;
    }

    .taxa p {
      margin-bottom: 4px;
      line-height: 1.4;
      font-size: 1rem;
    }

    .error {
      color: #ff6b6b;
      font-weight: 700;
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
    <h1>Consulta de Taxas Econômicas</h1>
    <button id="buscar">Carregar Taxas</button>
    <div class="result" id="resultado"></div>
  </div>

  <script>
    document.getElementById('buscar').addEventListener('click', () => {
      const resultado = document.getElementById('resultado');
      resultado.innerHTML = 'Carregando...';

      fetch('https://brasilapi.com.br/api/taxas/v1')
        .then(response => {
          if (!response.ok) {
            throw new Error(`Erro na requisição: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          if (!Array.isArray(data) || data.length === 0) {
            resultado.innerHTML = '<p class="error">Nenhuma taxa encontrada.</p>';
            return;
          }

          const taxasHtml = data.map(taxa => `
            <div class="taxa">
              <h3>${taxa.nome}</h3>
              <p><strong>Valor:</strong> ${taxa.valor} ${taxa.unidade || ''}</p>
              <p><strong>Fonte:</strong> ${taxa.fonte}</p>
              <p><strong>Data:</strong> ${taxa.data}</p>
            </div>
          `).join('');

          resultado.innerHTML = `
            <h2 style="color:#cfc; user-select:none;">Taxas disponíveis:</h2>
            ${taxasHtml}
          `;
        })
        .catch(error => {
          resultado.innerHTML = `<p class="error">Erro: ${error.message}</p>`;
        });
    });
  </script>

</body>
</html>
