<?php ob_start();

 # Este arquivo é essencial para a construção do sistema,
 # pois é nele que definimos a SESSION, banco de dados,
 # duração de conexões, area de desenvolvimento, etc...

date_default_timezone_set('America/Sao_Paulo');
define('ROOT_DIR', dirname(__FILE__) . '/');

# Aqui não tem if por se tratar de acesso mobile de um arquivo local !!!!!!!!!!
define("PATH", 'http://' . $_SERVER['HTTP_HOST'] . '/gestao-gasto/');


# Usar no deploy v v v v v v v v v v v v v v 
/* $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';

define("PATH", $protocol . $_SERVER['HTTP_HOST'] . '/gestao-gasto/'); */
