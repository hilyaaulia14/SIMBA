function updateFilename(input, targetId) {
    if (input.files && input.files[0]) {
        document.getElementById(targetId).innerText = input.files[0].name;
    }
}
