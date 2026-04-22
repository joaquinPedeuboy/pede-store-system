import './bootstrap';
import Dropzone from 'dropzone';
import Alpine from 'alpinejs';
// Inicializar SweetAlert2
import Swal from 'sweetalert2';

window.Swal = Swal;
window.Alpine = Alpine;

Alpine.start();
Dropzone.autoDiscover = false;

document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('product-images-dropzone');

    if (!el) return;

    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const dz = new Dropzone(el, {
        url: el.getAttribute('action'),
        paramName: 'file',
        maxFiles: 6,
        acceptedFiles: 'image/jpeg,image/png,image/webp',
        addRemoveLinks: true,
        uploadMultiple: false,
        parallelUploads: 1,
        maxFilesize: 5, // Tamaño máximo en MB
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json',
        },
        dictDefaultMessage: 'Arrastra tus imágenes aquí o haz clic para subir',
        dictRemoveFile: 'Eliminar',
    });
    // dz.on('addedfile', function(file) {
    //     setTimeout(() => {
    //         const removeBtn = file.previewElement.querySelector('.dz-remove');

    //         if (!removeBtn) return;

    //         removeBtn.addEventListener('click', function(e) {
    //             e.preventDefault();
    //             e.stopPropagation();

    //             Swal.fire({
    //                 title: '¿Eliminar imagen?',
    //                 text: 'Esta imagen será eliminada definitivamente.',
    //                 icon: 'warning',
    //                 showCancelButton: true,
    //                 confirmButtonText: 'Sí, eliminar',
    //                 cancelButtonText: 'Cancelar',
    //                 confirmButtonColor: '#dc2626',
    //                 cancelButtonColor: '#6b7280'
    //             }).then((result) => {

    //                 if (result.isConfirmed) {
    //                     dz.removeFile(file);
    //                 }

    //             });
    //         });
    //     }, 100);
    // });

    dz.on('success', function (file, response) {
        const errorBox = document.getElementById('image-errors');
        errorBox.textContent = '';
        errorBox.classList.add('hidden');

        file.imageId = response.id;
        dz.emit("thumbnail", file, `/storage/${response.path}`);
    });

    dz.on('error', function (file, errorMessage, xhr) {
        let message = 'Ocurrió un error al subir la imagen.';

        if (xhr && xhr.responseText) {
            try {
                const response = JSON.parse(xhr.responseText);
                message = response.message || message;
            } catch (e) {
                message = errorMessage?.message || errorMessage || message;
            }
        } else if (typeof errorMessage === 'string') {
            message = errorMessage;
        } else if (errorMessage?.message) {
            message = errorMessage.message;
        }

        const errorBox = document.getElementById('image-errors');
        errorBox.textContent = message;
        errorBox.classList.remove('hidden');

        console.error(message);
    });

    dz.on('sending', function (file, xhr, formData) {
        // Agregar el token CSRF al formulario de datos
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        console.log('Enviando archivo:', file.name);
    });

    dz.on('removedfile', function (file) {        
        if(!file.imageId) return; // Si el archivo no tiene un ID de imagen, no intentamos eliminarlo del servidor

        const product = el.getAttribute('data-product-id');
        const image = file.imageId;
        fetch(`/admin/products/${product}/images/${image}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ filename: file.name }),
        })
        .then(response => response.json())
        .then(data => {
            console.log(data.message);
        })
        .catch(error => {
            console.error('Error al eliminar el archivo:', error);
        });
    });

    // Agregar imágenes existentes a Dropzone
    const existingImages = JSON.parse(el.getAttribute('data-existing-images') || '[]');
    existingImages.forEach(img => {
        const extension = img.path.split('.').pop().toLowerCase();
        const mockFile = {
            name: img.path.split('/').pop(),
            size: 12345,
            imageId: img.id,
            // isExisting: true,
            // type: 'image/' + extension,
            // accepted: true,
            // status: 'success'
        };
        dz.displayExistingFile(mockFile, `/storage/${img.path}`);
        dz.files.push(mockFile);

        const preview = mockFile.previewElement;
        const removeLink = preview.querySelector('.dz-remove');

        if (!removeLink) {
            return;
        }

        if (img.is_main) {
            const mainLabel = document.createElement('span');
            mainLabel.className = 'dz-main-label';
            mainLabel.innerText = 'Imagen principal';
            mainLabel.style.marginLeft = '10px';
            mainLabel.style.fontWeight = '700';
            mainLabel.style.color = '#2563eb';
            removeLink.parentNode.insertBefore(mainLabel, removeLink.nextSibling);
        } else {
            const setMainBtn = document.createElement('a');
            setMainBtn.className = 'dz-set-main';
            setMainBtn.href = '#';
            setMainBtn.innerHTML = 'Marcar como principal';
            setMainBtn.style.marginLeft = '10px';
            setMainBtn.style.cursor = 'pointer';
            setMainBtn.onclick = function(e) {
                e.preventDefault();
                fetch(`/admin/products/${el.getAttribute('data-product-id')}/images/${img.id}/main`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                    },
                })
                .then(response => response.text())
                .then(data => {
                    console.log('Imagen marcada como principal');
                    window.location.reload();
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            };
            removeLink.parentNode.insertBefore(setMainBtn, removeLink.nextSibling);
        }
    });
});


