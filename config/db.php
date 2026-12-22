<?php 
function db(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $envFile = __DIR__ . '/../.env';

        if (!is_file($envFile)) {
            throw new RuntimeException('Configuration file not found.');
        }

        $config = @parse_ini_file($envFile);

        if ($config === false) {
            throw new RuntimeException('Invalid configuration file.');
        }

        $host = $config['DB_HOST'];
        $port = $config['DB_PORT'];
        $dbname = $config['DB_NAME'];
        $username = $config['DB_USER'];
        $password = $config['DB_PASSWORD'];

        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

        $pdo = new PDO($dsn,$username,$password);

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo;

    } catch (Throwable $e) {

        error_log('Database error: ' . $e->getMessage());

        http_response_code(500);

        exit('An internal error occurred. Please try again later.');
    }
}

function redirect(string $url):void
{
    header("Location: $url");
    exit;
}

//escaping

function e($value):string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}