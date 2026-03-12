<?php
// Fase 1: Reconocimiento Web (Envío de cookie cruda)
setrawcookie("flag_reconocimiento", "CTF{1_Fl4G_HUG0_M4S4NZ}");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consola de Administración SSI</title>
    <style>
        body {
            background-color: #0d1117; /* Fondo general oscuro */
            color: #c9d1d9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
            margin: 0;
        }
        .container {
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 30px;
            width: 100%;
            max-width: 700px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        h2 {
            color: #58a6ff;
            border-bottom: 1px solid #30363d;
            padding-bottom: 10px;
            margin-top: 0;
            text-align: center;
        }
        form {
            margin: 20px 0;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 1.1em;
        }
        input[type="text"] {
            background-color: #0d1117;
            border: 1px solid #30363d;
            color: #58a6ff;
            padding: 12px;
            width: calc(100% - 150px);
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 1em;
            margin-right: 10px;
        }
        input[type="submit"] {
            background-color: #238636;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1em;
        }
        input[type="submit"]:hover {
            background-color: #2ea043;
        }
        
        /* === NUEVO ESTILO DE TERMINAL: LEGIBILIDAD TOTAL === */
        .terminal-container {
            margin-top: 30px;
            border-radius: 6px;
            overflow: hidden; /* Para que el borde redondeado funcione con el header */
            border: 1px solid #30363d;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .terminal-header {
            background-color: #21262d; /* Header oscuro de la terminal */
            padding: 10px 15px;
            display: flex;
            align-items: center;
        }
        .terminal-buttons {
            display: flex;
            gap: 8px;
            margin-right: 15px;
        }
        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .red { background-color: #ff5f56; }
        .yellow { background-color: #ffbd2e; }
        .green { background-color: #27c93f; }
        .terminal-title {
            color: #8b949e;
            font-size: 0.9em;
            font-family: monospace;
            flex-grow: 1;
            text-align: center;
            margin-right: 50px; /* Para centrar con los botones a la izquierda */
        }

        pre {
            background-color: #f6f8fa; /* Fondo gris muy claro - LEÍBLE */
            color: #24292e;           /* Texto oscuro - MÁXIMO CONTRASTE */
            padding: 25px;
            overflow-x: auto;
            margin: 0; /* Eliminamos márgenes para que encaje con el header */
            font-family: 'Courier New', monospace;
            font-size: 0.95em;
            line-height: 1.6;
        }
        /* === FIN DEL NUEVO ESTILO === */

        h3 {
            color: #c9d1d9;
            margin-top: 30px;
            margin-bottom: 5px;
            font-size: 1.1em;
            text-align: center;
        }
        hr {
            border: 0;
            border-top: 1px solid #30363d;
            margin: 30px 0 20px 0;
        }
        .footer {
            text-align: center;
        }
        a {
            color: #58a6ff;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🛰️ Consola de Administración SSI - MASANZ</h2>
        
        <form method="POST">
            <label>Diagnóstico de Red (Herramienta Ping):</label>
            <input type="text" name="command" placeholder="ping -c 1 127.0.0.1" autocomplete="off" required>
            <input type="submit" value="Ejecutar">
        </form>

        <?php
        if (isset($_POST['command'])) {
            $cmd = $_POST['command'];
            
            // Estructura visual de terminal mejorada
            echo "<div class='terminal-container'>";
            echo "  <div class='terminal-header'>";
            echo "    <div class='terminal-buttons'><div class='dot red'></div><div class='dot yellow'></div><div class='dot green'></div></div>";
            echo "    <div class='terminal-title'>root@ssi-machine:~</div>";
            echo "  </div>";
            
            echo "  <pre>";
            system($cmd);
            echo "  </pre>";
            echo "</div>";
        }

        if (isset($_GET['page'])) {
            // Esto permite que el diseño se mantenga al incluir plantillas
            echo "<div style='margin-top: 30px;'>";
            include($_GET['page']);
            echo "</div>";
        }
        ?>

        <hr>
        <div class="footer">
            <a href="index.php?page=templates/flag.html">⚙️ Revisar Estado del Servidor</a>
        </div>
    </div>
</body>
</html>