<?php
require_once "conexion.php";

class ModeloProductos{

		static public function mdlEditarProductos($tabla,$datos){

		$stmt=Conexion::conectar()->prepare("UPDATE $tabla SET nombre=:nombre,foto=:foto,precio_unitario=:precio_unitario WHERE referencia=:referencia");
		$stmt->bindParam(":nombre",$datos['nombre'],PDO::PARAM_STR);
		$stmt->bindParam(":foto",$datos['ruta'],PDO::PARAM_STR);
		$stmt->bindParam(":referencia",$datos['referencia'],PDO::PARAM_STR);
		$stmt->bindParam(":precio_unitario",$datos['precio_unitario'],PDO::PARAM_STR);
		

		if($stmt->execute()){
			return "ok";
		}else{
			return "Error";
		}
		$stmt->close();
		$stmt=null;
	}



	static public function mdlMostrarProductos($tabla,$item,$valor){
		if($item!=null){
			$stmt=Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item=:$item");
			$stmt->bindParam(":".$item,$valor,PDO::PARAM_STR);
			$stmt->execute();
			return $stmt->fetch();
		}else{
			$stmt=Conexion::conectar()->prepare("SELECT * FROM $tabla");
			$stmt->execute();
			return $stmt->fetchAll();
		}

		$stmt->close();
		$stmt=null;
	}



static public function mdlIngresarProductos($tabla,$datos){

		$stmt=Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,foto,referencia,precio_unitario) VALUES(:nombre,:foto,:referencia,:precio_unitario)");

		$stmt->bindParam(":nombre",$datos['nombre'],PDO::PARAM_STR);
		$stmt->bindParam(":foto",$datos['ruta'],PDO::PARAM_STR);
		$stmt->bindParam(":referencia",$datos['referencia'],PDO::PARAM_STR);
		$stmt->bindParam(":precio_unitario",$datos['precio_unitario'],PDO::PARAM_STR);
		

		if($stmt->execute()){
			return "ok";
		}else{
			return "Error";
		}
		$stmt->close();
		$stmt=null;
	}

	static public function mdlBorrarProducto($tabla,$datos){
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