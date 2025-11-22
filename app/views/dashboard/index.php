<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css)" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark navbar-custom">
        <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="#">Dashboard</a>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <small class="d-block text-muted" style="font-size: 0.7rem;">USUARIO</small>
                    <span class="text-white"><?php echo $_SESSION['user_name']; ?></span>
                </div>
                <a href="?action=logout" class="btn btn-outline-custom btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card-custom h-100">
                    <h5 class="text-white mb-3">Estado del Sistema</h5>
                    <div class="d-flex align-items-center gap-2 text-success mb-2">
                        <span style="width: 8px; height: 8px; background: currentColor; border-radius: 50%;"></span>
                        <small>Base de Datos Conectada</small>
                    </div>
                    <div class="d-flex align-items-center gap-2 text-muted">
                        <span style="width: 8px; height: 8px; background: currentColor; border-radius: 50%;"></span>
                        <small>Motor de IA (Inactivo)</small>
                    </div>
                </div>
            </div>

            <div class="col-md-8 mb-4">
                <div class="card-custom">
                    <h3 class="text-white mb-4">Panel de Control</h3>
                    <div class="p-4 rounded-3" style="background: rgba(0,0,0,0.2); border: 1px dashed var(--border);">
                        <div class="text-center py-5">
                            <h1 class="display-6 text-muted mb-3">🚀</h1>
                            <h5 class="text-white">Listo para despegar</h5>
                            <p class="text-muted">El módulo de agentes inteligentes se habilitará en la próxima actualización.</p>
                            <button class="btn btn-primary-custom mt-3" disabled>Crear Nuevo Agente</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>