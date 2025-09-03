<?php 

namespace App\api;
require_once __DIR__ . '/../../vendor/autoload.php';
use App\controles\Conexao;
header('Content-Type: application/json');
header('Content-Encoding: UTF-8');

if ( $_SERVER['REQUEST_METHOD'] === 'POST'){
    if (isset($_POST['login']) && isset($_POST['senha'])){
        $login = empty($_POST['login'])? 'usuario' : $_POST['login'];
        $senha = empty($_POST['senha'])? 'senha' : $_POST['senha'];

        try {
            //code...
            $RES = Conexao::getPesquisaBD('SELECT * FROM cad_login WHERE inativo= 0 AND login in(?)','s',[$login]);
            if ( count($RES) > 0 ) {

                    if ( $RES[0]['senha'] == $senha ){
                        http_response_code(200);
                        die(\json_encode(['status' => 'success', 'result' => 'Acesso permitido']));
                    }else{
                        http_response_code(401);
                        die(\json_encode(['status' => 'error', 'result' => 'Senha inválida']));
                    }
            }else{
                http_response_code(401);
                die(\json_encode(['status' => 'error', 'result' => 'Usuario inválido']));
            }
        } catch (\Throwable $th) {
            die(\json_encode(['status' => 'error', 'result' => 'Erro: '.$th->getMessage()]));
        }
    }else{
        http_response_code(400);
        die(\json_encode(['status' => 'error', 'result' => 'Parâmetros de acesso incorretos']));
    }
}else{
    http_response_code(405);
    die(json_encode(['status' => 'error', 'result' => 'Metodo não permitido']));
}