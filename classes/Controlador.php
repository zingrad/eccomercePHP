<?php
session_start();
require_once "classes/Produto.php";
require_once "classes/Clientes.php";
require_once "classes/Notification.php";
require_once "classes/PagamentoInterface.php";
require_once "classes/Boleto.php";
require_once "classes/PayPal.php";
require_once "classes/CartaoCredito.php";

class Controlador extends Notification
{

    public function index()
    {
        $prod = new Produto();
        $ret = $prod->gerarProdutos();
        require_once "public/home/home.php";
    }

    public function inserirCarrinho()
    {
        $id = 0;
        $cliente = (new Clientes())->obterClientes();

        if ($_GET && isset($_GET['id'])):
            $id = $_GET['id'];
            $linha = -1;
            $existe = false;

            if (isset($_SESSION['carrinho'])):
                foreach ($_SESSION['carrinho'] as $linha => $value):
                    if ($value['id'] == $id):
                        $existe = true;
                        break;
                    endif;
                endforeach;
            endif;
            if (!$existe):
                $produto = (new Produto())->obterProdutoPorId($id);
                $_SESSION['carrinho'][$linha + 1]['id'] = $produto->getId();
                $_SESSION['carrinho'][$linha + 1]['descricao'] = $produto->getDescricao();
                $_SESSION['carrinho'][$linha + 1]['preco'] = $produto->getPreco();
                $_SESSION['carrinho'][$linha + 1]['imagem'] = $produto->getImagem();
                $_SESSION['carrinho'][$linha + 1]['qtde'] = 1;

                if (!isset($_SESSION['qtdeProduto'])):
                    $_SESSION['qtdeProduto'] = 0;
                endif;
                $_SESSION['qtdeProduto'] += 1;
            endif;

        endif;
        require_once "public/carrinho/index.php";
    }

    public function atualizarCarrinho()
    {
        if ($_GET):
            $linha = $_GET["linha"];
            if (isset($_SESSION['carrinho'][$linha])):
                $_SESSION['qtdeProduto'] -= $_SESSION['carrinho'][$linha]['qtde'];
                unset($_SESSION['carrinho'][$linha]);

            endif;
            header("location:index.php?arquivo=Controlador&metodo=inserirCarrinho");
        endif;

        if ($_POST):
            $linha = $_POST["linha"];
            $qtde = $_POST["quantidade"];

            if ($qtde > 0):
                $_SESSION['carrinho'][$linha]['qtde'] = $qtde;

                $_SESSION['qtdeProduto'] = 0;
                foreach ($_SESSION['carrinho'] as $items):
                    $_SESSION['qtdeProduto'] += $items['qtde'];
                endforeach;
            endif;
        endif;
    }


    public function finalizarCarrinho()
    {
        require_once 'public/shared/header.php';
        if ($_POST):
            $clienteId = $_POST['cliente'];
            $formPag = $_POST['formapagamento'];

            $cli = (new Clientes())->obterClientes();
            $cliSelecionado = null;

            foreach ($cli as $valor):
                if ($valor->getId() == $clienteId):
                    $cliSelecionado = $valor;
                endif;
            endforeach;

            $formaPagamento = null;

            switch ($formPag):
                case '1':
                    $formaPagamento = new Boleto();
                    $formPag = "Boleto";
                    break;
                case '2':
                    $formaPagamento = new PayPal();
                           $formPag = "PayPal";
                    break;
                case '3':
                    $formaPagamento = new CartaoCredito();
                           $formPag = "Cartão de Crédito";
                    break;
            endswitch;


            echo "<div class='container flex justify-center'>";
             echo "<div class='box-6 pd-10 bg-branco radius mg-t-10'>";
                 echo "<div class='box-12'>";
                    echo "<h3 class='poppins-medium fonte24'>Detalhes da Compra</h3>";
                    echo "<div class='divider mg-t-2 mg-b-2'></div>";
                        echo "<div class='box-12 flex justify-between'>";
                        #listando dados do cliente
                        echo "<p class='fonte14 espaco-letra'>Cliente:{$cliSelecionado->getNome()}</p>";
                        echo "<p class='fonte14 espaco-letra'>Documento:{$cliSelecionado->getCpf()}</p>";
                        echo "</div>";
                              echo "<div class='limpar'><div class='divider mg-t-2 mg-b-2'></div></div>";

                        #listando itens do carrinho
                        echo "<div class='box-12 mg-t-4'>";
                            echo "<h3 class='poppins-medium'>Itens no Carrinho</h3>";
        
                                 echo "<div class='box-12 '>";
                                 if(isset($_SESSION['carrinho'])):
                                    $total = 0;
                                  foreach ($_SESSION['carrinho'] as $key => $value):
                                    $subTotal = $value['qtde'] * $value['preco'];
                                    $total += $subTotal;
                                    echo "<div class='box-12 mg-b-2'>";
                                        echo "<div class='box-4 '>";
                                            echo "<img src='lib/img/{$value['imagem']}' class='logo-100' />";
                                         echo "</div>";
                                             echo "<div class='box-8'>";
                                               echo "<p class='fonte14 espaco-letra'>Descrição:{$value['descricao']}</p>";
                                               echo "<p class='fonte14 espaco-letra'>Qtde:{$value['qtde']}</p>";
                                               echo "<p class='fonte14 espaco-letra'>Sub-total: R$ " . number_format($subTotal, 2, ',', '.') . "</p>";
                                             echo "</div>";
                                    echo "</div>";
                                             echo "<div class='limpar'><div class='divider mg-t-2 mg-b-2'></div></div>";
                                  endforeach;
                                endif;

                                echo "<divclass='box-23'><h4 class='txt-d fonte16 poppins-lack fnc-cinza'> Total: R$ " .number_format($total, 2, ',', '.')  ."</h4> </div>";

                                
                                echo "<divclass='box-23'><p class='txt-d poppins-lack fnc-cinza'> Pagamento via: {$formPag} </div>";
                         echo "</div>";
                        echo "</div>";
                        #Fim da listagem de produtos
                
                  echo "</div>";
                echo "</div>";
             echo "</div>";


        endif;
    }
}
