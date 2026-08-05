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

            $vendasModel->salvarVenda(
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
            'vendasPorDia'    => $vendasModel->vendasPorDia(7),
        ];
    }


}
