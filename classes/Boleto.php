<?php

class Boleto extends Notification implements PagamentoInterface
{
    public function pagar($valor){
        echo "O boleto no valor de {$valor} foi gerado com sucesso e aguarda o pagamento.";
    }
}