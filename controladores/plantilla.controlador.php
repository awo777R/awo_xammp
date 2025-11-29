<?php

class ControladorPlantilla {

	// Método que incluye el archivo principal de la plantilla (la vista)
	public function ctrTraerPlantilla(){
		// La plantilla principal está en vistas/plantilla.php
		include "vistas/plantilla.php";
	}
}