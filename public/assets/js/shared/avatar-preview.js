function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('avatar-preview-img');
            const circle = document.getElementById('avatar-preview-circle');
            if (img) {
                img.src = e.target.result;
                img.classList.remove('d-none');
            }
            if (circle) {
                circle.classList.add('d-none');
            }
            document.getElementById('avatar_feedback').innerText = "Foto dipilih: " + input.files[0].name;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
