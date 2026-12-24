import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

const isDark = () => document.documentElement.classList.contains('dark');

/** Shows a themed delete confirmation and resolves to true when the user confirms. */
export function confirmDelete(message) {
    return Swal.fire({
        title: 'Are you sure?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        focusCancel: true,
        buttonsStyling: false,
        returnFocus: true,
        background: isDark() ? '#1a2231' : '#ffffff',
        color: isDark() ? 'rgba(255,255,255,0.9)' : '#1d2939',
        customClass: {
            popup: 'ltj-swal-popup',
            confirmButton: 'ltj-swal-confirm',
            cancelButton: 'ltj-swal-cancel',
        },
    }).then((result) => result.isConfirmed);
}
