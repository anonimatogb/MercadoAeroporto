<?php

require_once '../model/VendasModel.php';


class VendasController
{

    private $pdo;


    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }



    public function finalizarVenda($carrinho, $endereco)
    {

        $vendasModel = new VendasModel($this->pdo);


        $pedido_id = uniqid();

        foreach($carrinho as $produto){

            $vendasModel->cadastrar(
                $pedido_id,
                $produto,
                $endereco
            );

        }


return $pedido_id;

    }


public function dadosDashboard()
    {
        $vendasModel = new VendasModel($this->pdo);

        return [
            'totalItens'      => $vendasModel->totalItensVendidos(),
            'totalPedidos'    => $vendasModel->totalPedidos(),
            'faturamento'     => $vendasModel->faturamentoTotal(),
'ultimosPedidos'  => $vendasModel->ultimosPedidos(10),
            'maisVendidos'    => $vendasModel->produtosMaisVendidos(5),
        ];
    }


    public function listarVendas()
    {
        $vendasModel = new VendasModel($this->pdo);
        return $vendasModel->listarVendas();
    }


    public function buscarVenda($id)
    {
        $vendasModel = new VendasModel($this->pdo);
        return $vendasModel->buscarVenda($id);
    }


    public function cadastrarVenda($produto_id, $nome, $quantidade, $horario, $endereco, $total)
    {
        $vendasModel = new VendasModel($this->pdo);
        return $vendasModel->cadastrarVenda($produto_id, $nome, $quantidade, $horario, $endereco, $total);
    }


    public function editarVenda($id, $produto_id, $nome, $quantidade, $horario, $endereco, $total)
    {
        $vendasModel = new VendasModel($this->pdo);
        return $vendasModel->editarVenda($id, $produto_id, $nome, $quantidade, $horario, $endereco, $total);
    }


    public function excluirVenda($id)
    {
        $vendasModel = new VendasModel($this->pdo);
        return $vendasModel->excluirVenda($id);
    }

    public function buscarPorTermo($termo)
    {
        $vendasModel = new VendasModel($this->pdo);
        return $vendasModel->buscarPorTermo($termo);
    }

}
