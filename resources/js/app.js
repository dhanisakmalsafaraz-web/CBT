import Chart from 'chart.js/auto';
import DataTable from 'datatables.net';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';
import { Html5Qrcode } from 'html5-qrcode';
import {
    Award,
    ArrowDown,
    ArrowUp,
    ArrowUpDown,
    BookOpen,
    Building2,
    Calendar,
    Check,
    ClipboardCheck,
    Download,
    Edit3,
    FileSpreadsheet,
    FileText,
    GraduationCap,
    Home,
    LogOut,
    MapPin,
    Menu,
    MoreHorizontal,
    Plus,
    Printer,
    QrCode,
    Search,
    ShieldCheck,
    Trash2,
    UserCheck,
    Users,
    X,
    createIcons,
} from 'lucide';
import { jalankanAnimasi } from './animasi.js';

function pasangIkon() {
    createIcons({
        icons: {
            Award,
            ArrowDown,
            ArrowUp,
            ArrowUpDown,
            BookOpen,
            Building2,
            Calendar,
            Check,
            ClipboardCheck,
            Download,
            Edit3,
            FileSpreadsheet,
            FileText,
            GraduationCap,
            Home,
            LogOut,
            MapPin,
            Menu,
            MoreHorizontal,
            Plus,
            Printer,
            QrCode,
            Search,
            ShieldCheck,
            Trash2,
            UserCheck,
            Users,
            X,
        },
        attrs: {
            'stroke-width': 1.5,
            width: 18,
            height: 18,
        },
    });
}

function siapkanFlash() {
    document.querySelectorAll('[data-flash]').forEach((bar) => {
        const tombolTutup = bar.querySelector('[data-flash-tutup]');
        if (tombolTutup) {
            tombolTutup.addEventListener('click', () => bar.remove());
        }
        window.setTimeout(() => {
            if (bar.isConnected) {
                bar.remove();
            }
        }, 5500);
    });
}

function siapkanModalHapus() {
    const modal = document.getElementById('modal-hapus');
    const form = document.getElementById('form-hapus');
    const namaTarget = document.getElementById('modal-hapus-nama');
    if (!modal || !form || !namaTarget) {
        return;
    }

    document.querySelectorAll('[data-buka-hapus]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            form.setAttribute('action', tombol.dataset.url || '#');
            namaTarget.textContent = tombol.dataset.nama || 'data ini';
            modal.classList.add('terbuka');
            const batalBtn = modal.querySelector('[data-tutup-modal]');
            if (batalBtn) {
                batalBtn.focus();
            }
        });
    });

    modal.querySelectorAll('[data-tutup-modal]').forEach((tombol) => {
        tombol.addEventListener('click', () => modal.classList.remove('terbuka'));
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.classList.remove('terbuka');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('terbuka')) {
            modal.classList.remove('terbuka');
        }
    });
}

function siapkanDrawerMobile() {
    const tombol = document.getElementById('tombol-lainnya-mobile');
    const drawer = document.getElementById('drawer-lainnya');
    if (!tombol || !drawer) {
        return;
    }
    tombol.addEventListener('click', () => {
        drawer.classList.toggle('terbuka');
    });
    document.addEventListener('click', (event) => {
        if (!drawer.contains(event.target) && !tombol.contains(event.target)) {
            drawer.classList.remove('terbuka');
        }
    });
}

function siapkanDataTables() {
    document.querySelectorAll('[data-datatable]').forEach((tabel) => {
        new DataTable(tabel, {
            pageLength: 10,
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ baris',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada data',
                zeroRecords: 'Tidak ada data yang cocok',
                paginate: {
                    previous: 'Sebelumnya',
                    next: 'Berikutnya',
                },
            },
        });
    });
}

function siapkanGrafik() {
    document.querySelectorAll('[data-chart]').forEach((canvas) => {
        const jenis = canvas.dataset.chartJenis || 'bar';
        const isi = JSON.parse(canvas.dataset.chartIsi || '{}');

        new Chart(canvas, {
            type: jenis,
            data: isi,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: jenis === 'doughnut' || (isi.datasets && isi.datasets.length > 1),
                        labels: {
                            color: '#15181C',
                            font: { family: 'Hanken Grotesk', size: 12 },
                        },
                    },
                },
                scales:
                    jenis === 'doughnut'
                        ? {}
                        : {
                              x: {
                                  grid: { display: false },
                                  ticks: {
                                      color: '#626870',
                                      font: { family: 'JetBrains Mono', size: 11 },
                                  },
                              },
                              y: {
                                  beginAtZero: true,
                                  grid: { color: '#E2DDD1' },
                                  ticks: {
                                      precision: 0,
                                      color: '#626870',
                                      font: { family: 'JetBrains Mono', size: 11 },
                                  },
                              },
                          },
            },
        });
    });
}

function siapkanPemindaiQr() {
    const wadahKamera = document.getElementById('pembaca-qr');
    const tombolMulai = document.getElementById('tombol-mulai-qr');
    const tombolBerhenti = document.getElementById('tombol-stop-qr');
    const inputToken = document.getElementById('input-token-qr');
    const formScan = document.getElementById('form-scan-qr');
    const infoStatus = document.getElementById('status-kamera-qr');

    if (!wadahKamera || !tombolMulai || !inputToken || !formScan) {
        return;
    }

    let scanner = null;
    let sedangAktif = false;

    const hentikanKamera = async () => {
        if (scanner && sedangAktif) {
            try {
                await scanner.stop();
                await scanner.clear();
            } catch {
                // Abaikan error saat kamera sudah berhenti
            }
            sedangAktif = false;
        }
        if (tombolBerhenti) {
            tombolBerhenti.style.display = 'none';
        }
        tombolMulai.style.display = 'inline-flex';
    };

    tombolMulai.addEventListener('click', async () => {
        if (sedangAktif) {
            return;
        }
        try {
            scanner = new Html5Qrcode('pembaca-qr');
            if (infoStatus) {
                infoStatus.textContent = 'Membuka kamera... arahkan ke QR Code DUDI.';
            }
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                async (decodedText) => {
                    inputToken.value = decodedText.trim();
                    await hentikanKamera();
                    formScan.submit();
                },
                () => {}
            );
            sedangAktif = true;
            tombolMulai.style.display = 'none';
            if (tombolBerhenti) {
                tombolBerhenti.style.display = 'inline-flex';
            }
        } catch {
            if (infoStatus) {
                infoStatus.textContent = 'Kamera tidak tersedia atau izin ditolak. Gunakan input token di bawah.';
            }
        }
    });

    if (tombolBerhenti) {
        tombolBerhenti.addEventListener('click', async () => {
            await hentikanKamera();
            if (infoStatus) {
                infoStatus.textContent = 'Kamera dihentikan.';
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    pasangIkon();
    siapkanFlash();
    siapkanModalHapus();
    siapkanDrawerMobile();
    siapkanDataTables();
    siapkanGrafik();
    siapkanPemindaiQr();
    jalankanAnimasi();
});
