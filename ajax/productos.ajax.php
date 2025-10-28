<?php


require_once "../controladores/productos.controlador.php";
require_once "../modelos/productos.modelos.php";
class AjaxProducto{

  /*=============================================
  EDITAR PRODUCTO
  =============================================*/ 

  public $idProducto;

  public function ajaxEditarProducto(){

      $item = "id";
      $valor = $this->idProducto;
      $respuesta = ControladorProductos::ctrMostrarProductos($item, $valor);
      echo json_encode($respuesta);
      //$myArr = array("John", "Mary", "Peter", "Sally","highlight_file","pedro",$item,$valor);
      //$myJSON = json_encode($myArr);
      //echo 'Hola mundo';
      //echo $myJSON;
  }
}

/*=============================================
EDITAR PRODUCTO
=============================================*/
if(isset($_POST["idProducto"])){
  $editar = new AjaxProducto();
  $editar -> idProducto = $_POST["idProducto"];
  $editar -> ajaxEditarProducto();

}
