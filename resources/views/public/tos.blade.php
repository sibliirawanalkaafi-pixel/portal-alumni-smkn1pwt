@extends('layouts.app')

@section('title', 'Privasi UU PDP & Ketentuan Layanan — SMK Negeri 1 Purwokerto')

@section('meta')
    <meta name="robots" content="index, follow">
    <meta name="description" content="Kebijakan Privasi (UU PDP), Ketentuan Layanan (TOS), keamanan data kriptografi SKL, dan FAQ Portal Alumni SMK Negeri 1 Purwokerto.">
    <link rel="canonical" href="{{ route('public.tos') }}">
@endsection

@section('content')
@php
    $siteSettings = \App\Models\SchoolSetting::allMap();
@endphp
<div
    x-data="{
        tab: @js(in_array(request('tab'), ['overview', 'privacy', 'terms', 'tech', 'faq'], true) ? request('tab') : 'privacy'),
        activeSection: 'pendahuluan',
        selectTab(next) {
            this.tab = next;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        jumpTo(sectionId, targetTab = null) {
            if (targetTab) {
                this.tab = targetTab;
            }
            this.activeSection = sectionId;
            this.$nextTick(() => {
                const el = document.getElementById(sectionId);
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }
    }"
    class="w-full bg-white border-b border-slate-300"
>
    {{-- Google-style Top Sub-Header & Tabs --}}
    <div class="border-b border-slate-300 bg-white sticky top-16 z-30">
        <div class="max-w-[1360px] mx-auto border-x border-slate-300 px-6 sm:px-10 pt-5">
            <div class="flex flex-wrap items-center gap-2 text-base sm:text-lg font-bold text-[#0f172a] mb-3">
                <span class="text-[#0084f4]">{{ $siteSettings['school_name'] }}</span>
                <span class="font-normal text-[#64748b]">Privasi &amp; Ketentuan</span>
            </div>

            <nav aria-label="Navigasi Privasi dan Ketentuan" class="flex flex-wrap gap-6 text-xs sm:text-sm font-semibold -mb-px">
                <button type="button" @click="selectTab('overview')"
                    :class="tab === 'overview' ? 'text-[#0084f4] border-b-2 border-[#0084f4]' : 'text-[#64748b] hover:text-[#0f172a] border-b-2 border-transparent'"
                    class="pb-3 transition cursor-pointer">
                    Ringkasan
                </button>
                <button type="button" @click="selectTab('privacy')"
                    :class="tab === 'privacy' ? 'text-[#0084f4] border-b-2 border-[#0084f4]' : 'text-[#64748b] hover:text-[#0f172a] border-b-2 border-transparent'"
                    class="pb-3 transition cursor-pointer">
                    Kebijakan Privasi (UU PDP)
                </button>
                <button type="button" @click="selectTab('terms')"
                    :class="tab === 'terms' ? 'text-[#0084f4] border-b-2 border-[#0084f4]' : 'text-[#64748b] hover:text-[#0f172a] border-b-2 border-transparent'"
                    class="pb-3 transition cursor-pointer">
                    Ketentuan Layanan (TOS)
                </button>
                <button type="button" @click="selectTab('tech')"
                    :class="tab === 'tech' ? 'text-[#0084f4] border-b-2 border-[#0084f4]' : 'text-[#64748b] hover:text-[#0f172a] border-b-2 border-transparent'"
                    class="pb-3 transition cursor-pointer">
                    Keamanan &amp; Teknologi
                </button>
                <button type="button" @click="selectTab('faq')"
                    :class="tab === 'faq' ? 'text-[#0084f4] border-b-2 border-[#0084f4]' : 'text-[#64748b] hover:text-[#0f172a] border-b-2 border-transparent'"
                    class="pb-3 transition cursor-pointer">
                    FAQ
                </button>
            </nav>
        </div>
    </div>

    {{-- Two-column Google Policies Layout inside Kotak-Kotak Frame --}}
    <div class="max-w-[1360px] mx-auto border-x border-slate-300 grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-300">
        {{-- Left Sticky TOC Sidebar --}}
        <aside aria-label="Daftar isi kebijakan" class="lg:col-span-3 bg-[#fafbfc] p-6 sm:p-8">
            <div class="lg:sticky lg:top-44 space-y-1 text-xs sm:text-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748b] mb-3 px-3">Daftar Isi</p>
                <button type="button" @click="jumpTo('pendahuluan', 'privacy')"
                    :class="activeSection === 'pendahuluan' && tab === 'privacy' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Pendahuluan
                </button>
                <button type="button" @click="jumpTo('data-dikumpulkan', 'privacy')"
                    :class="activeSection === 'data-dikumpulkan' && tab === 'privacy' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Data yang Kami Kumpulkan
                </button>
                <button type="button" @click="jumpTo('tujuan-penggunaan', 'privacy')"
                    :class="activeSection === 'tujuan-penggunaan' && tab === 'privacy' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Alasan Pengumpulan Data
                </button>
                <button type="button" @click="jumpTo('kontrol-privasi', 'privacy')"
                    :class="activeSection === 'kontrol-privasi' && tab === 'privacy' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Kontrol Privasi Anda
                </button>
                <button type="button" @click="jumpTo('berbagi-hrd', 'privacy')"
                    :class="activeSection === 'berbagi-hrd' && tab === 'privacy' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Berbagi &amp; Verifikasi HRD
                </button>
                <button type="button" @click="jumpTo('keamanan-data', 'privacy')"
                    :class="activeSection === 'keamanan-data' && tab === 'privacy' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Menjaga Keamanan Informasi
                </button>
                <button type="button" @click="jumpTo('retensi-penghapusan', 'privacy')"
                    :class="activeSection === 'retensi-penghapusan' && tab === 'privacy' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Retensi &amp; Penghapusan Data
                </button>
                <button type="button" @click="selectTab('terms')"
                    :class="tab === 'terms' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Ketentuan Layanan &amp; Moderasi
                </button>
                <button type="button" @click="selectTab('tech')"
                    :class="tab === 'tech' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Teknologi Verifikasi SKL
                </button>
                <button type="button" @click="selectTab('faq')"
                    :class="tab === 'faq' ? 'text-[#0084f4] font-semibold bg-white border-l-2 border-[#0084f4]' : 'text-[#475569] border-l-2 border-transparent hover:text-[#0f172a] hover:bg-white/60'"
                    class="w-full text-left px-3 py-2 transition cursor-pointer">
                    Pertanyaan Umum (FAQ)
                </button>
            </div>
        </aside>

        {{-- Right Main Editorial Content --}}
        <div class="lg:col-span-9 p-6 sm:p-10 lg:p-12 bg-white">
            <div class="max-w-4xl mx-auto space-y-8">

                {{-- Distinct SVG Illustration per Tab --}}
                <div class="flex justify-center border-b border-slate-200 pb-6">
                    {{-- SVG 1: Ringkasan (Overview) --}}
                    <svg x-show="tab === 'overview'" x-cloak viewBox="0 0 280 130" class="w-60 h-28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="44" y="22" width="192" height="86" fill="#f8fafc" stroke="#cbd5e1" stroke-width="1.5"/>
                        <rect x="58" y="36" width="74" height="58" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
                        <path d="M70 54H118M70 66H108M70 78H98" stroke="#0084f4" stroke-width="2.5"/>
                        <rect x="146" y="36" width="76" height="26" fill="#0084f4"/>
                        <circle cx="162" cy="49" r="5" fill="#ffffff"/>
                        <path d="M174 49H208" stroke="#ffffff" stroke-width="2.5"/>
                        <rect x="146" y="68" width="76" height="26" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
                        <circle cx="162" cy="81" r="5" fill="#16a34a"/>
                        <path d="M174 81H208" stroke="#64748b" stroke-width="2"/>
                        <circle cx="34" cy="30" r="4" fill="#f59e0b"/>
                        <circle cx="248" cy="98" r="4" fill="#0084f4"/>
                    </svg>

                    {{-- SVG 2: Kebijakan Privasi (UU PDP) --}}
                    <svg x-show="tab === 'privacy'" viewBox="0 0 280 130" class="w-60 h-28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="88" cy="68" r="32" stroke="#cbd5e1" stroke-width="1.5" stroke-dasharray="4 4"/>
                        <circle cx="192" cy="64" r="34" fill="#f2f6fb" stroke="#94a3b8" stroke-width="1.5"/>
                        <path d="M192 30C202 40 202 88 192 98M158 64H226" stroke="#cbd5e1" stroke-width="1.5"/>
                        <rect x="64" y="60" width="52" height="34" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
                        <path d="M72 74H108M72 82H96" stroke="#0084f4" stroke-width="2"/>
                        <path d="M140 12L178 28V62C178 88 161 108 140 118C119 108 102 88 102 62V28L140 12Z" fill="#0084f4"/>
                        <path d="M128 62L137 71L154 52" stroke="#ffffff" stroke-width="4" stroke-linecap="square"/>
                        <rect x="164" y="48" width="38" height="20" rx="10" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
                        <circle cx="192" cy="58" r="6" fill="#16a34a"/>
                        <circle cx="62" cy="34" r="4" fill="#f59e0b"/>
                        <circle cx="218" cy="30" r="3" fill="#0084f4"/>
                    </svg>

                    {{-- SVG 3: Ketentuan Layanan (TOS) --}}
                    <svg x-show="tab === 'terms'" x-cloak viewBox="0 0 280 130" class="w-60 h-28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="78" y="18" width="96" height="96" fill="#f8fafc" stroke="#cbd5e1" stroke-width="1.5"/>
                        <rect x="92" y="12" width="96" height="98" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
                        <path d="M108 34H172M108 48H172M108 62H154" stroke="#64748b" stroke-width="2"/>
                        <path d="M108 78H138" stroke="#0084f4" stroke-width="2.5"/>
                        <circle cx="182" cy="88" r="22" fill="#0084f4"/>
                        <path d="M173 88L179 94L192 81" stroke="#ffffff" stroke-width="3.5" stroke-linecap="square"/>
                        <circle cx="64" cy="46" r="4" fill="#f59e0b"/>
                        <circle cx="216" cy="32" r="3" fill="#16a34a"/>
                    </svg>

                    {{-- SVG 4: Keamanan & Teknologi --}}
                    <svg x-show="tab === 'tech'" x-cloak viewBox="0 0 280 130" class="w-60 h-28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="52" y="34" width="66" height="66" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
                        <rect x="62" y="44" width="18" height="18" fill="#0f172a"/>
                        <rect x="90" y="44" width="18" height="18" fill="#0084f4"/>
                        <rect x="62" y="72" width="18" height="18" fill="#0084f4"/>
                        <rect x="90" y="72" width="18" height="18" stroke="#0f172a" stroke-width="1.5"/>
                        <path d="M118 67H162" stroke="#0084f4" stroke-width="2" stroke-dasharray="4 3"/>
                        <rect x="162" y="48" width="66" height="48" fill="#0f172a"/>
                        <path d="M178 48V38C178 28.6 185.6 21 195 21C204.4 21 212 28.6 212 38V48" stroke="#0084f4" stroke-width="4"/>
                        <circle cx="195" cy="70" r="6" fill="#16a34a"/>
                        <path d="M195 76V84" stroke="#ffffff" stroke-width="2.5"/>
                    </svg>

                    {{-- SVG 5: FAQ --}}
                    <svg x-show="tab === 'faq'" x-cloak viewBox="0 0 280 130" class="w-60 h-28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="52" y="24" width="112" height="62" fill="#f2f6fb" stroke="#0084f4" stroke-width="1.5"/>
                        <path d="M72 86L64 102L88 86" fill="#f2f6fb" stroke="#0084f4" stroke-width="1.5"/>
                        <text x="98" y="66" fill="#0084f4" font-size="34" font-weight="800" font-family="sans-serif">?</text>
                        <rect x="128" y="48" width="100" height="54" fill="#ffffff" stroke="#0f172a" stroke-width="1.5"/>
                        <path d="M144 68H210M144 80H190" stroke="#64748b" stroke-width="2.5"/>
                        <circle cx="222" cy="48" r="10" fill="#16a34a"/>
                        <path d="M218 48L221 51L227 45" stroke="#ffffff" stroke-width="2"/>
                    </svg>
                </div>

                {{-- TAB: OVERVIEW --}}
                <div x-show="tab === 'overview'" x-cloak class="space-y-8">
                    <div class="space-y-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#64748b]">RINGKASAN PRIVASI &amp; KETENTUAN</p>
                        <h1 class="text-2xl sm:text-4xl font-bold text-[#0f172a] leading-tight">
                            Transparansi penuh atas data akademik, portofolio karya, dan privasi alumni {{ $siteSettings['school_name'] }}.
                        </h1>
                        <p class="text-sm sm:text-base text-[#475569] leading-relaxed text-justify">
                            Portal ini dibangun dengan prinsip <em>privacy-by-design</em> sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP). Siswa dan alumni memegang kendali penuh atas visibilitas profil publiknya, sementara dokumen kelulusan resmi dijaga keutuhannya melalui verifikasi kriptografi.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 border border-slate-300 bg-slate-300 gap-px">
                        <div class="bg-[#fafbfc] p-6 space-y-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0084f4]">01 / Kendali Siswa</span>
                            <h2 class="text-base font-bold text-[#0f172a]">Visibilitas Profil &amp; Persetujuan</h2>
                            <p class="text-xs sm:text-sm text-[#475569] leading-relaxed text-justify">
                                Profil siswa aktif default bersifat privat. Publikasi ke direktori alumni dan mesin pencari hanya aktif setelah ada persetujuan eksplisit.
                            </p>
                        </div>
                        <div class="bg-[#fafbfc] p-6 space-y-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#16a34a]">02 / Zona HRD</span>
                            <h2 class="text-base font-bold text-[#0f172a]">Verifikasi Tanpa Kebocoran PII</h2>
                            <p class="text-xs sm:text-sm text-[#475569] leading-relaxed text-justify">
                                Pemindaian QR Code SKL hanya menampilkan status lulus, jurusan, nomor SKL, dan sertifikat tervalidasi tanpa NISN atau tanggal lahir.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- TAB: PRIVACY POLICY --}}
                <div x-show="tab === 'privacy'" class="space-y-10">
                    <section id="pendahuluan" class="space-y-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#64748b]">KEBIJAKAN PRIVASI PORTAL (UU PDP)</p>
                        <h1 class="text-2xl sm:text-4xl font-bold text-[#0f172a] leading-tight">
                            Saat Anda menggunakan layanan portal kami, Anda mempercayakan informasi Anda kepada sekolah. Kami memahami tanggung jawab besar ini dan bekerja keras melindungi data Anda serta menempatkan Anda sebagai pengendali.
                        </h1>
                        <p class="text-sm sm:text-base text-[#475569] leading-relaxed text-justify">
                            Kebijakan Privasi ini disusun untuk membantu siswa, alumni, orang tua/wali, guru, serta mitra industri memahami informasi apa saja yang dikumpulkan oleh {{ $siteSettings['school_name'] }}, alasan pengumpulannya, serta cara Anda memperbarui, mengelola, menyembunyikan, atau mengajukan penghapusan informasi tersebut.
                        </p>

                        <div class="border border-slate-300 bg-[#fafbfc] p-5 flex items-start gap-4">
                            <div class="h-10 w-10 border border-slate-300 bg-white text-[#0084f4] flex items-center justify-center shrink-0">
                                <i data-lucide="shield-check" class="h-5 w-5"></i>
                            </div>
                            <div class="space-y-1">
                                <h2 class="text-sm font-bold text-[#0f172a]">Kontrol Privasi Akun Portal</h2>
                                <p class="text-xs text-[#475569] leading-relaxed text-justify">
                                    Siswa dan alumni yang sudah masuk dapat mengatur visibilitas profil (Privat, Tidak Terdaftar, atau Publik) kapan saja melalui menu <strong>Profil &amp; Privasi</strong>.
                                </p>
                            </div>
                        </div>
                    </section>

                    <section id="data-dikumpulkan" class="pt-8 border-t border-slate-200 space-y-3">
                        <h2 class="text-xl font-bold text-[#0f172a]">Data yang Kami Kumpulkan</h2>
                        <p class="text-sm text-[#475569] leading-relaxed text-justify">
                            Sekolah hanya mengumpulkan data yang relevan untuk penyelenggaraan layanan akademik, validasi portofolio, dan verifikasi kelulusan:
                        </p>
                        <ul class="list-disc pl-5 space-y-2 text-sm text-[#475569] text-justify">
                            <li><strong>Identitas Akademik Privat:</strong> Nama lengkap, NISN 10-digit, tanggal lahir, jurusan, angkatan, dan PIN akses kelulusan 6-digit (disimpan dalam bentuk hash satu arah).</li>
                            <li><strong>Akun &amp; Kontak Terikat:</strong> Alamat email pribadi alumni yang diverifikasi setelah lulus untuk keberlanjutan akses seumur hidup.</li>
                            <li><strong>Logbook Karya &amp; Sertifikat:</strong> Judul karya, narasi proyek PKL/UKK, gambar sampul, kata kunci keahlian, serta pindaian sertifikat kompetensi LSP/industri yang disimpan di penyimpanan privat.</li>
                            <li><strong>Tracer Study Alumni:</strong> Informasi status karir (bekerja, studi lanjut, wirausaha), nama instansi/kampus, dan tautan portofolio eksternal yang diisi secara sukarela.</li>
                        </ul>
                    </section>

                    <section id="tujuan-penggunaan" class="pt-8 border-t border-slate-200 space-y-3">
                        <h2 class="text-xl font-bold text-[#0f172a]">Alasan Pengumpulan Data</h2>
                        <p class="text-sm text-[#475569] leading-relaxed text-justify">
                            Data digunakan secara terbatas untuk menerbitkan Surat Keterangan Lulus (SKL) Digital ber-QR, memfasilitasi pembimbingan serta endorsement karya oleh guru produktif, menyajikan etalase portofolio tervalidasi bagi mitra rekrutmen, serta memetakan serapan lulusan secara agregat tanpa membuka identitas pribadi.
                        </p>
                    </section>

                    <section id="kontrol-privasi" class="pt-8 border-t border-slate-200 space-y-3">
                        <h2 class="text-xl font-bold text-[#0f172a]">Kontrol Privasi Anda</h2>
                        <p class="text-sm text-[#475569] leading-relaxed text-justify">
                            Anda dapat memilih tiga tingkat visibilitas profil: <strong>Privat</strong> (hanya dapat dilihat pemilik dan admin/guru berwenang, mengembalikan HTTP 404 pada publik), <strong>Tidak Terdaftar / Unlisted</strong> (hanya dapat diakses lewat tautan langsung dengan header `noindex, nofollow`), dan <strong>Publik</strong> (tampil pada direktori alumni apabila telah memenuhi persetujuan UU PDP dan kelengkapan narasi).
                        </p>
                    </section>

                    <section id="berbagi-hrd" class="pt-8 border-t border-slate-200 space-y-3">
                        <h2 class="text-xl font-bold text-[#0f172a]">Berbagi Informasi &amp; Verifikasi HRD</h2>
                        <p class="text-sm text-[#475569] leading-relaxed text-justify">
                            Kami tidak pernah menjual atau memperdagangkan data pribadi siswa kepada pihak ketiga. Ketika tim HRD atau perguruan tinggi memindai QR Code pada SKL resmi melalui halaman verifikasi (`/verifikasi`), sistem hanya menampilkan nama, kompetensi keahlian, tahun lulus, nomor SKL, status kelulusan, integritas SHA-256, dan daftar sertifikat yang diizinkan tampil, dengan header `X-Robots-Tag: noindex, nofollow`.
                        </p>
                    </section>

                    <section id="keamanan-data" class="pt-8 border-t border-slate-200 space-y-3">
                        <h2 class="text-xl font-bold text-[#0f172a]">Menjaga Keamanan Informasi Anda</h2>
                        <p class="text-sm text-[#475569] leading-relaxed text-justify">
                            Kata sandi pengguna dan PIN akses SKL di-hash menggunakan algoritma kriptografi standar Laravel. Berkas pindaian sertifikat dan aset tanda tangan sekolah disimpan di disk privat yang tidak dapat diakses langsung melalui URL publik. Setiap tindakan sensitif seperti penguncian kelulusan, take down konten, dan reset kata sandi dicatat pada log audit sekolah.
                        </p>
                    </section>

                    <section id="retensi-penghapusan" class="pt-8 border-t border-slate-200 space-y-3">
                        <h2 class="text-xl font-bold text-[#0f172a]">Retensi &amp; Penghapusan Data</h2>
                        <p class="text-sm text-[#475569] leading-relaxed text-justify">
                            Arsip kelulusan dan karya sekolah yang sudah dikunci saat kelulusan dipertahankan sebagai catatan integritas akademik sekolah. Alumni tetap dapat menyembunyikan karya dari tampilan publik atau mengubah visibilitas profil ke Privat kapan saja, serta mengajukan koreksi data melalui Tata Usaha ({{ $siteSettings['school_email'] }}).
                        </p>
                    </section>
                </div>

                {{-- TAB: TERMS OF SERVICE --}}
                <div x-show="tab === 'terms'" x-cloak id="ketentuan-layanan" class="space-y-8">
                    <div class="space-y-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#64748b]">KETENTUAN LAYANAN (TERMS OF SERVICE)</p>
                        <h1 class="text-2xl sm:text-4xl font-bold text-[#0f172a] leading-tight">
                            Aturan penggunaan Portal Akademik, Logbook Karya, dan Layanan Verifikasi {{ $siteSettings['school_name'] }}.
                        </h1>
                        <p class="text-sm text-[#475569] leading-relaxed text-justify">
                            Dengan mengakses atau menggunakan portal ini, Anda menyetujui ketentuan berikut guna menjaga integritas akademik dan etika publikasi sekolah.
                        </p>
                    </div>

                    <div class="border border-slate-300 divide-y divide-slate-200 text-sm text-[#475569]">
                        <div class="p-6 space-y-2">
                            <h2 class="text-base font-bold text-[#0f172a]">1. Keaslian Akun &amp; Akses</h2>
                            <p class="leading-relaxed text-justify">
                                Siswa dilarang meminjamkan akun NISN atau PIN kelulusan kepada pihak lain. Apabila lupa kata sandi, pengguna wajib mengajukan permintaan reset resmi ke Tata Usaha melalui halaman <a href="{{ route('password.request') }}" class="text-[#0084f4] font-semibold hover:underline">Lupa Kata Sandi</a>.
                            </p>
                        </div>
                        <div class="p-6 space-y-2">
                            <h2 class="text-base font-bold text-[#0f172a]">2. Orisinalitas Karya &amp; Hak Cipta</h2>
                            <p class="leading-relaxed text-justify">
                                Seluruh karya proyek kelas, PKL, maupun UKK yang diunggah harus merupakan hasil pengerjaan pribadi atau tim siswa yang bersangkutan tanpa plagiarisme, ujaran kebencian, maupun konten ilegal.
                            </p>
                        </div>
                        <div class="p-6 space-y-2">
                            <h2 class="text-base font-bold text-[#0f172a]">3. Hak Moderasi &amp; Take Down Sekolah</h2>
                            <p class="leading-relaxed text-justify">
                                Admin Tata Usaha dan Guru Pembimbing berhak melakukan <strong>take down</strong> terhadap postingan karya atau menghapus komentar publik yang melanggar etika, mengandung informasi sensitif (PII), atau tidak sesuai pedoman sekolah.
                            </p>
                        </div>
                        <div class="p-6 space-y-2">
                            <h2 class="text-base font-bold text-[#0f172a]">4. Larangan Scraping &amp; Penyalahgunaan Gate</h2>
                            <p class="leading-relaxed text-justify">
                                Pihak luar dilarang melakukan pemindaian otomatis (<em>brute-force</em> atau <em>scraping</em>) pada Gate Kelulusan maupun halaman verifikasi HRD. Sistem menerapkan pembatasan laju permintaan (<em>rate limiting</em>) secara otomatis.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- TAB: TECHNOLOGIES --}}
                <div x-show="tab === 'tech'" x-cloak class="space-y-8">
                    <div class="space-y-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#64748b]">KEAMANAN &amp; TEKNOLOGI</p>
                        <h1 class="text-2xl sm:text-4xl font-bold text-[#0f172a] leading-tight">
                            Arsitektur teknis di balik validasi SKL Digital dan perlindungan privasi.
                        </h1>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 border border-slate-300 bg-slate-300 gap-px text-sm">
                        <div class="bg-white p-6 space-y-2">
                            <h2 class="font-bold text-[#0f172a]">Snapshot SHA-256 &amp; QR ULID</h2>
                            <p class="text-xs sm:text-sm text-[#475569] leading-relaxed text-justify">
                                Setiap record kelulusan menyimpan hash SHA-256 dari payload resmi (nama, jurusan, tahun lulus, nomor SKL, status, predikat) yang dicek ulang saat HRD memindai QR Code.
                            </p>
                        </div>
                        <div class="bg-white p-6 space-y-2">
                            <h2 class="font-bold text-[#0f172a]">Kontrol Akses Berbasis Peran (RBAC)</h2>
                            <p class="text-xs sm:text-sm text-[#475569] leading-relaxed text-justify">
                                Guru hanya dapat mereview karya dan sertifikat siswa di kompetensi keahlian binaannya; Admin TU mengelola kelulusan, pengumuman, moderasi karya, dan pengaturan situs.
                            </p>
                        </div>
                        <div class="bg-white p-6 space-y-2">
                            <h2 class="font-bold text-[#0f172a]">Pemisahan Disk Publik &amp; Privat</h2>
                            <p class="text-xs sm:text-sm text-[#475569] leading-relaxed text-justify">
                                Foto sampul karya dikonversi ke format WebP pada disk publik, sedangkan pindaian sertifikat kompetensi disimpan di disk privat dan hanya disalurkan melalui controller berizin.
                            </p>
                        </div>
                        <div class="bg-white p-6 space-y-2">
                            <h2 class="font-bold text-[#0f172a]">Programmatic SEO Terjaga</h2>
                            <p class="text-xs sm:text-sm text-[#475569] leading-relaxed text-justify">
                                Hanya profil dan karya yang memenuhi syarat kualitas (minimal narasi &amp; persetujuan UU PDP) yang masuk ke sitemap XML dan memiliki meta `index, follow` beserta JSON-LD tanpa PII.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- TAB: FAQ --}}
                <div x-show="tab === 'faq'" x-cloak class="space-y-8">
                    <div class="space-y-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#64748b]">PERTANYAAN UMUM (FAQ)</p>
                        <h1 class="text-2xl sm:text-4xl font-bold text-[#0f172a] leading-tight">
                            Jawaban cepat seputar privasi, lupa sandi, dan verifikasi SKL.
                        </h1>
                    </div>

                    <div class="border border-slate-300 divide-y divide-slate-200 text-sm">
                        <div class="p-6 space-y-1.5">
                            <h2 class="font-bold text-[#0f172a]">Apakah NISN atau tanggal lahir saya tampil di Google?</h2>
                            <p class="text-[#475569] leading-relaxed text-justify">
                                Tidak. NISN, tanggal lahir, nomor SKL, dan email tidak pernah dicetak pada halaman publik direktori alumni, kartu karya, maupun markup JSON-LD.
                            </p>
                        </div>
                        <div class="p-6 space-y-1.5">
                            <h2 class="font-bold text-[#0f172a]">Bagaimana jika saya lupa kata sandi login portal?</h2>
                            <p class="text-[#475569] leading-relaxed text-justify">
                                Buka halaman <a href="{{ route('password.request') }}" class="text-[#0084f4] font-semibold hover:underline">Lupa Kata Sandi</a> untuk mengirim permintaan ke Tata Usaha, lalu ambil kata sandi sementara dari petugas TU.
                            </p>
                        </div>
                        <div class="p-6 space-y-1.5">
                            <h2 class="font-bold text-[#0f172a]">Mengapa karya saya tidak tampil di galeri publik?</h2>
                            <p class="text-[#475569] leading-relaxed text-justify">
                                Karya hanya tampil jika berstatus disetujui guru pembimbing, profil Anda disetel ke Publik, tidak disembunyikan oleh Anda, dan tidak sedang di-take down oleh Admin TU.
                            </p>
                        </div>
                    </div>
                </div>

                <footer class="pt-8 border-t border-slate-300 flex flex-wrap items-center justify-between gap-3 text-xs text-[#64748b]">
                    <span>Pembaruan terakhir: {{ date('d M Y') }} &middot; {{ $siteSettings['school_name'] }}</span>
                    <span>Kontak Tata Usaha: <a href="mailto:{{ $siteSettings['school_email'] }}" class="text-[#0084f4] font-semibold hover:underline">{{ $siteSettings['school_email'] }}</a></span>
                </footer>
            </div>
        </div>
    </div>
</div>
@endsection
