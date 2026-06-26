<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Consulta de CEP</title>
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
    }

    .container {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      max-width: 450px;
      width: 100%;
      padding: 30px 40px;
      box-shadow: 0 8px 24px rgba(26, 0, 72, 0.8);
      user-select: none;
    }

    h1 {
      font-weight: 700;
      font-size: 2rem;
      color: #cfc;
      margin-bottom: 25px;
      text-align: center;
      text-shadow: 0 0 10px #9370db;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input[type="text"] {
      padding: 14px 18px;
      border-radius: 10px;
      border: none;
      font-size: 1.1rem;
      outline: none;
      box-shadow: inset 0 0 8px rgba(147, 112, 219, 0.7);
      background: rgba(255, 255, 255, 0.12);
      color: #eee;
      transition: box-shadow 0.3s ease;
    }

    input[type="text"]:focus {
      box-shadow: inset 0 0 12px #d6bcf0;
      background: rgba(255, 255, 255, 0.2);
    }

    button {
      background-color: #6a0dad;
      border: none;
      padding: 14px 0;
      font-size: 1.2rem;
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

    #result {
      margin-top: 25px;
      background: rgba(255, 255, 255, 0.12);
      padding: 20px 25px;
      border-radius: 12px;
      box-shadow: inset 0 0 15px rgba(147, 112, 219, 0.7);
      min-height: 120px;
      color: #ddd;
      font-size: 1rem;
      line-height: 1.5;
      user-select: text;
    }

    #result p {
      margin-bottom: 8px;
    }

    .error {
      color: #ff6b6b;
      font-weight: 700;
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Buscar Endereço por CEP</h1>
    <form id="cep-form">
      <input type="text" id="cep-input" placeholder="Digite o CEP (somente números)" maxlength="8" required pattern="\d{8}" title="Digite 8 números" />
      <button type="submit">Buscar</button>
    </form>
    <div id="result"></div>
  </div>

  <script>
    document.getElementById('cep-form').addEventListener('submit', async (event) => {
      event.preventDefault();
      const resultDiv = document.getElementById('result');
      const cep = document.getElementById('cep-input').value.trim();

      if (!/^\d{8}$/.test(cep)) {
        resultDiv.innerHTML = '<p class="error">Formato inválido. Use 8 dígitos numéricos.</p>';
        return;
      }

      resultDiv.textContent = 'Carregando...';

      try {
        const response = await fetch(`https://brasilapi.com.br/api/cep/v1/${cep}`);

        if (!response.ok) {
          throw new Error(`CEP não encontrado (status ${response.status})`);
        }

        const data = await response.json();

        resultDiv.innerHTML = `
          <p><strong>CEP:</strong> ${data.cep}</p>
          <p><strong>Logradouro:</strong> ${data.street || 'Não disponível'}</p>
          <p><strong>Bairro:</strong> ${data.neighborhood || 'Não disponível'}</p>
          <p><strong>Cidade:</strong> ${data.city || 'Não disponível'}</p>
          <p><strong>Estado:</strong> ${data.state || 'Não disponível'}</p>
        `;
      } catch (error) {
        resultDiv.innerHTML = `<p class="error">Erro: ${error.message}</p>`;
      }
    });
  </script>

</body>
</html>
