<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Marketing Automatizado</title>
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css)" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="card-custom w-100 mx-3" style="max-width: 400px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-white">Crear Cuenta</h3>
            <p class="text-muted small">Únete a la plataforma de agentes</p>
        </div>

        <form action="?action=register" method="POST">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger py-2 small mb-3"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="form-floating mb-3">
                <input type="text" name="nombre" class="form-control" id="floatingName" placeholder="Nombre" required>
                <label for="floatingName">Nombre Completo</label>
            </div>
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
                <label for="floatingEmail">Correo Electrónico</label>
            </div>
            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword">Contraseña</label>
            </div>

            <button class="btn btn-primary-custom w-100 py-3 mb-3" type="submit">Registrarse</button>
            
            <div class="text-center">
                <p class="small text-muted mb-1">¿Ya tienes cuenta?</p>
                <a href="?action=login" class="fw-bold text-decoration-none">Inicia Sesión aquí</a>
            </div>
        </form>
    </div>

</body>
</html>
