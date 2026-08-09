
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú ppal</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<link rel="stylesheet" href="https://www.w3schools.com/lib/w3.css">
    
</head>

<?php 
	session_name("amalatam");
	session_start();

	if(isset($_GET['u']))
		{
		//$usuario = base64_decode($_GET['u']);	
		$nom_usuario = $_SESSION['username'];
		}
	else
		{
//		die("Debe iniciar sesión");	
		}

	if(isset($_GET['neg'])) $negocio = $_GET['neg'];


    //exit;

?>

<body>

<?php 

	if(isset($_GET['u'])) $mail = $_GET['u'];

	if(isset($_GET['o'])) $oferta = $_GET['o'];

    //$usuario = base64_decode( $mail );
	//$usuario = base64_decode($_SESSION['usuario64']);
	$usuario = base64_decode( $_GET['u']);

	include("../../../../conexion_tulocreas.php");

	$result = mysql_query("SELECT nom_usuario FROM ingacico_tulocreas.acceso WHERE usuario = '$usuario' ;", $enlace);
	if(!$result) die(mysql_error());
	if(mysql_num_rows($result) > 0)
		{
		//$nom_usuario = mysql_result($result, 0, 'nom_usuario') ;			
		}

        echo "Cliente: ". $nom_usuario . " / mail: xxx ".$usuario;

?>

<div class="top-bar">
    
    <div class="hamburger-menu" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <div id="user-info">
        <span id="nombre-usuario"><?php echo "Cliente: ". $nom_usuario ;?></span>
        <span id="mail-usuario"><?php echo "mail: ".$usuario;?> </span>

        <input type="hidden" id="email" value="<?php echo $usuario; ?>">
        <input type="hidden" id="oferta" value="<?php echo $oferta; ?>">
    </div>

    <!-- Contenido del Menú -->
    <nav class="nav-menu" id="nav-menu">
        <ul>

            <li><a href="javascript:void(0)" onclick="Show_login()">Ingresar</a></li>
            <li><a href="https://www.tulocreas.com/android/ventas/tienda1/index.php?neg=38&u=ZHVrZW5ldDVAaG90bWFpbC5jb20=">Juegos y Eventos</a></li>
            <li><a href="https://amalatam.com/">Ir al Market Place amaLatam</a></li>
            <li><a href="https://www.tulocreas.com/android/arduino/grafica4/grafica_6.html">Tablero de Control R.</a></li>
            <li><a href="javascript:void(0)" onclick="logout()">Salir</a></li>

        </ul>
    </nav>

</div>

<!-- Fondo oscuro (opcional, para mejorar UX) -->
<div class="overlay" id="overlay"></div>


    <div id="contenedor">


        <!-- Barra lateral -->
        <div class="menu-sidebar" id="sidebar">

            <button id="cerrar-menu" class="cerrar-menu">cerrar</button>
    
            <h2>opciones</h2>
            
                <div class="sidebar-item">
                    <a href="index_2.html" onclick="hideSidebar()">
                        <img src="option1.jpg" alt="Opción 1">
                    </a>
                    <p>Opción 1</p>
                </div>
    
    
            </div>
        </div>
    
        <div id="contenido">

            <!-- Contenido principal -->

            
            <!-- Banner superior -->
            <div class="carousel-banner">
                <div class="carousel-slide">
                    <img src="imagenes/baner1.jpg" alt="Imagen 1">
                </div>
                <div class="carousel-slide">
                    <img src="amalatam_v3.jpg" alt="Imagen 2">
                </div>
            </div>

            <!-- opciones menu pantalla ppal -->
            <div class="menu" id="menu">

            <!-- opciones menu pantalla ppal 
            
                <div class="food-item" id="1" data-product-id="1">
                    <img src="imagenes/huevos.jpg" alt="Comida 1">
                    <p>huevos caseritos</p>
                </div>

                <div class="food-item" id="producto1">
                    <a href="index_2.html">
                        <img src="imagenes/tamal.jpg" alt="Comida 1">
                    </a>
                    <p>Tamales</p>
                </div>
            
            -->

            </div>

        </div>
    </div>
      

    <script src="script.js"></script>

    <div class="banner">
        <div class="order-status">Pedido en progreso</div>

            <!-- Aquí se mostrarán los productos seleccionados js 

            <div id="tot_pedido" class="order-summary">
                <div id="prod_selecc" class="selected-items">Productos seleccionados: 0</div>
                <div class="order-value">Total: $0.00</div>
            </div>
            -->

            <div id="pedidoDiv">
                 <!-- Aquí se mostrarán los productos seleccionados js -->
            </div>


            <button id="cancelar-orden" class="btn-add">Cancelar Orden</button>


            <!-- Otras partes de tu página -->
            <button class="btn-pay" onclick="mostrarDetallesOrden()">Ver detalles de la orden</button>


<!-- Botón con JavaScript -->
<button class="btn-payqr" id="btn_pagar">paga con QR</button>

