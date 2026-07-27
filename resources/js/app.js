import * as bootstrap from 'bootstrap'
window.bootstrap = bootstrap

document.addEventListener('DOMContentLoaded', () => {
    const toastMessage = document.querySelector("#toastMessage")
    if(toastMessage) {
        const toast = new window.bootstrap.Toast(toastMessage)
        toast.show()
    }
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new window.bootstrap.Tooltip(el))
})
