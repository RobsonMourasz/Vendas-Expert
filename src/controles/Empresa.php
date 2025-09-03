<?php 
namespace App\controles;

class Empresa 
{
    public $RazaoSocial;
    public $NomeFantasia;
    public $Telefone;

    public function __construct() {
        $dados = $this->getDadosEmpresa();
        $this->RazaoSocial = $dados['Razao_Social'];
        $this->NomeFantasia = $dados['Fantasia'];
        $this->Telefone = $dados['telefone'];

    }

    private static function getDadosEmpresa() {
        $conn = new Conexao();
        $empresa = $conn->getPesquisaBD('SELECT * FROM cad_empresa2','',[]);
        return $empresa[0] ;
    }

}