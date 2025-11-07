<?php
    #CULMINAR LA LÓGICA PARA OBTENER EL DÍA
    $dia= $_GET['cbxdia'];
    $dia_sel="";
    $hora1 = "";
    $prof1="";
    $curso1="";
    $entor1 = "";
    $ambi1= "";
    switch($dia){
        case 1:
            $dia_sel="Lunes";
            $hora1 = "1:30 - 3:45 / 4:00 - 5:30";
            $prof1 = "Luigi Victor Colque Carcausto";
            $curso1 = "BACKEND DEVELOPER WEB - TAL";
            $entor1 = "PRESENCIAL";
            $ambi1 = "Pabellon - A - Aulas - 204";
        break;
        case 2:
            $dia_sel = "Martes";
            $hora1 = "1:30 - 3:45 / 4:00 - 5:30";
            $prof1 = "Luigi Victor Colque Carcausto";
            $curso1 = "BACKEND DEVELOPER WEB - TAL";
            $entor1 = "PRESENCIAL";
            $ambi1 = "Pabellon - A - Aulas - 204";
        break;
        case 3:
            $dia_sel = "Miercoles";
            $hora1 = "4:30 - 6:00";
            $prof1 = "Josselyn Mamani Bellido";
            $curso1 = "Técnicas de la Comunicación - TEC";
            $entor1 = "VIRTUAL";
            $ambi1 = "N/A";
        break;
        case 4:
            $dia_sel="Jueves";
            $hora1 = "1:46 - 3:45 / 4:00 - 5:30";
            $prof1="Jesús Romero Villanueva";
            $curso1="BACKEND DEVELOPER WEB - TEC";
            $entor1 = "PRESENCIAL";
            $ambi1 = "PABELLON - A - Aulas - 307 - 304";
        break;
        case 5:
            $dia_sel = "Viernes";
            $hora1 = "N/A";
            $prof1 = "N/A";
            $curso1 = "N/A";
            $entor1 = "N/A";
            $ambi1 = "N/A";
        break;
    }
?>

<link rel="stylesheet" href="estilos1.css">
<h1>
    Horario: <?=$dia_sel?>
</h1>
<hr color='red'>
<table border="1">
    <tr>
        <th>Hora</th>
        <th>Docente</th>
        <th>Curso</th>
        <th>Entorno</th>
        <th>Ambiente</th>
    </tr>
    <tr>
        <td> <?=$hora1?> </td>
        <td> <?=$prof1?> </td>
        <td> <?=$curso1?> </td>
        <td> <?=$entor1?> </td>
        <td> <?=$ambi1?> </td>
    </tr>
</table>

<p>
    <a href="ejercicio1.html">
        <input type="submit" value="Volver">
    </a>
</p>

