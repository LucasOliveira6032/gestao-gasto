<?php ob_start();

 # Este arquivo é essencial para a construção do sistema,
 # pois é nele que definimos a SESSION, banco de dados,
 # duração de conexões, area de desenvolvimento, etc...

date_default_timezone_set('America/Sao_Paulo');
define('ROOT_DIR', dirname(__FILE__) . '/');
$data = new DateTime();

$dias = ["Domingo","Segunda-feira","Terça-feira","Quarta-feira","Quinta-feira","Sexta-feira","Sábado"];
$meses = ["Janeiro","Fevereiro","Março","Abril","Maio","Junho","Julho","Agosto","Setembro","Outubro","Novembro","Dezembro"];

$diaSemana = $dias[date("w")] . ",";
$dataCompleta = date("d") . " de " . $meses[date("n")-1] . " de " . date("Y");

$cidade = "Brasilia,BR";
$apiKey = "4140746d96ddf519b02d6f58d9583227";

$url = "https://api.openweathermap.org/data/2.5/weather?q=$cidade&appid=$apiKey&units=metric&lang=pt_br";

$resposta = file_get_contents($url);
$dados = json_decode($resposta, true);

$temperatura = round($dados['main']['temp']);
$icone = $dados['weather'][0]['icon'];

# Aqui não tem if por se tratar de acesso mobile de um arquivo local !!!!!!!!!!
define("PATH", 'http://' . $_SERVER['HTTP_HOST'] . '/gestao-gasto/');


$mapaIcones = [
    "01d" => "wi-day-sunny",
    "01n" => "wi-night-clear",
    "02d" => "wi-day-cloudy",
    "02n" => "wi-night-alt-cloudy",
    "03d" => "wi-cloud",
    "04d" => "wi-cloudy",
    "09d" => "wi-showers",
    "10d" => "wi-day-rain",
    "11d" => "wi-thunderstorm",
    "11n" => "wi-thunderstorm",
    "13d" => "wi-snow",
    "50d" => "wi-fog"
];

# Usar no deploy v v v v v v v v v v v v v v 
/* $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';

define("PATH", $protocol . $_SERVER['HTTP_HOST'] . '/gestao-gasto/'); */
