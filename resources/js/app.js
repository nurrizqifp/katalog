import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('inlineEdit', (initial) => ({
    editing: false,
    saving: false,
    value: initial,
    original: initial,
    start() {
        this.original = this.value;
        this.editing = true;
    },
    cancel() {
        this.value = this.original;
        this.editing = false;
    },
    async save(projectId, field) {
        this.saving = true;
        try {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const resp = await fetch(`/api/projects/${projectId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ [field]: this.value }),
            });
            if (!resp.ok) throw new Error('Save failed');
            this.editing = false;
        } catch (e) {
            alert('Gagal menyimpan perubahan.');
        } finally {
            this.saving = false;
        }
    },
}));

Alpine.data('thumbnailEdit', (initialUrl) => ({
    previewUrl: initialUrl,
    uploading: false,
    async upload(event, projectId) {
        const file = event.target.files[0];
        if (!file) return;

        // Preview locally
        const reader = new FileReader();
        reader.onload = (e) => this.previewUrl = e.target.result;
        reader.readAsDataURL(file);

        this.uploading = true;
        try {
            const formData = new FormData();
            formData.append('thumbnail', file);

            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const resp = await fetch(`/api/projects/${projectId}/thumbnail`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: formData,
            });

            if (!resp.ok) throw new Error('Upload failed');
            const data = await resp.json();
            this.previewUrl = data.thumbnail_url;
            // Optional: notify success
        } catch (e) {
            alert('Gagal mengunggah thumbnail.');
            this.previewUrl = initialUrl; // Revert on failure
        } finally {
            this.uploading = false;
        }
    },
}));

Alpine.data('commentForm', (projectId, loginUrl) => ({
    body: '',
    submitting: false,
    message: '',
    async submit() {
        this.submitting = true;
        this.message = '';
        try {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const resp = await fetch(`/api/projects/${projectId}/comments`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ body: this.body }),
            });
            if (resp.status === 401) {
                window.location.href = loginUrl;
                return;
            }
            if (!resp.ok) {
                const data = await resp.json();
                this.message = data.message || 'Terjadi kesalahan.';
                return;
            }
            this.body = '';
            this.message = 'Komentar dikirim, menunggu persetujuan.';
        } catch (e) {
            this.message = 'Terjadi kesalahan jaringan.';
        } finally {
            this.submitting = false;
        }
    },
}));

Alpine.start();
