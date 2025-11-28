<?php

class CartaoCredito extends Notification implements PagamentoInterface
{
    public function pagar($valor){
        echo "Pagamento no valor de {$valor} realizado via Cartão de Crédito";
    }
}