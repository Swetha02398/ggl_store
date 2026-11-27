// Admin Panel Scripts

document.addEventListener('DOMContentLoaded', () => {
    // Admin image preview helper
    window.previewImage = function (event, targetId) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const target = document.getElementById(targetId);
                if (target) {
                    target.src = e.target.result;
                    target.classList.remove('hidden');
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    };
});
