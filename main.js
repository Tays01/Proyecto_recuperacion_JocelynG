/**
 * JavaScript principal para Generador de Frases Motivadoras
 * Maneja todas las operaciones CRUD y la interactividad
 */

// Variables globales
let frases = [];
let fraseToDeleteId = null;
let isEditMode = false;

// Inicialización cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    cargarFrases();
    inicializarEventos();
    inicializarValidaciones();
});

/**
 * Carga todas las frases desde la API
 */
function cargarFrases() {
    fetch('api/get_frases.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                frases = data.data;
                mostrarFrases(frases);
            } else {
                mostrarAlerta('danger', 'Error al cargar las frases: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('danger', 'Error de conexión. Por favor, verifica que el servidor esté funcionando.');
        });
}

/**
 * Muestra las frases en el contenedor
 */
function mostrarFrases(frasesArray) {
    const container = document.getElementById('frasesContainer');
    
    if (frasesArray.length === 0) {
        container.innerHTML = `
            <div class="col-12">
                <div class="no-frases">
                    <i class="bi bi-inbox"></i>
                    <h3>No hay frases disponibles</h3>
                    <p>Crea tu primera frase motivadora haciendo clic en el botón "Nueva Frase"</p>
                </div>
            </div>
        `;
        return;
    }
    
    container.innerHTML = frasesArray.map(frase => crearCardFrase(frase)).join('');
}

/**
 * Crea el HTML de una tarjeta de frase
 */
function crearCardFrase(frase) {
    const fecha = new Date(frase.fecha_creacion).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    return `
        <div class="col-md-6 col-lg-4">
            <div class="frase-card">
                <div class="frase-text">"${escapeHtml(frase.frase)}"</div>
                <div class="frase-author">
                    <i class="bi bi-person"></i> ${escapeHtml(frase.autor)}
                </div>
                <div class="frase-category">
                    <i class="bi bi-tag"></i> ${escapeHtml(frase.categoria)}
                </div>
                <div class="frase-date">
                    <i class="bi bi-calendar"></i> ${fecha}
                </div>
                <div class="frase-actions">
                    <button class="btn btn-sm btn-primary btn-action" onclick="editarFrase(${frase.id})">
                        <i class="bi bi-pencil"></i> Editar
                    </button>
                    <button class="btn btn-sm btn-danger btn-action" onclick="confirmarEliminar(${frase.id}, '${escapeHtml(frase.frase)}')">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </div>
            </div>
        </div>
    `;
}

/**
 * Inicializa los eventos del formulario y otros elementos
 */
function inicializarEventos() {
    // Evento del formulario
    document.getElementById('formFrase').addEventListener('submit', function(e) {
        e.preventDefault();
        guardarFrase();
    });
    
    // Evento de búsqueda
    document.getElementById('searchInput').addEventListener('input', function() {
        filtrarFrases();
    });
    
    // Evento de filtro por categoría
    document.getElementById('filterCategory').addEventListener('change', function() {
        filtrarFrases();
    });
    
    // Evento de confirmación de eliminación
    document.getElementById('confirmDelete').addEventListener('click', function() {
        eliminarFrase();
    });
    
    // Limpiar formulario al cerrar el modal
    const modalFrase = document.getElementById('modalFrase');
    modalFrase.addEventListener('hidden.bs.modal', function() {
        limpiarFormulario();
    });
    
    // Contador de caracteres
    document.getElementById('frase').addEventListener('input', function() {
        const count = this.value.length;
        document.getElementById('fraseCount').textContent = count;
    });
}

/**
 * Inicializa las validaciones del formulario
 */
function inicializarValidaciones() {
    const form = document.getElementById('formFrase');
    const inputs = form.querySelectorAll('input, textarea, select');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validarCampo(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                validarCampo(this);
            }
        });
    });
}

/**
 * Valida un campo del formulario
 */
function validarCampo(campo) {
    const valor = campo.value.trim();
    let esValido = true;
    let mensaje = '';
    
    // Remover clases previas
    campo.classList.remove('is-valid', 'is-invalid');
    
    if (campo.id === 'frase') {
        if (valor.length < 5) {
            esValido = false;
            mensaje = 'La frase debe tener al menos 5 caracteres';
        } else if (valor.length > 500) {
            esValido = false;
            mensaje = 'La frase no puede exceder 500 caracteres';
        }
    } else if (campo.id === 'autor' && valor.length > 100) {
        esValido = false;
        mensaje = 'El nombre del autor no puede exceder 100 caracteres';
    }
    
    if (esValido) {
        campo.classList.add('is-valid');
    } else {
        campo.classList.add('is-invalid');
        campo.nextElementSibling.textContent = mensaje;
    }
    
    return esValido;
}

/**
 * Valida todo el formulario
 */
