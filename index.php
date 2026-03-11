<?php include("includes/topo.php")?>
    <?php include("includes/menu.php");?>
    <div class="container-sm">
        <div class="row px-1">
            <div class="col-sm-12 mt-5">
                <div class="row d-flex flex-row align-items-center">
                
                    <div class="col-8 data-texto">
                        <div class="dia-semana">
                            <?php echo $diaSemana; ?>
                        </div>
                        <div class="data-completa">
                            <?php echo $dataCompleta; ?>
                        </div>
                    </div>

                    <div class="col-4 text-end">
                        <img src="<?php echo PATH;?>assets/images/logogdf_1.svg" alt="Logo GDF" class="btn-logo-gdf">
                    </div>

                </div>
            </div> 
            <div class="col-sm-12 mt-2">
                <div class="row d-flex flex-row align-items-center">
                    <div class="col-8 p-0">
                        <h3 class="titulo ">controle  de  gastos públicos</h3>
                    </div>
                    <div class="col-4" >
                        <div class="tempo" >
                            <?php echo $temperatura; ?>°
                            <i class="wi <?php echo $mapaIcones[$icone]; ?>"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 mb-2">
                <h4 class="sub-titulo">Portal de transparencia do DF</h4>
            </div>
            <div class="col-sm-12 my-5 d-flex flex-column">
                <p class="texto-paragrafo">consulte, de forma transparente, os gastos públicos dos principais órgãos do Distrito Federal.</p>
                <a href="gastos" class="btn btn-primary mt-5 acesseaqui">Acesse aqui</a>
            </div>
        </div>
    </div>
<?php include("includes/rodape.php")?>
