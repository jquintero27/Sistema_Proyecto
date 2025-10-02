<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habilitar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-image: url('../img/escuela2.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg p-4">
                    <div class="card-header text-center bg-transparent border-0">
                        <h4 class="fw-bold">Consulta para Habilitar Estudiante</h4>
                    </div>
                    <div class="card-body">
                        <form action="Consulta_Responsables/consulta_habilitacion_estudiante.php" method="post">
                            <div class="mb-3">
                                <label for="estudiante_cedula" class="form-label">Cédula de Identidad o Escolar:</label>
                                <input type="text" class="form-control" id="estudiante_cedula" name="cedula" placeholder="Introduce la cédula de identidad o escolar" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Consultar</button>
                                 <div class="text-center mt-3">
    <a href="../interfaz_gestor_estudiantes.php">Volver</a>
</div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>