function validarFormulario() {
    const form = document.getElementById('formFrase');
    const frase = document.getElementById('frase');
    const autor = document.getElementById('autor');
    
    let esValido = true;
    
    if (!validarCampo(frase)) {
        esValido = false;
    }
    
    if (autor.value.trim() && !validarCampo(autor)) {
        esValido = false;
    }
    
    return esValido;
}

/**
 * Guarda una frase (crear o actualizar)
 */
function guardarFrase() {
    if (!validarFormulario()) {
        mostrarAlerta('warning', 'Por favor, corrige los errores en el formulario');
        return;
    }
    
    const formData = new FormData(document.getElementById('formFrase'));
    const id = document.getElementById('fraseId').value;
    const url = id ? 'api/update_frase.php' : 'api/create_frase.php';
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarAlerta('success', data.message);
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalFrase'));
            modal.hide();
            cargarFrases();
        } else {
            mostrarAlerta('danger', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('danger', 'Error al guardar la frase. Por favor, intente nuevamente.');
    });
}

/**
 * Edita una frase existente
 */
function editarFrase(id) {
    const frase = frases.find(f => f.id == id);
    if (!frase) {
        mostrarAlerta('danger', 'Frase no encontrada');
        return;
    }
    
    isEditMode = true;
    document.getElementById('fraseId').value = frase.id;
    document.getElementById('frase').value = frase.frase;
    document.getElementById('autor').value = frase.autor;
    document.getElementById('categoria').value = frase.categoria;
    document.getElementById('fraseCount').textContent = frase.frase.length;
    document.getElementById('modalFraseLabel').innerHTML = '<i class="bi bi-pencil"></i> Editar Frase';
    
    // Validar campos
    validarCampo(document.getElementById('frase'));
    if (frase.autor) {
        validarCampo(document.getElementById('autor'));
    }
    
    const modal = new bootstrap.Modal(document.getElementById('modalFrase'));
    modal.show();
}

/**
 * Confirma la eliminación de una frase
 */
function confirmarEliminar(id, fraseTexto) {
    fraseToDeleteId = id;
    document.getElementById('fraseToDelete').textContent = '"' + fraseTexto + '"';
    const modal = new bootstrap.Modal(document.getElementById('modalDelete'));
    modal.show();
}

/**
 * Elimina una frase
 */
function eliminarFrase() {
    if (!fraseToDeleteId) return;
    
    const formData = new FormData();
    formData.append('id', fraseToDeleteId);
    
    fetch('api/delete_frase.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarAlerta('success', data.message);
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalDelete'));
            modal.hide();
            cargarFrases();
        } else {
            mostrarAlerta('danger', data.message);
        }
        fraseToDeleteId = null;
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('danger', 'Error al eliminar la frase. Por favor, intente nuevamente.');
        fraseToDeleteId = null;
    });
}

/**
 * Filtra las frases según búsqueda y categoría
 */
function filtrarFrases() {
    const busqueda = document.getElementById('searchInput').value.toLowerCase();
    const categoria = document.getElementById('filterCategory').value;
    
    let frasesFiltradas = frases;
    
    // Filtrar por categoría
    if (categoria) {
        frasesFiltradas = frasesFiltradas.filter(f => f.categoria === categoria);
    }
    
    // Filtrar por búsqueda
    if (busqueda) {
        frasesFiltradas = frasesFiltradas.filter(f => 
            f.frase.toLowerCase().includes(busqueda) ||
            f.autor.toLowerCase().includes(busqueda)
        );
    }
    
    mostrarFrases(frasesFiltradas);
}

/**
 * Limpia el formulario
 */
function limpiarFormulario() {
    document.getElementById('formFrase').reset();
    document.getElementById('fraseId').value = '';
    document.getElementById('fraseCount').textContent = '0';
    document.getElementById('modalFraseLabel').innerHTML = '<i class="bi bi-plus-circle"></i> Nueva Frase';
    
    // Remover clases de validación
    const inputs = document.querySelectorAll('#formFrase input, #formFrase textarea, #formFrase select');
    inputs.forEach(input => {
        input.classList.remove('is-valid', 'is-invalid');
    });
    
    isEditMode = false;
}

/**
 * Muestra una alerta al usuario
 */
function mostrarAlerta(tipo, mensaje) {
    const container = document.getElementById('alertContainer');
    const alertId = 'alert-' + Date.now();
    
    const alertHTML = `
        <div id="${alertId}" class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            <i class="bi bi-${tipo === 'success' ? 'check-circle' : tipo === 'danger' ? 'exclamation-triangle' : 'info-circle'}"></i>
            ${escapeHtml(mensaje)}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    container.innerHTML = alertHTML;
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        const alert = document.getElementById(alertId);
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
}

/**
 * Escapa HTML para prevenir XSS
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

