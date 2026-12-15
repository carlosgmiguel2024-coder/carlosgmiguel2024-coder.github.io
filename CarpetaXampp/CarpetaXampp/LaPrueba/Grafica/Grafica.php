<!DOCTYPE html>
<html lang="es">

<?php

$a = "Grafica conectado <br>";//mensaje exito
echo $a;//despliegue del maensaje

?>

<?php

// Conexión con PDO (ajusta credenciales y base de datos)
$pdo = new PDO("mysql:host=localhost;dbname=datos;charset=utf8", "root", "");

$stmt = $pdo->query("SELECT Nombre, Cantidad, Valor FROM datos");//comando SQL
$filas = $stmt->fetchAll(PDO::FETCH_ASSOC);//almanacenamos datos

// Extraemos etiquetas (texto) y valores (números)
$etiquetas = array_column($filas, 'Nombre');
$Cantidad = array_map('floatval', array_column($filas, 'Cantidad'));
$Valor = array_map('floatval', array_column($filas, 'Valor'));

/*
$etiquetas = ["a", "b", "c", "d"];
$valores = [5000, 1500, 8000, 5102];
*/

?>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráficas</title>
	
    <!-- Importar chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>

</head>

<body>

    <h1>Gráfica creada con PHP</h1><!--titulo de grafica-->
	
    <canvas id="grafica"></canvas>
	
    <script type="text/javascript">
	
        // Obtener una referencia al elemento canvas del DOM
        const $grafica = document.querySelector("#grafica");
		
        // Pasaamos las etiquetas desde PHP
        const etiquetas = <?php echo json_encode($etiquetas)?>;
		
        // Podemos tener varios conjuntos de datos agregando constantes
        const Almacenados = {
			
            label: "Almacenados",//Nombre que representa
			
            // Pasar los datos igualmente desde PHP
            data: <?php echo json_encode($Cantidad) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.5)', // Color de fondo
            borderColor: 'rgba(54, 162, 235, 1)', // Color del borde
            borderWidth: 1, // Ancho del borde
			
							};
		
		const Valor = {
			
            label: "Valor",//Nombre que representa
			
            // Pasar los datos igualmente desde PHP
            data: <?php echo json_encode($Valor) ?>,
            backgroundColor: 'rgba(255, 215, o, 0.5)', // Color de fondo
            borderColor: 'rgba(255, 215, 0, 1)', // Color del borde
            borderWidth: 1, // Ancho del borde
			
					  };
		
        new Chart($grafica, 
		{
			
            type: 'bar', // Tipo de gráfica line(lineas),pie(circular),bar(barras)
			
            data: 
			{
				
                labels: etiquetas,
				
                datasets: [//aqui van todos los conjuntos de datos o datasets(const)
				
                    Almacenados,
					Valor,
                    
					
						  ]
						  
            },
			
            options: 
			{
				
                scales: 
				{
					
                    yAxes: 
					[
					
					{
						
                        ticks: 
						{
							
                            beginAtZero: true
							
                        }
						
                    }
					
					],
					
                },
				
            }
			
        }
		
				 );
		
    </script>
	
</body>

</html>