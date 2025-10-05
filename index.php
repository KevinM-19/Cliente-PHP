<?php
//CREAR CLIENTE
$cliente = new SoapClient('http://localhost:8080/TareaServerWebSOAP/WSOperaciones?WSDL');

//UTILIZAR METODO
$ResultadoPago = $cliente->ProcesarPago([
    "total"=>300,
    "pago"=>250
])->return;

if($ResultadoPago>=0){
    echo 'PAGO REALIZADO';
}else{
    echo 'DINERO INSUFICIENTE';
}




