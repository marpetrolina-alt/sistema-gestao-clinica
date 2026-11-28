
<?php

class Database
{
    public static function conectar()
    {
        try {
            $arquivoEnv = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
            $config = [];

            if (file_exists($arquivoEnv)) {
                $config = parse_ini_file(
                    $arquivoEnv,
                    false,
                    INI_SCANNER_RAW
                ) ?: [];
            }

            $host = getenv('DB_HOST') ?: ($config['DB_HOST'] ?? 'localhost');
            $dbname = getenv('DB_NAME') ?: ($config['DB_NAME'] ?? '');
            $usuario = getenv('DB_USER') ?: ($config['DB_USER'] ?? '');
            $senha = getenv('DB_PASS');

            if ($senha === false) {
                $senha = $config['DB_PASS'] ?? '';
            }

            if (empty($dbname) || empty($usuario)) {
                throw new RuntimeException('Configuração do banco incompleta.');
            }

            $pdo = new PDO(
                "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
                $usuario,
                $senha,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return $pdo;

        } catch (Throwable $e) {
            error_log('Erro de conexão com o banco de dados: ' . $e->getMessage());

            die('Não foi possível conectar ao banco de dados. Verifique a configuração.');
        }
    }
}
