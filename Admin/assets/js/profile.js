(function() {
    'use strict';

    var imageInput = document.getElementById('profileImageInput');
    var progressBar = document.getElementById('uploadProgress');
    var progressFill = document.getElementById('uploadProgressBar');

    if (imageInput) {
        imageInput.addEventListener('change', function() {
            var file = this.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    showToast('L\'image ne doit pas dépasser 2 Mo', 'error');
                    this.value = '';
                    return;
                }
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = document.getElementById('editProfileImage');
                    if (img) img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    var profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var btn = this.querySelector('button[type="submit"]');
            var origText = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-arrow-repeat me-2 spinner"></i> Enregistrement...';
            btn.disabled = true;

            if (progressBar) progressBar.style.display = 'block';

            fetch('controllers/profile_controller.php', {
                method: 'POST',
                body: formData
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    showToast('Profil mis à jour avec succès', 'success');
                    if (data.fullname) {
                        var el = document.getElementById('sidebarProfileName');
                        if (el) el.textContent = data.fullname;
                    }
                } else {
                    showToast(data.message || 'Erreur lors de la mise à jour', 'error');
                }
            })
            .catch(function() {
                showToast('Erreur de connexion au serveur', 'error');
            })
            .finally(function() {
                btn.innerHTML = origText;
                btn.disabled = false;
                if (progressBar) progressBar.style.display = 'none';
            });
        });
    }

    var passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var newPwd = document.getElementById('newPassword');
            var confirmPwd = document.getElementById('confirmPassword');
            if (newPwd && confirmPwd && newPwd.value !== confirmPwd.value) {
                showToast('Les mots de passe ne correspondent pas', 'error');
                return;
            }
            var formData = new FormData(this);
            var btn = this.querySelector('button[type="submit"]');
            var origText = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-arrow-repeat me-2 spinner"></i> Enregistrement...';
            btn.disabled = true;

            fetch('controllers/profile_controller.php', {
                method: 'POST',
                body: formData
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                showToast(data.message || 'Mot de passe mis à jour', data.success ? 'success' : 'error');
                if (data.success) passwordForm.reset();
            })
            .catch(function() {
                showToast('Erreur de connexion au serveur', 'error');
            })
            .finally(function() {
                btn.innerHTML = origText;
                btn.disabled = false;
            });
        });
    }

    var toastContainer = document.getElementById('toastContainer');
    function showToast(msg, type) {
        if (!toastContainer) return;
        var icons = { success: 'bi-check-circle', error: 'bi-exclamation-circle', warning: 'bi-exclamation-triangle', info: 'bi-info-circle' };
        var icon = icons[type] || icons.info;
        var toast = document.createElement('div');
        toast.className = 'toast-custom toast-' + type;
        toast.innerHTML = '<div class="d-flex align-items-center"><i class="bi ' + icon + ' me-2"></i><span>' + msg + '</span></div>';
        toastContainer.appendChild(toast);
        setTimeout(function() { toast.classList.add('show'); }, 10);
        setTimeout(function() {
            toast.classList.remove('show');
            setTimeout(function() { toast.remove(); }, 300);
        }, 3000);
    }
})();
