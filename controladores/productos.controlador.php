<?php


class ControladorProductos{

		static public function ctrEditarProducto(){
			if(isset($_POST['editarProducto'])){
				if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/',$_POST['editarProducto'])&&
				   preg_match('/^[a-zA-Z0-9]+$/',$_POST['editarReferencia'])){


						$ruta=$_POST['fotoActual'];
						if(isset($_FILES['editarFoto']['tmp_name'])&&!empty($_FILES['editarFoto']['tmp_name'])){

						list($ancho, $alto) = getimagesize($_FILES['editarFoto']['tmp_name']);
						$nuevoancho = 500;
						$nuevoalto = 500;

						//SE CREA EL DIRECTORIO

						$directorio = "vistas/img/productos/".$_POST['editarProducto'];
						//SE ELIMINA LA FOTO SI EXISTE

						if(!empty($_POST['fotoActual'])){
							unlink($_POST['fotoActual']);
						}else{
							mkdir($directorio,0755);
						}
						

						//SE RECORTA LA FOTO

						if($_FILES['editarFoto']['type']=="image/jpeg"){

							$aleatorio = mt_rand(100,999);
							$ruta = $directorio."/".$aleatorio.".jpg";
							$origen = imagecreatefromjpeg($_FILES['editarFoto']['tmp_name']);
							$destino = imagecreatetruecolor($nuevoancho, $nuevoalto);
							imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoancho, $nuevoalto, $ancho, $alto);
							imagejpeg($destino,$ruta);
						}
						if($_FILES['editarFoto']['type']=="image/png"){

							$aleatorio = mt_rand(100,999);
							$ruta = $directorio."/".$aleatorio.".png";
							$origen = imagecreatefrompng($_FILES['editarFoto']['tmp_name']);
							$destino = imagecreatetruecolor($nuevoancho, $nuevoalto);
							imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoancho, $nuevoalto, $ancho, $alto);
							imagepng($destino,$ruta);
						}

					}
					$tabla= "productos";
					$datos= array("nombre" => $_POST['editarProducto'],
								"referencia"=>$_POST['editarReferencia'],
								"precio_unitario"=>$_POST['editarPrecio_unitario'],
								"ruta"=>$ruta);
					$respuesta=ModeloProductos::mdlEditarProductos($tabla,$datos);
					if($respuesta=="ok"){
						echo"<script>
							Swal.fire({ 
								title: 'Exitoso!',
								text: '¡La actualización se realizo con éxito!',
								icon: 'success',
								confirmButtonText:'Ok'
								}).then((result)=>{
									if(result.value){
										window.location = 'productos';
									}
								})
						</script>";
					}
				}else{
					echo"<script>
							Swal.fire({ 
								title: 'Error!',
								text: '¡No puedes usar caraceres especiales en el campo nombre!',
								icon: 'error',
								confirmButtonText:'Ok'
								})
						</script>";
				}
			}
		
		}

		static public function ctrCrearProductos(){
			if(isset($_POST['nuevoProducto'])){
				if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/',$_POST['nuevoProducto'])&&
				   preg_match('/^[a-zA-Z0-9]+$/',$_POST['nuevoReferencia'])){

					$ruta="";
					if(isset($_FILES['nuevaFoto']['tmp_name'])){

						list($ancho,$alto) = getimagesize($_FILES['nuevaFoto']['tmp_name']);
						$nuevoancho = 500;
						$nuevoalto = 500;

						$directorio = "vistas/img/productos/".$_POST['nuevoProducto'];
						mkdir($directorio,0755);

						if($_FILES['nuevaFoto']['type']=="image/jpeg"){
							$aleatorio=mt_rand(100,999);
							$ruta = $directorio."/".$aleatorio.".jpg";
							$origen = imagecreatefromjpeg($_FILES['nuevaFoto']['tmp_name']);
							$destino = imagecreatetruecolor($nuevoancho, $nuevoalto);
							imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoancho, $nuevoalto, $ancho, $alto);
							imagejpeg($destino,$ruta);
						}
						if($_FILES['nuevaFoto']['type']=="image/png"){
							$aleatorio=mt_rand(100,999);
							$ruta = $directorio."/".$aleatorio.".png";
							$origen = imagecreatefrompng($_FILES['nuevaFoto']['tmp_name']);
							$destino = imagecreatetruecolor($nuevoancho, $nuevoalto);
							imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoancho, $nuevoalto, $ancho, $alto);
							imagepng($destino,$ruta);
						}


					}

					$tabla= "productos";
					$datos= array("nombre" => $_POST['nuevoProducto'],
								"referencia"=>$_POST['nuevoReferencia'],
								"precio_unitario"=>$_POST['nuevoPrecio_unitario'],
								"ruta"=>$ruta);
					$respuesta=ModeloProductos::mdlIngresarProductos($tabla,$datos);
					if($respuesta=="ok"){
						echo"<script>
							Swal.fire({ 
								title: 'Exitoso!',
								text: '¡La actualización se realizo con éxito!',
								icon: 'success',
								confirmButtonText:'Ok'
								}).then((result)=>{
									if(result.value){
										window.location = 'productos';
									}
								})
						</script>";
					}
				}else{
					echo"<script>
							Swal.fire({ 
								title: 'Error!',
								text: '¡No puedes usar caraceres especiales en el campo nombre!',
								icon: 'error',
								confirmButtonText:'Ok'
								})
						</script>";
				}
			}
		
		}


	static public function ctrMostrarProductos($item,$valor){
		$tabla="productos";
		$respuesta=ModeloProductos::mdlMostrarProductos($tabla,$item,$valor);
		return $respuesta;

	}

	static public function ctrBorrarProducto(){
			if(isset($_GET['idproducto'])){
				$tabla = "productos";
				$datos = $_GET['idproducto'];
				if($_GET['fotoproducto']!=""){
					unlink($_GET['fotoproducto']);
					rmdir("vistas/img/productos/".$_GET['referencia']);
				}
					$respuesta = ModeloProductos::mdlBorrarProducto($tabla,$datos);
					if($respuesta=="ok"){
						echo"<script>
							Swal.fire({ 
								title: 'Exitoso!',
								text: '¡Se ha realizado la eliminacion de forma correcta!',
								icon: 'success',
								confirmButtonText:'Ok'
								}).then((result)=>{
									if(result.value){
										window.location = 'productos';
									}
								})
						</script>";
					}
				
			}
		}	

}
