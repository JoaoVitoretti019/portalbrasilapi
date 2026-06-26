console.log("Script carregado!");

const paginas = [
    {
        nome: "Consulta FIPE",
        link: "apis/brasilapi.php"
    },

    {
        nome: "Consulta feriados",
        link: "apis/brasilapi2.php"
    },

    {
        nome: "Municipios por estado",
        link: "apis/brasilapi3.php"
    },

    {
        nome: "Taxas econômicas",
        link: "apis/brasilapi4.php"
    },

    {
        nome: "Participantes do pix",
        link: "apis/brasilapi5.php"
    },

    {
        nome: "Consulta Cep",
        link: "apis/brasilapi6.php"
    }

];

    const menu = document.getElementById("menu");

    paginas.forEach( pagina => {
        menu.innerHTML += `
        <a href="${pagina.link}" class="button">
            ${pagina.nome}
            </a>
            `;

    });