<!-- Script JavaScript para abrir una nueva ventana -->
<script>
    document.getElementById("btn_pagar").addEventListener("click", function() {
        window.open("info_pago-qr.php?id_neg=<?php echo $negocio;?>", "_blank");
    });


    <!-- Show Login Form-->
		function Show_login(){
			$("#div_login").slideToggle(500);
		}
		function Ingresar(){
			if($('#usuario').val() == ""){
				alert('Por favor digite un usuario valido');
				return;
			}
			
			$('#p_btn_ingreso').hide();
			$('#p_wait_ingreso').show();

			$.ajax({
				method: "POST",
				url: "login/reingreso.php",
				data: {usuario: $('#usuario').val(), p: $('#p').val()}
			}).done(function(rpt){
				if(rpt.substr(0, 5) == "Error"){
					alert( rpt );
					return;
				}

				if(rpt.substr(0, 9) == "no valido"){
					alert( "Usuario o contraseña no validos." );
					return;
				}				

				location.reload();
                window.location.href = "https://www.tulocreas.com/android/ventas/tienda1/index.php?neg=<?php echo $negocio;?>&u=Y29uc3VsdGluZ3NvZnQuZ2VyZW50ZUBnbWFpbC5jb20=";

				$("#div_login").slideToggle(500);
				$('#p_btn_ingreso').show();
				$('#p_wait_ingreso').hide();

				var resp = rpt.split("|");

				$("#li_user").html( '<a href="javascript:void(0)" onclick="Show_logout()">'+resp[0]+'</a>' );
				$("#txt_u").val( resp[1] );
				$("#txt_p").val( resp[2] );
				
				$('#usuario').val('');
				$('#p').val('');
			});
		}

		<!-- Show Logout-->
		function Show_logout(){
			$("#div_logout").slideToggle(500);
		}

		function logout(){
			$.ajax({
				method: "POST",
				url: "login/cerrar_sesion.php",
				data: {usuario: $('#usuario').val()}
			}).done(function(rpt){

				if(rpt.substr(0, 5) == "Error"){
					alert( rpt );
					return;
				}

				//$("#div_logout").slideToggle(500);
			
				$("#li_user").html( '<a href="javascript:void(0)" onclick="Show_login()">Ingresar</a>' );
				$("#txt_u").val( "" );
				$("#txt_p").val( "" );

                window.location.href = "https://www.tulocreas.com/android/ventas/tienda1/index.php?neg=11";
				//location.reload('https://www.tulocreas.com/android/ventas/tienda1/index.php?neg=11');

			});
		}

</script>


            

            <button class="btn-pay" id="enviarOrden">Confirmar Orden</button>

            <input type="hidden" id="txt_neg" name="txt_neg" value="<?php echo $negocio;?>" >

        </div>

    </div>

<!-- Agrega un contenedor para el mensaje emergente -->
<div id="mensaje-emergente" class="hidden">
    <p id="mensaje-texto">La orden se ha cancelado con éxito. ¡Esperamos verte de nuevo pronto!</p>
</div>
        

<!-- Contenedor para mostrar los detalles de la orden (inicialmente oculto) -->

<!-- Contenedor de detalles de la orden (inicialmente oculto) -->
<div id="detalles-orden" class="modal">
    <div class="modal-contenido">
        <span class="cerrar" onclick="cerrarDetallesOrden()">&times;</span>
        <!-- Tabla para mostrar los detalles de la orden -->
        <h2>Detalles de la Orden</h2>
        <table class="orden-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody id="detalles-orden-body">
                <!-- Aquí se generan dinámicamente las filas de la tabla con JavaScript -->
            </tbody>
        </table>
        
        <p>Total: <span id="total-orden">0.00</span></p>

    </div>
</div>

<div id="div_login" class="w3-card-4" style="position:absolute;width:300px!important;top:40px;right:10px;background-color:white;display:none">
		<div class="w3-container w3-teal">
		  <h2>Ingreso</h2>
		</div>
		<form class="w3-container" >
			<p>      
			<label class="w3-label w3-text-teal"><b>Usuario</b></label>
			<input class="w3-input w3-border w3-sand" name="usuario" id="usuario" type="text"></p>

			<p>      
			<label class="w3-label w3-text-teal"><b>Contraseña</b></label>
			<input class="w3-input w3-border w3-sand" name="p" id="p" type="password"></p>

			<p id="p_btn_ingreso">
				<button class="w3-btn w3-teal" onclick="Ingresar();event.preventDefault();">Ingresar</button>
				<div class="g-signin2" data-onsuccess="onSignIn" data-theme="dark" style="margin-left:40%"></div>	
			</p>
			<p id="p_wait_ingreso" style="display:none">
				<img src="images/loading.gif" >
			</p>
			
		</form>
	</div>

	<div id="div_logout" class="w3-card-4" style="position:absolute;width:200px!important;top:40px;right:10px;background-color:white;display:none">
		<div class="w3-container w3-teal" style="cursor:pointer">
			<h5 onclick="logout()" style="">Cerrar sesión</h5>
		</div>
	</div>

    <!-- Modal de Respuesta 
    <div id="modalRespuesta" class="modal-overlay hidden">
    <div class="modal-content">
        <div class="modal-header">
        <h3 id="modalTitle">Resultado</h3>
        <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
        <div id="modalIcon" class="modal-icon success">
            <!-- ✅ o ❌ -->
    <!-- Modal de Respuesta 

        </div>
        <p id="modalMessage">Aquí va el mensaje.</p>
        </div>
        <div class="modal-footer">
        <button id="modalCloseBtn" class="btn primary full-width">Cerrar</button>
        </div>
    </div>
    </div>
    -->
</body>
</html>
