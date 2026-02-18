function previewImage(event) {
  const reader = new FileReader();
  reader.onload = () => {
    document.getElementById("preview").src = reader.result;
  };
  reader.readAsDataURL(event.target.files[0]);
}
function previewProfileImage(event) {
    const reader = new FileReader();
    reader.onload = () => {
        document.getElementById('profile_preview').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
// create and show Tailwind-like toasts
function createToast(message, type = 'info', timeout = 4000) {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed top-4 right-4 flex flex-col gap-2 z-50';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const base = 'px-4 py-2 rounded shadow-lg text-white max-w-sm break-words';
    if (type === 'error') {
        toast.className = base + ' bg-red-600';
    } else if (type === 'success') {
        toast.className = base + ' bg-green-600';
    } else {
        toast.className = base + ' bg-gray-700';
    }
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('opacity-0', 'transition', 'duration-300');
        setTimeout(() => toast.remove(), 200);
    }, timeout);
}

document.addEventListener('DOMContentLoaded', () => {
    try {
        const errors = window.serverErrors || [];
        const messages = window.serverMessages || [];
        if (errors.length === 0 && messages.length === 0) {
            // nothing from server
        }
        errors.forEach(msg => {
            createToast(msg, 'error', 2000);
            console.error('Server error:', msg);
        });
        messages.forEach(msg => {
            createToast(msg, 'success', 2000);
            console.log('Server message:', msg);
        });

        // Fallback: if toasts aren't visible (e.g. CSS not loaded), also show alerts
        const container = document.getElementById('toast-container');
        if (!container || container.childElementCount === 0) {
            errors.forEach(m => alert(m));
            messages.forEach(m => alert(m));
        }
    } catch (err) {
        console.error('upload.js error:', err);
    }
    console.log("upload.js loaded successfully");
});

document.getElementById("menuBtn").onclick = () => {
    document.getElementById("mobileMenu").classList.toggle("hidden");
};
console.log("upload.js loaded successfully");