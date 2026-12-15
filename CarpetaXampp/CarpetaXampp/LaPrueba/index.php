<!DOCTYPE html><!--en toda pag web se deben poner metadatos -->
<html lang="es"> <!--Esta etiqueta se despliega y se muestra toda la info de la pag web-->

<Head> <!--Encabezado -->

<meta charset "UTF-8"> <!-- identificar el estilo de escritura-->

<meta name=" descripcion" content="prueba de implementacion de graficos"> <!--descripcion -->
<meta name=" " content="Carlos Garcia Miguel "> <!--nombre de quien lo escribio -->
<meta name=" keywords" content="a,b,c,d,e,f,g,h,i,j,k,m,n,ñ,o,p,q,r,s,c,v,w,x,y,z"> <!--Todas las palabras o fraces claves con las que pueda buscar la pag web, separasas por comas -->

<link rel="shortcut icon" type="image/x-icon" href="Estilos/favicon.ico"> <!--incorporar imagen del favicon-->

<link rel="stylesheet" href="Estilos/menu_estilos.css?v=11"> <!--aqui esta todo el estilo-->

<h1>Prueba de implementacion de tablas</h1>

</head>

</html> <!--aqui termina donde se pueden incorporar acentos-->

<?php

$conexion = new mysqli("localhost", "root", "", "datos");//conexion con la BD

if ($conexion->connect_error) {
	
    die("BD:Conexión fallida: " . $conexion->connect_error);//mensaje error
	
							  }
							  
echo "BD:Conexión exitosa. </br>";//mensaje exito

?>


<?php

//este archivo es el primero que lee en todo navegador
//toda pag web la tiene
//el nombre es index.php si o si

//aqui se leen las varibles
//crear las variables con el mismo nombre que las get o post
// el punto sin espacio indicaa concatenar

include("Menu.php");//el menu



?>

<?php

include("Grafica/Grafica.php");//la grafica que ubique aparte

?>