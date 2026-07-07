<!-- Modal Konfirmasi Hapus -->
<div id="modal-hapus" class="fixed inset-0 z-50 hidden items-center justify-center">
    <div class="absolute inset-0 bg-black/40 dark:bg-black/60 backdrop-blur-sm" onclick="tutupModal()"></div>
    <div class="relative bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-700 rounded-2xl p-8 w-full max-w-sm mx-4 shadow-2xl">
        <div class="mb-1 text-amber-500 dark:text-amber-400 text-3xl text-center">✦</div>
        <h2 class="text-lg font-semibold text-stone-800 dark:text-stone-100 text-center mb-2">Hapus Sajak?</h2>
        <p class="text-stone-400 text-sm text-center mb-8">Sajak yang dihapus tidak bisa dikembalikan.</p>
        <div class="flex gap-3">
            <button onclick="tutupModal()"
                class="flex-1 py-2 rounded-lg border border-stone-300 dark:border-stone-700 text-stone-600 dark:text-stone-300 text-sm hover:border-stone-400 dark:hover:border-stone-500 hover:text-stone-800 dark:hover:text-white transition">
                Batal
            </button>
            <button id="modal-konfirm"
                class="flex-1 py-2 rounded-lg bg-red-500 text-white text-sm font-semibold hover:bg-red-400 transition">
                Hapus
            </button>
        </div>
    </div>
</div>

<script>
    let _formTarget = null;

    function hapusKonfirm(formEl) {
        _formTarget = formEl;
        const modal = document.getElementById('modal-hapus');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModal() {
        const modal = document.getElementById('modal-hapus');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        _formTarget = null;
    }

    document.getElementById('modal-konfirm').addEventListener('click', function () {
        if (_formTarget) _formTarget.submit();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupModal();
    });
</script>
