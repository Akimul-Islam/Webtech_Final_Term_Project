/**
 * Profile Settings script (js/profile-settings.js)
 * Updates the selected file name preview while letting forms submit to ProfileController.php.
 */
const photoInput = document.getElementById('profilePhotoInput');
const photoFileName = document.getElementById('profilePhotoFileName');

if (photoInput && photoFileName) {
  photoInput.addEventListener('change', function () {
    if (photoInput.files.length > 0) {
      photoFileName.textContent = photoInput.files[0].name;
    } else {
      photoFileName.textContent = 'No file chosen';
    }
  });
}
