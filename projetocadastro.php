
<?php

// Conexão com o banco de dados
$conexao = new mysqli("localhost", "root", "root", "bibidev", 8889);

$conexao->set_charset("utf8mb4");

// Identificar a ação
$acao = $_POST["acao"] ?? $_GET["acao"] ?? "";

// Cadastro de livros
if ($acao == "cadastrar") {

    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $categoria = $_POST["categoria"] ?? "";

    if ($title == "" || $author == "" || $categoria == "") {
        http_response_code(400);
        echo "Preencha todos os campos!";
        exit;
    }

    $sql = "INSERT INTO livros (title, author, categoria)
            VALUES (?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("sss", $title, $author, $categoria);

    if ($stmt->execute()) {
        echo "Livro cadastrado com sucesso!";
    } else {
        http_response_code(500);
        echo "Erro ao cadastrar livro!";
    }

    $stmt->close();
}

// Consulta de livros
if ($acao == "consultar") {

    header("Content-Type: application/json; charset=UTF-8");

    $categoria = $_GET["categoria"] ?? "";

    if ($categoria != "") {

        $sql = "SELECT * FROM livros WHERE categoria = ?";

        $stmt = $conexao->prepare($sql);

        $stmt->bind_param("s", $categoria);

    } else {

        $sql = "SELECT * FROM livros";

        $stmt = $conexao->prepare($sql);
    }

    $stmt->execute();

    $resultado = $stmt->get_result();

    $livros = [];

    while ($linha = $resultado->fetch_assoc()) {
        $livros[] = $linha;
    }

    echo json_encode($livros, JSON_UNESCAPED_UNICODE);

    $stmt->close();
}

$conexao->close();
$conexao = new mysqli("127.0.0.1", "root", "root", "bibidev", 8889);
$conexao->set_charset("utf8mb4");
?>
