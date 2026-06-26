<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Participantes do PIX - BrasilAPI</title>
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
      max-width: 800px;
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
      display: block;
      margin: 0 auto 25px auto;
    }

    button:hover,
    button:focus {
      background-color: #9370db;
      box-shadow: 0 8px 24px rgba(147, 112, 219, 0.9);
      outline: none;
    }

    .result {
      background: rgba(255, 255, 255, 0.12);
      padding: 20px 25px;
      border-radius: 12px;
      box-shadow: inset 0 0 15px rgba(147, 112, 219, 0.7);
      max-height: 500px;
      overflow-y: auto;
      color: #ddd;
      font-size: 1rem;
      line-height: 1.5;
      user-select: text;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px 15px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      text-align: left;
      user-select: text;
    }

    th {
      background-color: rgba(147, 112, 219, 0.8);
      color: #fff;
      user-select: none;
    }

    tr:nth-child(even) {
      background-color: rgba(255, 255, 255, 0.05);
    }

    tr:hover {
      background-color: rgba(147, 112, 219, 0.3);
      cursor: default;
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
    <h1>Instituições Participantes do PIX</h1>

    <button id="buscar">Carregar Participantes</button>

    <div class="result" id="resultado"></div>
  </div>

  <script>
    document.getElementById('buscar').addEventListener('click', () => {
      const resultado = document.getElementById('resultado');
      resultado.innerHTML = 'Carregando...';

      fetch('https://brasilapi.com.br/api/pix/v1/participants')
        .then(response => {
          if (!response.ok) {
            throw new Error(`Erro na requisição: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          if (!Array.isArray(data) || data.length === 0) {
            resultado.innerHTML = '<p class="error">Nenhuma instituição encontrada.</p>';
            return;
          }

          const tabela = `
            <table>
              <thead>
                <tr>
                  <th>ISPB</th>
                  <th>Nome</th>
                  <th>Tipo</th>
                  <th>Compe</th>
                </tr>
              </thead>
              <tbody>
                ${data.map(inst => `
                  <tr>
                    <td>${inst.ispb}</td>
                    <td>${inst.nome}</td>
                    <td>${inst.tipo}</td>
                    <td>${inst.codigo || '-'}</td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          `;

          resultado.innerHTML = tabela;
        })
        .catch(error => {
          resultado.innerHTML = `<p class="error">Erro: ${error.message}</p>`;
        });
    });
  </script>
</body>
</html>
