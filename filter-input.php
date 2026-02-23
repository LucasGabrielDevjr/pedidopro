<?php
function sanitize_post()
{
    global $servidor;
    global $usuario;
    global $senha;
    global $banco;
    
    // Verifica se $_POST está definido e não é nulo
    if (isset($_POST) && !empty($_POST)) {
        $conexao = new mysqli($servidor, $usuario, $senha, $banco);
        
        // Verifica se houve erro na conexão
        if ($conexao->connect_error) {
            die("Erro na conexão: " . $conexao->connect_error);
        }
        
        // Itera sobre cada elemento do array $_POST
        foreach ($_POST as $key => $value) {
            // Remove espaços em branco no início e no final do valor
            $value = trim($value);

            // Usa mysqli_real_escape_string para prevenir SQL injection
            $value = mysqli_real_escape_string($conexao, $value);

            // Usa htmlspecialchars para prevenir XSS
            $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

            // Atualiza o valor no array $_POST
            $_POST[$key] = $value;
        }
        
        $conexao->close();
    }
}

function sanitize_get()
{
    global $servidor;
    global $usuario;
    global $senha;
    global $banco;
    
    // Verifica se $_GET está definido e não é nulo (BUG CORRIGIDO: era $_POST)
    if (isset($_GET) && !empty($_GET)) {
        $conexao = new mysqli($servidor, $usuario, $senha, $banco);
        
        // Verifica se houve erro na conexão
        if ($conexao->connect_error) {
            die("Erro na conexão: " . $conexao->connect_error);
        }
        
        // Itera sobre cada elemento do array $_GET
        foreach ($_GET as $key => $value) {
            // Remove espaços em branco no início e no final do valor
            $value = trim($value);

            // Usa mysqli_real_escape_string para prevenir SQL injection
            $value = mysqli_real_escape_string($conexao, $value);

            // Usa htmlspecialchars para prevenir XSS
            $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

            // Atualiza o valor no array $_GET
            $_GET[$key] = $value;
        }
        
        $conexao->close();
    }
}

// Executa as funções de sanitização
sanitize_post();
sanitize_get();