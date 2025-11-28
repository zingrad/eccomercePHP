<?php
require_once "public/shared/header.php";
?>
<section class="banner mg-t-4">
    <div class="container">
        <div class="box-8 flex justify-center item-centro">
            <div class="box-6 mg-t-10">
                <span class="bg-p1-laranja fonte16 block pd-l-1 wd-50">Grandes Promoções</span>
                <h3 class="fonte50">
                    Venha conferir!<br>
                    Nossos preços <br> estão incriveis
                </h3>
            </div>
        </div>
    </div>
</section>
<section class="prod mg-t-6">
    <div class="container bg-branco radius">
        <div class="box-12 mg-b-3">
            <h3 class="fonte40 fnc-preto-1 poppins-black">Produtos em destaque</h3>
        </div>
        <?php
        if(isset($ret) && count($ret) > 0):
            foreach($ret as $key => $valor):
        ?>
        <div class="box-2 borda-1 shadow-down pd-10 prod-single">
            <div class="box-12">
                <h4 class="fonte16 mg-b-2">
                    Promoção
                </h4>
            </div>
            <div class="box-8">
                <img src="lib/img/<?=$valor->getImagem();?>" alt="Notebook" title="Notebook">
            </div>
            <div class="box-12 mg-t-2 mg-b-1">
                <p class="fonte16"><?=$valor->getDescricao();?></p>
                <div class="divider"></div>
            </div>
            <div class="box-12 mg-t-1 mg-b-2">
                <p class="fonte18 poppins-black txt-c">R$ <?=$valor->getPreco();?></p>
            </div>
            <a href="index.php?arquivo=Controlador&metodo=inserirCarrinho&id=<?=$valor->getId();?>" class="btn-100 bg-p7-electric mg-t-1 fnc-branco fonte14 bg-p1-verde-hover">Inserir no carrinho</a>
        </div>
        <?php endforeach; 
        endif;?>
    </div>
</section>
<?php require_once "public/shared/footer.php"; ?>