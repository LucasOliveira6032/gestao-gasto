<?php include("../includes/topo.php");
    include("../includes/menu.php");?>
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
                    <div class="col-12 p-0">
                        <h3 class="titulo ">controle  de  gastos públicos</h3>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 mb-2">
                <h4 class="sub-titulo">Portal de transparencia do DF</h4>
            </div>
            <div class="col-sm-12 my-3 d-flex flex-column">
                <p class="texto-principal">Aqui você terá acesso aos gastos do dinheiro público de acordo com os principais órgãos.</p>
            </div>
            <div class="col-sm-12 my-2 d-flex flex-column">
                <p class="texto-explicativo">Selecione as informações que deseja ver:</p>
                <form action="" class="">
                    <div class="form-row px-1 mb-4">
                        <div class="col-4">
                            <label for="ano-inicio" >De::</label>
                            <select name="anoinit" id="" class="form-control seletor">
                                <option value="0">Selecione</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label for="ano-inicio" >Até:</label>
                            <select name="anofim" id="" class="form-control seletor">
                                <option value="0">Selecione</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label for="ano-inicio" >Órgão:</label>
                            <select name="orgao" id="" class="form-control seletor">
                                <option value="0">Selecione</option>
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">Ver Gastos</button>
                </form>
            </div>
            <div class="col-12 mt-5">
                <h3 class="titulo-explicativo">Informações</h3>
                <p class="texto-secundario mt-3">O governo do Distrito Federal gastou o valor de XXXXX reais no ano de AAAA.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-12 mt-3 p-3 barra d-flex flex-row">
                <h4 class="texto-barra">Órgão</h4>
                <h4 class="texto-barra">Ano</h4>
                <h4 class="texto-barra">Gasto</h4>
            </div>
        </div>
        <div id="resumo">

        </div>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="titulo-explicativo">Gráficos</h3>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-12 mt-3 p-3 barra d-flex flex-row">
                <button>Barras</button>
                <button>Linhas</button>
                <button>Pizza</button>
            </div>
            <div id="viewGraficos">

            </div>
        </div>
    </div>
<?php include("../includes/rodape.php");?>