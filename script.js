// CADASTRO DE LIVROS

document.getElementById("book-form").addEventListener("submit", function(event) {

    event.preventDefault();

    let title = document.getElementById("title").value;
    let author = document.getElementById("author").value;
    let categoria = document.getElementById("categoria").value;

    let biblioteca = new XMLHttpRequest();

    biblioteca.open("POST", "projetocadastro.php", true);

    biblioteca.setRequestHeader(
        "Content-Type",
        "application/x-www-form-urlencoded"
    );

    biblioteca.onload = function() {
        document.getElementById("mensagem").textContent =
            biblioteca.responseText;
    };

    biblioteca.send(
        "acao=cadastrar" +
        "&title=" + encodeURIComponent(title) +
        "&author=" + encodeURIComponent(author) +
        "&categoria=" + encodeURIComponent(categoria)
    );

});


// PESQUISA DE LIVROS

document.getElementById("search-button").addEventListener("click", function() {

    let categoria = document.getElementById("search").value;

    let biblioteca = new XMLHttpRequest();

    biblioteca.open(
        "GET",
        "projetocadastro.php?acao=consultar&categoria=" +
        encodeURIComponent(categoria),
        true
    );

    biblioteca.onload = function() {

        if (biblioteca.status == 200) {

            let livros = JSON.parse(biblioteca.responseText);

            let tabela = document.getElementById("book-list");

            tabela.innerHTML = "";

            livros.forEach(function(livro) {

                let linha = tabela.insertRow();

                linha.insertCell().textContent = livro.title;
                linha.insertCell().textContent = livro.author;
                linha.insertCell().textContent = livro.categoria;

            });

        } else {
            alert("Erro ao consultar os livros!");
        }

    };

    biblioteca.send();

});