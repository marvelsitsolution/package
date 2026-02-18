import Vapor from 'laravel-vapor';
import Choices from "choices.js";
import flatpickr from "flatpickr";
import Swal from 'sweetalert2';
import './code-editor.js';

window.livewireVersion = window.Livewire !== undefined && window.Livewire.dispatch === undefined ? 2 : 3;

window.Vapor = Vapor;

window.flatpickr = flatpickr;
window.Choices = Choices;
window.Swal = Swal;
var coreInit = () => {
    window.flatpickr('.date-picker', {
        enableTime: false,
        allowHTML: false,
        disableMobile: true
    });

    if (window.Livewire === undefined) {
        return;
    }

    window.Livewire.on('clearFileInputs', () => {
        document.querySelectorAll('[type=file]').forEach((element) => element.value = '')
    });


    window.Livewire.on('autoFocus', (id) => {
        document.getElementById(id).focus();
        document.getElementById(id).select();
    });
};

if (livewireVersion === 3) {
    document.addEventListener("livewire:init", () => {
        coreInit();
        window.Livewire.on('showMessage', (data) => {
            window.Swal.fire({
                title: data[0] == 'success' ? 'Great!' : 'Error!',
                text: data[1],
                icon: data[0]
            });
        });

        window.Livewire.on('cloneResource', function (data) {
            let id = data[0];
            let resource = data[1];
            window.Swal.fire({
                title: "Are you sure you want to clone this " + resource + "?",
                text: "The resource would be replicated with same properties and would be available to change immediately!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Yes Clone!',
            }).then(result => {
                if (result.isConfirmed) {
                    window.Livewire.dispatch('clone', {id: id});
                }
            });
        });

        window.Livewire.on('deleteMediaResource', function (data) {
            let field = data[0];
            let resource = data[1];

            window.Swal.fire({
                title: "Are you sure you want to delete this media " + field + " of " + resource + "?",
                text: "The data will be permanently removed from our servers forever. This action cannot be undone!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Yes Delete!',
            }).then(result => {
                if (result.isConfirmed) {
                    window.Livewire.dispatch('deleteMedia', {field: field, resource: resource});
                }
            });
        });

        window.Livewire.on('deleteResource', function (data) {
            let url = data[0];
            let resource = data[1];

            window.Swal.fire({
                title: "Are you sure you want to delete this " + resource + "?",
                text: "The data will be permanently removed from our servers forever. This action cannot be undone!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Yes Delete!',
            }).then(result => {
                if (result.isConfirmed) {
                    axios.post(url, {_method: 'delete'})
                        .then(function (response) {
                            window.Swal.fire({
                                title: "Success!",
                                text: "The " + resource + " has been removed.",
                                icon: "success",
                                timer: 1000,
                            });
                            window.Livewire.dispatch('resourceDeleted');
                        })
                        .catch((error) => {
                            window.Swal.fire({
                                title: "Error!",
                                text: error?.response?.data?.message ?? "Couldn't delete the " + resource + ".",
                                icon: "error",
                                timer: 3000,
                            })
                        });
                }
            });
        });
    });
} else {
    document.addEventListener('DOMContentLoaded', () => {
        coreInit();
        window.Livewire.on('showMessage', (type, message) => {
            window.Swal.fire({
                title: type === 'success' ? 'Great!' : 'Error!',
                text: message,
                icon: type
            });
        });

        window.Livewire.on('cloneResource', function (id, resource) {
            window.Swal.fire({
                title: "Are you sure you want to clone this " + resource + "?",
                text: "The resource would be replicated with same properties and would be available to change immediately!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Yes Clone!',
            }).then(result => {
                if (result.isConfirmed) {
                    window.Livewire.emit('clone', id);
                }
            });
        });

        window.Livewire.on('deleteMediaResource', function (field, resource) {
            window.Swal.fire({
                title: "Are you sure you want to delete this media " + field + " of " + resource + "?",
                text: "The data will be permanently removed from our servers forever. This action cannot be undone!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Yes Delete!',
            }).then(result => {
                if (result.isConfirmed) {
                    window.Livewire.emit('deleteMedia', field, resource);
                }
            });
        });

        window.Livewire.on('deleteResource', function (url, resource) {
            window.Swal.fire({
                title: "Are you sure you want to delete this " + resource + "?",
                text: "The data will be permanently removed from our servers forever. This action cannot be undone!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: 'Yes Delete!',
            }).then(result => {
                if (result.isConfirmed) {
                    axios.post(url, {_method: 'delete'})
                        .then(function (response) {
                            window.Swal.fire({
                                title: "Success!",
                                text: "The " + resource + " has been removed.",
                                icon: "success",
                                timer: 1000,
                            });
                            window.Livewire.emit('resourceDeleted');
                        })
                        .catch((error) => {
                            window.Swal.fire({
                                title: "Error!",
                                text: error?.response?.data?.message ?? "Couldn't delete the " + resource + ".",
                                icon: "error",
                                timer: 3000,
                            })
                        });
                }
            });
        });
    });
}
