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


}