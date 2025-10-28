<?php
require_once "conexion.php";

class ModeloVenta{

    static public function mdlEditarVenta($tabla,$datos){

		$stmt=Conexion::conectar()->prepare("UPDATE $tabla SET cantidad=:cantidad,total=:total WHERE id_producto=:idproducto");
		$stmt->bindParam(":idproducto",$datos['id_producto'],PDO::PARAM_STR);
		$stmt->bindParam(":cantidad",$datos['cantidad'],PDO::PARAM_STR);
		$stmt->bindParam(":total",$datos['precio_unitario'],PDO::PARAM_STR);
		

		if($stmt->execute()){
			return "ok";
		}else{
			return "Error";
		}
		$stmt->close();
		$stmt=null;
	}
	

	static public function mdlMostrarVenta($tabla1,$tabla2,$item,$valor){
		if($item!=null){
			$stmt=Conexion::conectar()->prepare("SELECT v.id_producto,p.nombre,p.precio_unitario,v.cantidad FROM $tabla1 as v inner join $tabla2 as p
				on p.id=v.id_producto WHERE v.$item=:$item");

            $stmt->bindParam(":".$item,$valor,PDO::PARAM_STR);
			$stmt->execute();
			return $stmt->fetch();
		}else{
			$stmt=Conexion::conectar()->prepare("SELECT  v.id,v.id_producto,p.nombre,p.precio_unitario,v.cantidad,v.total FROM $tabla1 as v inner join $tabla2 as p
				on p.id=v.id_producto");
			$stmt->execute();
			return $stmt->fetchAll();
		}

		$stmt->close();
		$stmt=null;
	}


static public function mdlBorrarVenta($tabla,$datos){
			$stmt = conexion::conectar()->prepare("DELETE FROM $tabla WHERE id = :id");
			$stmt -> bindParam(":id",$datos,PDO::PARAM_STR);
			if($stmt->execute()){
				return "ok";
			}else{
				return "error";
			}
			$stmt -> close();
			$stmt = null;

		}



}