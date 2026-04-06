<?php
session_start();

// cria array se não existir
if (!isset($_SESSION["usuarios"])) {
    $_SESSION["usuarios"] = [];
}

$erro = "";
$sucesso = "";

// manter dados no form
$nome = "";
$username = "";
$email = "";
$data = "";
$genero = "";

// função limpar
function limpar($dado) {
    return htmlspecialchars(trim($dado));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = limpar($_POST["nome"]);
    $username = limpar($_POST["username"]);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar"];
    $data = limpar($_POST["data"]);
    $genero = limpar($_POST["genero"]);

    // VALIDAÇÕES
    if ($nome == "" || $username == "" || $email == "" || $senha == "" || $confirmar == "") {
        $erro = "Preencha todos os campos obrigatórios!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido!";
    }
    elseif ($senha != $confirmar) {
        $erro = "As senhas não coincidem!";
    }
    elseif (strlen($senha) < 6) {
        $erro = "A senha deve ter no mínimo 6 caracteres!";
    }
    elseif (!preg_match("/[A-Z]/", $senha)) {
        $erro = "A senha precisa de pelo menos 1 letra maiúscula!";
    }
    elseif (!preg_match("/[a-z]/", $senha)) {
        $erro = "A senha precisa de pelo menos 1 letra minúscula!";
    }
    elseif (!preg_match("/[0-9]/", $senha)) {
        $erro = "A senha precisa de pelo menos 1 número!";
    }
    else {
        // verificar duplicados
        foreach ($_SESSION["usuarios"] as $user) {
            if ($user["email"] == $email) {
                $erro = "Esse email já está cadastrado!";
                break;
            }
            if ($user["username"] == $username) {
                $erro = "Esse usuário já existe!";
                break;
            }
        }
    }

    // CADASTRAR
    if ($erro == "") {

        // 🔒 criptografar senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $novoUsuario = [
            "nome" => $nome,
            "username" => $username,
            "email" => $email,
            "senha" => $senhaHash,
            "data" => $data,
            "genero" => $genero
        ];

        $_SESSION["usuarios"][] = $novoUsuario;

        $sucesso = "Conta criada com sucesso!";

        // limpar campos
        $nome = $username = $email = $data = $genero = "";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>

<link rel="stylesheet" href="./css/cadastro.css">

</head>

<body>

    <div class="login-container">

        <div class="login-box">
    <h2>Criar conta</h2>

        <?php if ($erro != ""): ?>
        <p style="color:red; margin-bottom:10px;"><?php echo $erro; ?></p>
        <?php endif; ?>

        <?php if ($sucesso != ""): ?>
        <p style="color:green; margin-bottom:10px;"><?php echo $sucesso; ?></p>
        <?php endif; ?>

        <form method="POST">

        <div class="input-box">
        <label>Nome completo</label>
        <input type="text" name="nome" value="<?php echo $nome; ?>">
        </div>

        <div class="input-box">
        <label>Username</label>
        <input type="text" name="username" value="<?php echo $username; ?>">
        </div>

        <div class="input-box">
        <label>Email</label>
        <input type="text" name="email" value="<?php echo $email; ?>">
        </div>

        <div class="input-box">
        <label>Senha</label>
        <input type="password" name="senha">
        </div>

        <div class="input-box">
        <label>Confirmar senha</label>
        <input type="password" name="confirmar">
        </div>

        <div class="input-box">
        <label>Data de nascimento</label>
        <input type="date" name="data" value="<?php echo $data; ?>">
        </div>

        <div class="input-box">
        <label>Gênero</label>
        <select name="genero">
            <option value="">Selecione</option>
            <option value="Masculino" <?php if($genero=="Masculino") echo "selected"; ?>>Masculino</option>
            <option value="Feminino" <?php if($genero=="Feminino") echo "selected"; ?>>Feminino</option>
            <option value="Outro" <?php if($genero=="Outro") echo "selected"; ?>>Outro</option>
        </select>
        </div>

        <button class="login-btn">Cadastrar</button>

        </form>

        </div>

    </div>

</body>
</html>