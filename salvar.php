<?php
// carrega a função db() para conectar no MySQL
require __DIR__ . '/includes/db.php';

// guardará mensagens de erro (se houver)
$erro = '';

// indica se salvou com sucesso
$ok = false;

// só processa se o método da requisição for POST (veio do formulario.html)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) captura e limpa os dados enviados 
     // e usa trim()para remover espaços extras no começo e no fim
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    // 2) Validação simples (evita dados incorretos antes de gravar no banco)
   // mb_strlen() função nativa do PHP que conta caracteres corretamente, incluindo acentos (ex: "José"=4)
    // verifica se o nome foi preenchido e tem pelo menos 3 caracteres
    if ($nome === '' || mb_strlen($nome) < 3) {
        $erro = 'Nome é obrigatório (mín. 3 caracteres).';
    }

    // verifica se o e-mail é válido
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    }

    // verifica se o telefone foi preenchido e tem pelo menos 8 digitos 
// preg_replace() -> função nativa do PHP que substitui partes de texto usando expressões regulares
// aqui ela remove tudo que NÃO for número (/d+ significa "qualquer caractere não numerico)
// depois usamos mb_strlen() para contar quantos digitos sobraram

    elseif ($telefone === '' || mb_strlen(preg_replace('/\D+/', '', $telefone)) < 8) {
        $erro = 'Telefone inválido.';
    }

    // 3) Se não houver erro de validação, tenta salvar os dados no banco 
    if ($erro === '') {
        try {
            // SQL com placeholders nomeados (evita SQL Injection)
            // Os dois-pontos (:) indicam variáveis que serão substituidas depois
            $sql = 'INSERT INTO cadastro (nome, email, telefone)
                    VALUES (:nome, :email, :telefone)';

              // db()-> função personalizada que retorna a conexão PDO com o banco de dados
    // prepare()-> método nativo do PDO que "pré-compila" o SQL no servidor 
    // isso aumenta a segurança e o desempenho, pois separa o comendo SQL dos dados 
            $query = db()->prepare($sql);
 // execute() -> método nativo do PDO que executa o comando preparado 
    // aqui passamos os valores que vão substituir os placeholders nomeados
            $query->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':telefone' => $telefone,
            ]);

            // marca que o cadastro foi salvo com sucesso
            $ok = true;

        } catch (PDOException $e) { 
            if ($e->getCode() == '23000') {
                $erro = 'Este e-mail já está cadastrado.';
            } else {
                $erro = 'Erro ao salvar: ' . $e->getMessage();
            }
        }
    }
}


?>
<!doctype html>
<meta charset="utf-8">
<title>Salvar</title>
 
<!-- Se deu tudo certo no cadastro, mostra mensagem de sucesso -->
<?php if ($ok): ?>
  <p>Dados salvos com sucesso!</p>
  <p><a href="formulario.php">Voltar</a></p>
 
<!-- Se não deu certo, entra aqui -->
<?php else: ?>
 
  <!-- Se existe mensagem de erro, exibe em vermelho -->
  <?php if ($erro): ?>
    <!-- htmlspecialchars() → função nativa do PHP que converte caracteres especiais em HTML seguro -->
    <!-- Evita que alguém insira tags HTML ou scripts maliciosos dentro da mensagem -->
    <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
 
  <!-- Se chegou aqui sem erro e sem POST, o usuário acessou a página diretamente -->
  <?php else: ?>
    <p>Nada enviado.</p>
  <?php endif; ?>
 
  <!-- Link pra voltar pro formulário -->
  <p><a href="formulario.php">Voltar</a></p>
 
<?php endif; ?>
