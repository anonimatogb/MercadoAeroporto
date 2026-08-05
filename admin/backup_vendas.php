<?php

require_once "../db/Database.php";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=backup_vendas.csv');


$output = fopen('php://output', 'w');


// Cabeçalho do arquivo
fputcsv($output, [
    'ID',
    'Pedido',
    'Produto',
    'Quantidade',
    'Horario',
    'Endereco',
    'Total'
]);


$sql = "SELECT 
            id,
            pedido_id,
            nome,
            quantidade,
            horario,
            endereco,
            total
        FROM vendas
        ORDER BY horario DESC";


$stmt = $pdo->prepare($sql);
$stmt->execute();


while($venda = $stmt->fetch(PDO::FETCH_ASSOC)){

    fputcsv($output, [

        $venda['id'],
        $venda['pedido_id'],
        $venda['nome'],
        $venda['quantidade'],
        $venda['horario'],
        $venda['endereco'],
        $venda['total']

    ]);

}


fclose($output);

exit;