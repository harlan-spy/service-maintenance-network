package com.example.servicemaintenance

import android.content.Intent
import android.os.Bundle
import android.view.View
import android.widget.Button
import android.widget.TextView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class DashboardActivity : AppCompatActivity() {

    private lateinit var tvNama: TextView
    private lateinit var tvTotalTugas: TextView
    private lateinit var tvMenunggu: TextView
    private lateinit var tvDiproses: TextView
    private lateinit var tvSelesai: TextView
    private lateinit var tvStatus: TextView

    private var permintaanDashboard: Call<DashboardResponse>? = null

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_dashboard)

        tvNama = findViewById(R.id.tvNama)
        tvTotalTugas = findViewById(R.id.tvTotalTugas)
        tvMenunggu = findViewById(R.id.tvMenunggu)
        tvDiproses = findViewById(R.id.tvDiproses)
        tvSelesai = findViewById(R.id.tvSelesai)
        tvStatus = findViewById(R.id.tvStatus)

        // Tombol Lihat Tugas
        findViewById<Button>(R.id.btnLihatTugas)
            .setOnClickListener {
                bukaHalamanTugas()
            }

        // Navigasi bawah
        findViewById<View>(R.id.navBeranda)
            .setOnClickListener {
                // Sudah berada di halaman Beranda.
                // Tidak perlu membuka DashboardActivity lagi.
                loadDashboard()
            }

        findViewById<View>(R.id.navTugas)
            .setOnClickListener {
                bukaHalamanTugas()
            }

        findViewById<View>(R.id.navRiwayat)
            .setOnClickListener {
                startActivity(
                    Intent(this, RiwayatActivity::class.java)
                )
            }
        findViewById<View>(R.id.navProfil).setOnClickListener {
            startActivity(Intent(this, ProfilActivity::class.java))
            finish()
        }

        loadDashboard()
    }

    private fun bukaHalamanTugas() {
        startActivity(
            Intent(this, TugasActivity::class.java)
        )
    }

    private fun loadDashboard() {
        val prefs = getSharedPreferences(
            "ServiceMaintenance",
            MODE_PRIVATE
        )

        val token = prefs.getString("token", null)

        if (token.isNullOrBlank()) {
            Toast.makeText(
                this,
                "Token tidak ditemukan. Silakan login kembali.",
                Toast.LENGTH_LONG
            ).show()

            finish()
            return
        }

        tvStatus.text = "Memuat data dashboard..."

        permintaanDashboard?.cancel()

        permintaanDashboard =
            RetrofitClient.api.dashboard("Bearer $token")

        permintaanDashboard?.enqueue(
            object : Callback<DashboardResponse> {

                override fun onResponse(
                    call: Call<DashboardResponse>,
                    response: Response<DashboardResponse>
                ) {
                    if (isFinishing || isDestroyed) return

                    if (response.isSuccessful) {
                        val hasil = response.body()

                        if (hasil?.success == true) {
                            val data = hasil.data
                            val teknisi = data?.teknisi
                            val statistik = data?.statistik

                            val nama = teknisi?.nama
                                ?: intent.getStringExtra("nama")
                                ?: "Teknisi"

                            tvNama.text = "Halo, $nama 👋"

                            tvTotalTugas.text =
                                (statistik?.total_tugas ?: 0).toString()

                            tvMenunggu.text =
                                (statistik?.menunggu ?: 0).toString()

                            tvDiproses.text =
                                (statistik?.diproses ?: 0).toString()

                            tvSelesai.text =
                                (statistik?.selesai ?: 0).toString()

                            tvStatus.text = ""
                        } else {
                            tvStatus.text =
                                hasil?.message
                                    ?: "Data dashboard gagal dimuat."
                        }
                    } else {
                        tvStatus.text = when (response.code()) {
                            401 ->
                                "Sesi login tidak valid. Silakan login kembali."
                            403 ->
                                "Akses dashboard ditolak."
                            404 ->
                                "Data teknisi tidak ditemukan."
                            else ->
                                "Gagal memuat dashboard (${response.code()})."
                        }
                    }
                }

                override fun onFailure(
                    call: Call<DashboardResponse>,
                    t: Throwable
                ) {
                    if (isFinishing || isDestroyed) return
                    if (call.isCanceled) return

                    tvStatus.text =
                        "Gagal terhubung ke server: " +
                                (t.message ?: "Periksa koneksi.")
                }
            }
        )
    }

    override fun onDestroy() {
        permintaanDashboard?.cancel()
        super.onDestroy()
    }
}