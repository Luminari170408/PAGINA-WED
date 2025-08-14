<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "sistema_usuarios";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";

if (isset($_POST['registrar'])) {
    $usuario = $_POST['usuario'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $celular = $_POST['celular'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sexo = $_POST['sexo'];
    $edad = $_POST['edad'];
    $folio = $_POST['folio'];
    $curp = $_POST['curp'];

    $sql = "INSERT INTO usuarios (usuario, nombre, email, celular, password, sexo, edad, folio, curp)
            VALUES ('$usuario', '$nombre', '$email', '$celular', '$password', '$sexo', $edad, '$folio', '$curp')";

    if ($conn->query($sql) === TRUE) {
        $mensaje = "<p class='exito'>✅ Registro exitoso. <a href='index.php'>Iniciar sesión</a></p>";
    } else {
        $mensaje = "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ff5f6d, #ffc371);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .registro-box {
            background: white;
            padding: 30px 35px;
            border-radius: 15px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.3);
            width: 350px;
            animation: fadeIn 0.8s ease-in-out;
        }
        .registro-box h2 {
            text-align: center;
            color: #ff5f6d;
            margin-bottom: 20px;
        }
        .registro-box input, 
        .registro-box select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px 0;
            border: 2px solid #ff5f6d;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }
        .registro-box input:focus,
        .registro-box select:focus {
            border-color: #ffc371;
            outline: none;
            box-shadow: 0 0 8px #ffc371;
        }
        .registro-box button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #ff5f6d, #ffc371);
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .registro-box button:hover {
            transform: scale(1.05);
        }
        .exito {
            background: #2ecc71;
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
        .error {
            background: #e74c3c;
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
        a {
            color: #ff5f6d;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            color: #ffc371;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="registro-box">
        <h2>Registro de Usuario</h2>
        <?= $mensaje ?>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <input type="text" name="celular" placeholder="Celular" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <select name="sexo" required>
                <option value="">Sexo</option>
                <option>Masculino</option>
                <option>Femenino</option>
                <option>Otro</option>
            </select>
            <input type="number" name="edad" placeholder="Edad" required>
            <input type="text" name="folio" placeholder="Folio" required>
            <input type="text" name="curp" placeholder="CURP" required>
            <button type="submit" name="registrar">Registrar</button>
        </form>
    </div>
</body>
</html>
