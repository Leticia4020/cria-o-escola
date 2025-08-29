<?php
if($_SERVER["REQUEST_METHOD"]== "POST"){
   
   $nome=  $_POST["nome"];
   $idade= isset($_POST["idade"]) ;
   $sexo=  $_POST["sexo"];
   $data_nascimento=  $_POST["Data_de_Nascimento"];
   $cpf=  $_POST["CPF"];
   $telefone=  $_POST["Telefone"];
   $endereco=  $_POST["Endereco"];
   $sintomas=  $_POST["sintomas"];
   $inicio_sintomas=  $_POST["inicio_sintomas"];
   $doencas=  $_POST["doencas"];
   $medicamentos=  $_POST["medicamentos"];
   $alergias=  $_POST["alergias"];
  $pressao=  $_POST["pressao"];
   $temperatura=  $_POST["temperatura"];
   $cardiaca=  $_POST["cardiaca"];
   $saturacao=  $_POST["saturacao"];
   $observacao=  $_POST["observacao"];
    
   echo"<h2>Paciente cadrastado com sucesso</h2>";
    echo"Nome: " . $nome . "<br>";
    echo"Idade: " . $idade . "<br>";
    echo"Sexo : " . $sexo . "<br>";
    echo"Data de Nascimento: " . $data_nascimento . "<br>";
    echo"CPF: " . $cpf . "<br>";
    echo"Telefone: " . $telefone . "<br>";
    echo"Endereço: " . $endereco . "<br>";
    echo"Sintomas : " . $sintomas . "<br>";
    echo"Inicio dos sintomas: " . $inicio_sintomas . "<br>";
    echo"Doenças: " . $doencas . "<br>";
    echo"Medicamentos: " . $medicamentos . "<br>";
    echo"Alergias: " . $alergias . "<br>";
    echo"Pressão : " . $pressao . "<br>";
    echo"Temperatura: " . $temperatura . "<br>";
    echo"Cardiaca : " . $cardiaca . "<br>";
    echo"Saturação: " . $saturacao . "<br>";
    echo"Observação: " . $observacao . "<br>";
    echo"<h2>Dados cadastrados</h2>";
}
?>