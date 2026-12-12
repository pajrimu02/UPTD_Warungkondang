<div id="konfirmasi" class="hidden fixed inset-0 z-50 items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="konfirmasi-judul">
    <div id="konfirmasi-latar" class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>

    <div class="relative z-10 w-full max-w-md bg-white border border-[#E1DCC9] rounded-3xl p-6 shadow-2xl">
        <div class="flex items-start gap-4">
            <div id="konfirmasi-ikon" class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl bg-[#EAF2EC] text-[#1B4332] shrink-0">
                <i class="bi bi-send"></i>
            </div>
            <div class="min-w-0 flex-1">
                <h3 id="konfirmasi-judul" class="text-base font-semibold text-[#14231C]">Konfirmasi</h3>
                <p id="konfirmasi-isi" class="text-sm text-[#5C6B62] mt-1.5 leading-relaxed">Lanjutkan tindakan ini?</p>
            </div>
        </div>

        <div class="flex items-center gap-3 mt-6">
            <button type="button" id="konfirmasi-batal"
                    class="flex-1 px-4 py-3 rounded-xl border border-[#E1DCC9] text-sm font-semibold text-[#5C6B62] hover:bg-[#F5F3EC] transition">
                Batal
            </button>
            <button type="button" id="konfirmasi-ya"
                    class="flex-1 px-4 py-3 rounded-xl text-sm font-semibold text-white bg-[#1B4332] hover:bg-[#153629] transition disabled:opacity-60">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__konfirmasiGlobalAktif) return;
        window.__konfirmasiGlobalAktif = true;

        var modal = document.getElementById('konfirmasi');
        if (!modal) return;

        var latar = document.getElementById('konfirmasi-latar');
        var ikon = document.getElementById('konfirmasi-ikon');
        var judul = document.getElementById('konfirmasi-judul');
        var isi = document.getElementById('konfirmasi-isi');
        var batal = document.getElementById('konfirmasi-batal');
        var ya = document.getElementById('konfirmasi-ya');

        var formTertunda = null, submitterTertunda = null, pemicu = null, timer = null;

        var gaya = {
            normal: { ikon: 'bg-[#EAF2EC] text-[#1B4332]', ya: 'bg-[#1B4332] hover:bg-[#153629]', ico: 'bi-send' },
            bahaya: { ikon: 'bg-red-50 text-red-600', ya: 'bg-red-600 hover:bg-red-700', ico: 'bi-trash' }
        };

        function buka(form, submitter) {
            var src = (submitter && submitter.dataset.konfirmasi) ? submitter : form;
            var g = gaya[src.dataset.tipe === 'bahaya' ? 'bahaya' : 'normal'];

            formTertunda = form;
            submitterTertunda = submitter || null;
            pemicu = document.activeElement;

            judul.textContent = src.dataset.judul || 'Konfirmasi';
            isi.textContent = src.dataset.konfirmasi || 'Lanjutkan tindakan ini?';
            ya.textContent = src.dataset.tombol || 'Ya, Lanjutkan';
            ya.disabled = false;
            ya.className = 'flex-1 px-4 py-3 rounded-xl text-sm font-semibold text-white transition disabled:opacity-60 ' + g.ya;
            ikon.className = 'w-12 h-12 rounded-2xl flex items-center justify-center text-xl ' + g.ikon;
            ikon.firstElementChild.className = 'bi ' + (src.dataset.ikon || g.ico);

            clearTimeout(timer);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    modal.classList.add('terbuka');
                    batal.focus();
                });
            });
        }

        function tutup() {
            modal.classList.remove('terbuka');
            document.body.style.overflow = '';
            timer = setTimeout(function () {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 200);
            if (pemicu && pemicu.focus) pemicu.focus();
            formTertunda = null;
            submitterTertunda = null;
        }

        document.addEventListener('submit', function (e) {
            var form = e.target;
            var submitter = e.submitter || null;
            if (!(form instanceof HTMLFormElement)) return;

            var punyaKonfirmasi = form.hasAttribute('data-konfirmasi') ||
                (submitter && submitter.hasAttribute('data-konfirmasi'));
            if (!punyaKonfirmasi) return;

            if (form.dataset.sudahKonfirmasi === '1') {
                return;
            }

            e.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            buka(form, submitter);
        });

        ya.addEventListener('click', function () {
            if (!formTertunda) return;
            ya.disabled = true;
            ya.textContent = 'Memproses...';

            if (submitterTertunda && submitterTertunda.name) {
                var hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = submitterTertunda.name;
                hidden.value = submitterTertunda.value;
                formTertunda.appendChild(hidden);
            }

            formTertunda.dataset.sudahKonfirmasi = '1';
            HTMLFormElement.prototype.submit.call(formTertunda);
        });

        batal.addEventListener('click', tutup);
        latar.addEventListener('click', tutup);

        document.addEventListener('keydown', function (e) {
            if (!modal.classList.contains('terbuka')) return;
            if (e.key === 'Escape') tutup();
            if (e.key === 'Tab') {
                var el = [batal, ya];
                var i = el.indexOf(document.activeElement);
                e.preventDefault();
                el[(i + (e.shiftKey ? -1 : 1) + 2) % 2].focus();
            }
        });

        window.addEventListener('pageshow', function (e) {
            if (!e.persisted) return;
            modal.classList.remove('terbuka', 'flex');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        });
    })();
</script>