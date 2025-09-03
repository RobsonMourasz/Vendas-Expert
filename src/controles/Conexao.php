<?php 
namespace App\controles;

use mysqli;

require_once __DIR__ . '/../data/config.php';

class Conexao
{
    private $host;
    private $name;
    private $user;
    private $pass;
    private $port;
    private $conexao;
    public function __construct()
    {
        $this->host =  SERVIDOR;
        $this->name =  BANCO;
        $this->user =  USUARIO;
        $this->pass =  SENHA;
        $this->port =  PORTA;

        try {
            $this->conexao = new mysqli($this->host, $this->user, $this->pass, '', $this->port);
        } catch (\Throwable $th) {
            die("Erro de conexão: " . $th->getMessage());
        }
        $this->conexao->select_db($this->name);
        mysqli_set_charset($this->conexao, "utf8mb4");

        if ($this->conexao->connect_error) {
            die("Erro de conexão: " . $this->conexao->connect_error);
        }
    }


    public static function getPesquisaBD(?string $sql, string $types, array $params)
    {
        $conexao = new Conexao();
        $stmt = $conexao->conexao->prepare($sql);

        if ($stmt === false) {
            die(json_encode([
                'status' => 'error',
                'mensagem' => 'Erro na preparação da consulta',
                'detalhe' => $conexao->conexao->error
            ]));
        }

        // Verifica se há parâmetros para vincular
        if (!empty($params)) {
            if (!$stmt->bind_param($types, ...$params)) {
                die(json_encode([
                    'status' => 'error',
                    'mensagem' => 'Erro ao vincular parâmetros',
                    'detalhe' => $stmt->error
                ]));
            }
        }

        // Executa a consulta
        if (!$stmt->execute()) {
            die(json_encode([
                'status' => 'error',
                'mensagem' => 'Erro ao executar a consulta',
                'detalhe' => $stmt->error
            ]));
        }

        // Obtém os resultados
        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }



    public static function deleteBD(?string $tabela, string $coluna, int $id)
    {
        $conexao = new Conexao();
        $sql = "DELETE FROM $tabela WHERE $coluna = ?";
        $stmt = $conexao->conexao->prepare($sql);
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public static function getUltimoIdInserido(string $tabela, string $coluna)
    {
        $conexao = new Conexao();
        $sql = "SELECT MAX($coluna) AS ultimo_id FROM $tabela";
        $result = $conexao->conexao->query($sql);

        if ($result && $row = $result->fetch_assoc()) {
            return $row['ultimo_id'];
        } else {
            return null;
        }
    }

    public static function insertBD(string $table, array $data): bool
    {
        $conexao = new Conexao();

        // Extrai colunas e valores
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');
        $types = self::getParamTypes($data);
        $values = array_values($data);

        // Monta SQL dinamicamente
        $sql = "INSERT INTO `$table` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";

        $stmt = $conexao->conexao->prepare($sql);

        if ($stmt === false) {
            die("Erro na preparação do INSERT: " . $conexao->conexao->error);
        }

        $stmt->bind_param($types, ...$values);

        return $stmt->execute();
    }

    public static function updateBD(string $table, array $data, string $whereClause, array $whereParams): bool
    {

        // $data = ['idSituacao' => 5];              // Campos a atualizar
        // $whereClause = 'idPedido = ?';            // Cláusula WHERE
        // $whereParams = [1];                       // Parâmetros do WHERE
        // $resultado = MinhaClasse::updateBD('cadpedido', $data, $whereClause, $whereParams);
        //EXEMPLO DE COMO PREENCHER


        $conexao = new Conexao();

        // Extrai colunas e valores
        $columns = array_keys($data);
        $values = array_values($data);
        $types = self::getParamTypes($data);

        // Monta SET dinâmico
        $setClause = implode(', ', array_map(fn($col) => "$col = ?", $columns));

        // Monta SQL completo
        $sql = "UPDATE `$table` SET $setClause WHERE $whereClause";

        $stmt = $conexao->conexao->prepare($sql);

        if ($stmt === false) {
            die("Erro na preparação do UPDATE: " . $conexao->conexao->error);
        }

        // Junta os tipos e valores do SET e do WHERE
        $allTypes = $types . self::getParamTypes($whereParams);
        $allValues = array_merge($values, array_values($whereParams));

        $stmt->bind_param($allTypes, ...$allValues);

        return $stmt->execute();
    }


    private static function getParamTypes(array $params): string
    {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } elseif (is_string($param)) {
                $types .= 's';
            } else {
                $types .= 'b';
            }
        }
        return $types;
    }
}
