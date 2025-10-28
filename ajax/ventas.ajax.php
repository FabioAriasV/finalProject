<?php


require_once "../controladores/venta.controlador.php";
require_once "../modelos/venta.modelos.php";
class AjaxVenta{

  /*=============================================
  EDITAR VENTA
  =============================================*/ 

  public $idVenta;

  public function ajaxEditarVenta(){

      $item = "id";
      $valor = $this->idVenta;
      $respuesta = ControladorVenta::ctrMostrarVenta($item, $valor);
      echo json_encode($respuesta);
      //$myArr = array("John", "Mary", "Peter", "Sally","highlight_file","pedro",$item,$valor);
      //$myJSON = json_encode($myArr);
      //echo 'Hola mundo';
      //echo $myJSON;
    }
  }
/*=============================================
EDITAR VENTA
=============================================*/
if(isset($_POST["idVenta"])){
  $editar = new AjaxVenta();
  $editar -> idVenta = $_POST["idVenta"];
  $editar -> ajaxEditarVenta();

}
