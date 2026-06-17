<?php
    require_once 'conexion.php';

    $datos = $_POST['datos'];

    switch ($datos) {
        case 'categorias':
            $stmt = $obcon->prepare('SELECT id_categoria, nombre FROM categorias');
            break;

        case 'medicamentos':
            // Traemos también el id_categoria para poder buscarlo en la tabla de categorías
            $stmt = $obcon->prepare('SELECT codigo, nombre_comercial, forma_farmaceutica, concentracion, receta, id_categoria FROM medicamentos');
            break;
        
        case 'lotes':
            // Es vital traer el 'codigo' para saber a qué medicamento pertenece cada lote
            $stmt = $obcon->prepare('SELECT num_lote, f_ingreso, f_caducidad, stock, ubi, p_compra, p_venta, estado, codigo FROM lotes');
            break;

        default:
            $stmt = $obcon->prepare('SELECT * FROM lotes');
            break;
    }

    // 3. Ejecutamos la consulta y la guardamos en una variable results
    $stmt->execute();
    $results = $stmt->get_result();

    // 4. Iteramos por cada uno de los registros del resultado y los guardamos en un array
    $res = [];
    foreach($results as $row)
        $res[] = $row;

    echo json_encode($res);