package com.example.servicemaintenance

import android.app.AlertDialog
import android.os.Bundle
import android.widget.Button
import android.widget.EditText
import android.widget.TextView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class DetailTugasActivity : AppCompatActivity() {

    private val token: String
        get() = getSharedPreferences(
            "ServiceMaintenance",
            MODE_PRIVATE
        ).getString("token", "").orEmpty()

    private var idTugas = -1
    private var statusTugas = ""

    private lateinit var tvIdLaporan: TextView
    private lateinit var tvJudulLaporan: TextView
    private lateinit var tvStatus: TextView
    private lateinit var tvDeskripsi: TextView
    private lateinit var tvNamaPelanggan: TextView
    private lateinit var tvAlamat: TextView
    private lateinit var tvPrioritas: TextView
    private lateinit var tvPerangkat: TextView
    private lateinit var tvInstruksi: TextView
    private lateinit var tvCatatan: TextView
    private lateinit var tvTanggalMulai: TextView
    private lateinit var tvTanggalSelesai: TextView

    private lateinit var btnTambahCatatan: Button
    private lateinit var btnTandaiSelesai: Button

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_detail_tugas)

        idTugas = intent.getIntExtra("id_tugas", -1)

        tvIdLaporan = findViewById(R.id.tvIdLaporan)
        tvJudulLaporan = findViewById(R.id.tvJudulLaporan)
        tvStatus = findViewById(R.id.tvStatus)
        tvDeskripsi = findViewById(R.id.tvDeskripsi)
        tvNamaPelanggan = findViewById(R.id.tvNamaPelanggan)
        tvAlamat = findViewById(R.id.tvAlamat)
        tvPrioritas = findViewById(R.id.tvPrioritas)
        tvPerangkat = findViewById(R.id.tvPerangkat)
        tvInstruksi = findViewById(R.id.tvInstruksi)
        tvCatatan = findViewById(R.id.tvCatatan)
        tvTanggalMulai = findViewById(R.id.tvTanggalMulai)
        tvTanggalSelesai = findViewById(R.id.tvTanggalSelesai)

        btnTambahCatatan = findViewById(R.id.btnTambahCatatan)
        btnTandaiSelesai = findViewById(R.id.btnTandaiSelesai)

        findViewById<TextView>(R.id.btnKembali).setOnClickListener {
            finish()
        }

        btnTambahCatatan.setOnClickListener {
            dialogCatatan()
        }

        btnTandaiSelesai.setOnClickListener {
            when (statusTugas.lowercase()) {
                "menunggu" -> ambilTugas()
                "diproses" -> tandaiSelesai()
                "selesai" -> pesan("Tugas sudah selesai.")
                else -> pesan("Status tugas tidak valid.")
            }
        }

        if (idTugas == -1) {
            pesan("ID tugas tidak valid.")
            finish()
            return
        }

        if (token.isBlank()) {
            pesan("Sesi login tidak ditemukan. Silakan login kembali.")
            finish()
            return
        }

        muatDetail()
    }

    private fun muatDetail() {
        RetrofitClient.api.detailTugas(
            "Bearer $token",
            idTugas
        ).enqueue(object : Callback<DetailTugasResponse> {

            override fun onResponse(
                call: Call<DetailTugasResponse>,
                response: Response<DetailTugasResponse>
            ) {
                if (isFinishing || isDestroyed) return

                val hasil = response.body()

                if (response.isSuccessful && hasil?.success == true) {
                    val detail = hasil.data

                    if (detail == null) {
                        pesan("Data detail tugas kosong.")
                        return
                    }

                    val laporan = detail.laporan

                    tvIdLaporan.text =
                        "Laporan #${laporan?.id ?: detail.laporan_id ?: "-"}"

                    tvJudulLaporan.text =
                        laporan?.judul?.takeIf { it.isNotBlank() }
                            ?: "Detail Gangguan WiFi"

                    tvStatus.text =
                        detail.status?.takeIf { it.isNotBlank() }
                            ?: laporan?.status
                                    ?: "Tidak diketahui"

                    tvDeskripsi.text =
                        laporan?.deskripsi?.takeIf { it.isNotBlank() }
                            ?: "Tidak ada deskripsi gangguan."

                    tvNamaPelanggan.text =
                        laporan?.user?.name?.takeIf { it.isNotBlank() }
                            ?: laporan?.user?.nama
                                    ?: "-"

                    tvAlamat.text =
                        laporan?.alamat?.takeIf { it.isNotBlank() }
                            ?: "Alamat belum tersedia"

                    tvPrioritas.text =
                        "Prioritas: ${laporan?.prioritas ?: "-"}"

                    tvPerangkat.text = laporan?.perangkat ?: "-"
                    tvInstruksi.text = detail.perintah_admin ?: "-"

                    tvCatatan.text =
                        detail.catatan_teknisi?.takeIf { it.isNotBlank() }
                            ?: "Belum ada catatan dari teknisi."

                    tvTanggalMulai.text = detail.tanggal_mulai ?: "-"
                    tvTanggalSelesai.text = detail.tanggal_selesai ?: "-"

                    statusTugas = detail.status.orEmpty()
                    aturTombolAksi()

                } else {
                    pesan(
                        hasil?.message
                            ?: "Gagal memuat detail (${response.code()})."
                    )
                }
            }

            override fun onFailure(
                call: Call<DetailTugasResponse>,
                t: Throwable
            ) {
                if (isFinishing || isDestroyed) return
                pesan("Koneksi gagal. Periksa server dan jaringan.")
            }
        })
    }

    private fun aturTombolAksi() {
        when (statusTugas.lowercase()) {

            "menunggu" -> {
                btnTandaiSelesai.text = "Ambil Tugas"
                btnTandaiSelesai.isEnabled = true
            }

            "diproses" -> {
                btnTandaiSelesai.text = "✓  Tandai Selesai"
                btnTandaiSelesai.isEnabled = true
            }

            "selesai" -> {
                btnTandaiSelesai.text = "✓  Tugas Selesai"
                btnTandaiSelesai.isEnabled = false
            }

            else -> {
                btnTandaiSelesai.text = "Status Tidak Dikenal"
                btnTandaiSelesai.isEnabled = false
            }
        }
    }

    private fun ambilTugas() {
        btnTandaiSelesai.isEnabled = false

        RetrofitClient.api.ambilTugas(
            "Bearer $token",
            idTugas
        ).enqueue(object : Callback<AksiTugasResponse> {

            override fun onResponse(
                call: Call<AksiTugasResponse>,
                response: Response<AksiTugasResponse>
            ) {
                if (isFinishing || isDestroyed) return

                val hasil = response.body()

                if (response.isSuccessful && hasil?.success == true) {
                    pesan(hasil.message ?: "Tugas berhasil diambil.")
                    muatDetail()
                } else {
                    aturTombolAksi()
                    pesan(
                        hasil?.message
                            ?: "Gagal mengambil tugas (${response.code()})."
                    )
                }
            }

            override fun onFailure(
                call: Call<AksiTugasResponse>,
                t: Throwable
            ) {
                if (isFinishing || isDestroyed) return

                aturTombolAksi()
                pesan("Koneksi gagal. Tugas belum dapat diambil.")
            }
        })
    }

    private fun dialogCatatan() {
        val input = EditText(this).apply {
            hint = "Tulis catatan pekerjaan..."
            minLines = 3
            setPadding(32, 24, 32, 24)
        }

        AlertDialog.Builder(this)
            .setTitle("Tambah Catatan")
            .setView(input)
            .setNegativeButton("Batal", null)
            .setPositiveButton("Simpan") { _, _ ->
                val catatan = input.text.toString().trim()

                if (catatan.isBlank()) {
                    pesan("Catatan tidak boleh kosong.")
                } else {
                    pesan(
                        "Endpoint simpan catatan belum tersedia di ApiService."
                    )
                }
            }
            .show()
    }

    private fun tandaiSelesai() {
        btnTandaiSelesai.isEnabled = false

        RetrofitClient.api.selesaikanTugas(
            "Bearer $token",
            idTugas
        ).enqueue(object : Callback<AksiTugasResponse> {

            override fun onResponse(
                call: Call<AksiTugasResponse>,
                response: Response<AksiTugasResponse>
            ) {
                if (isFinishing || isDestroyed) return

                val hasil = response.body()

                if (response.isSuccessful && hasil?.success == true) {
                    pesan(hasil.message ?: "Tugas berhasil diselesaikan.")
                    muatDetail()
                } else {
                    aturTombolAksi()
                    pesan(
                        hasil?.message
                            ?: "Gagal menyelesaikan tugas (${response.code()})."
                    )
                }
            }

            override fun onFailure(
                call: Call<AksiTugasResponse>,
                t: Throwable
            ) {
                if (isFinishing || isDestroyed) return

                aturTombolAksi()
                pesan("Koneksi gagal. Tugas belum dapat diselesaikan.")
            }
        })
    }

    private fun pesan(teks: String) {
        Toast.makeText(
            this,
            teks,
            Toast.LENGTH_LONG
        ).show()
    }
}
