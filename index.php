<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Frases Motivadoras</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Barra de Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-quote"></i> Generador de Frases Motivadoras
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Inicio</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container my-5">
        <!-- Encabezado -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-4 text-center mb-3 titulo-principal">
                    <i class="bi bi-stars text-warning"></i> FRASES MOTIVADORAS
                </h1>
                <p class="lead text-center text-muted titulo-secundario">
                    Pequeñas frases, grandes pensamientos.
                </p>
            </div>
        </div>

        <!-- Botón para agregar nueva frase -->
        <div class="row mb-4">
            <div class="col-12 text-end">
                <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#modalFrase">
                    <i class="bi bi-plus-circle"></i> Nueva Frase
                </button>
            </div>
        </div>

        <!-- Mensajes de alerta -->
        <div id="alertContainer"></div>

        <!-- Filtros -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <input type="text" id="searchInput" class="form-control" placeholder="Buscar frase o autor...">
            </div>
            <div class="col-md-6">
                <select id="filterCategory" class="form-select">
                    <option value="">Todas las categorías</option>
                    <option value="General">General</option>
                    <option value="Motivación">Motivación</option>
                    <option value="Trabajo">Trabajo</option>
                    <option value="Vida">Vida</option>
                    <option value="Éxito">Éxito</option>
                    <option value="Sueños">Sueños</option>
                    <option value="Perseverancia">Perseverancia</option>
                </select>
            </div>
        </div>

        <!-- Contenedor de frases -->
        <div id="frasesContainer" class="row">
            <div class="col-12 text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Crear/Editar Frase -->
    <div class="modal fade" id="modalFrase" tabindex="-1" aria-labelledby="modalFraseLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFraseLabel">
                        <i class="bi bi-plus-circle"></i> Nueva Frase
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formFrase">
                    <div class="modal-body">
                        <input type="hidden" id="fraseId" name="id">
                        
                        <div class="mb-3">
                            <label for="frase" class="form-label">Frase <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="frase" name="frase" rows="4" 
                                      placeholder="Escribe tu frase motivadora aquí..." required 
                                      minlength="5" maxlength="500"></textarea>
                            <div class="form-text">
                                <span id="fraseCount">0</span>/500 caracteres
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label for="autor" class="form-label">Autor</label>
                            <input type="text" class="form-control" id="autor" name="autor" 
                                   placeholder="Nombre del autor (opcional)" maxlength="100">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoría</label>
                            <select class="form-select" id="categoria" name="categoria">
                                <option value="General">General</option>
                                <option value="Motivación">Motivación</option>
                                <option value="Trabajo">Trabajo</option>
                                <option value="Vida">Vida</option>
                                <option value="Éxito">Éxito</option>
                                <option value="Sueños">Sueños</option>
                                <option value="Perseverancia">Perseverancia</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación para Eliminar -->
    <div class="modal fade" id="modalDelete" tabindex="-1" aria-labelledby="modalDeleteLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalDeleteLabel">
                        <i class="bi bi-exclamation-triangle"></i> Confirmar Eliminación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas eliminar esta frase?</p>
                    <p class="text-muted fst-italic" id="fraseToDelete"></p>
                    <p class="text-danger"><strong>Esta acción no se puede deshacer.</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- JavaScript Personalizado -->
    <script src="js/main.js"></script>
</body>
</html>

