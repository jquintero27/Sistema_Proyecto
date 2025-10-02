<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login con Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        body {
            background-image: url('../startbootstrap-sb-admin-2-gh-pages/img/escuela.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background-color: rgba(255, 255, 255, 0.9);
        }
        .logo {
            max-width: 110px;
            height: auto;
            display: block;
            margin: 0 auto 20px auto;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg p-4">
                    <img src="img/Logo.png" alt="Logo de la escuela" class="logo">
                    <h2 class="text-center mb-4">Inicio de Sesión</h2>
                    <form action="login_process.php" method="post">
                        <div class="mb-3">
                            <label for="usuario" class="form-label"><b>Usuario (Email o Perfil)</b></label>
                            <input type="text" class="form-control" id="usuario" name="usuario" placeholder="ejemplo@correo.com">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label"><b>Contraseña</b></label>
                            <input type="password" class="form-control" id="usuario_clave" name="password">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        if (error === 'password_incorrecta') {
            alert('Contraseña incorrecta. Por favor, inténtelo de nuevo.');
        } else if (error === 'usuario_no_encontrado') {
            alert('Usuario no encontrado. El correo electrónico o el perfil de usuario no existen.');
        }
        if (error) {
            window.history.replaceState({}, document.title, "login.php");
        }
    </script>
</body>
</html>