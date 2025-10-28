<?php


class ControladorVenta{

	static public function ctrEditarVenta(){
			if(isset($_POST['editarVenta'])){
				if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/',$_POST['editarNombre'])){

					$tabla= "venta";
					$datos= array("id_producto" => $_POST['editarVenta'],
								"precio_unitario"=>$_POST['editarPrecio_unitario']*$_POST['editarCantidad'],
   							    "cantidad"=>$_POST['editarCantidad']);
					$respuesta=ModeloVenta::mdlEditarVenta($tabla,$datos);
					if($respuesta=="ok"){
						echo"<script>
							Swal.fire({ 
								title: 'Exitoso!',
								text: '¡Compra realizada exitosamente, Disfruta tu café!',
								icon: 'success',
								confirmButtonText:'Ok'
								}).then((result)=>{
									if(result.value){
										window.location = 'crearventa';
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


   
   static public function ctrMostrarVenta($item,$valor){
		$tabla1="venta";
		$tabla2="productos";
		$respuesta=ModeloVenta::mdlMostrarVenta($tabla1,$tabla2,$item,$valor);
		return $respuesta;

	}

	static public function ctrBorrarVenta(){
			if(isset($_GET['idventa'])){
				$tabla = "venta";
				$datos = $_GET['idventa'];
				
					$respuesta = ModeloVenta::mdlBorrarVenta($tabla,$datos);
					if($respuesta=="ok"){
						echo"<script>
							Swal.fire({ 
								title: 'Exitoso!',
								text: '¡Se ha realizado la eliminacion de forma correcta!',
								icon: 'success',
								confirmButtonText:'Ok'
								}).then((result)=>{
									if(result.value){
										window.location = 'crearventa';
									}
								})
						</script>";
					}
				
			}
		}	


}