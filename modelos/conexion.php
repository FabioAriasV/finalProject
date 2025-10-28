<?php

class conexion{
	static public function conectar(){

		$link=new PDO("mysql:host=localhost;dbname=bdvirtual","root","");
		$link->exec("set names utp8");
		return $link;

	} 



}