package com.example.servicemaintenance

import android.content.Intent
import android.os.Bundle
import android.graphics.Color
import android.content.res.ColorStateList
import android.graphics.Typeface
import android.graphics.drawable.GradientDrawable
import android.view.Gravity
import android.view.View
import android.widget.Button
import android.widget.LinearLayout
import android.widget.TextView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class TugasActivity : AppCompatActivity() {

    private lateinit var containerTugas: LinearLayout
    private lateinit var tvPesanKosong: TextView

    private lateinit var tvTotalTugas: TextView
    private lateinit var tvMenunggu: TextView
    private lateinit var tvDiproses: TextView
    private lateinit var tvSelesai: TextView

    private lateinit var btnSemua: Button
    private lateinit var btnMenunggu: Button
    private lateinit var btnDiproses: Button

    private var semuaTugas: List<TugasData> = emptyList()
    private var filterAktif = "Semua"
    private var permintaanSedangBerjalan = false

    private val token: String
        get() = getSharedPreferences(
            "ServiceMaintenance",
            MODE_PRIVATE
        ).getString("token", "").orEmpty()

    private val warnaCokelat = Color.parseColor("#382600")
    private val warnaKrem = Color.parseColor("#FFF8EA")
    private val warnaEmas = Color.parseColor("#FFCC00")
    private val warnaTeksSekunder = Color.parseColor("#78684F")
    private val warnaBiru = Color.parseColor("#1684CC")
    private val warnaHijau = Color.parseColor("#15966C")

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_tugas)

        containerTugas = findViewById(R.id.containerTugas)
        tvPesanKosong = findViewById(R.id.tvPesanKosong)

        tvTotalTugas = findViewById(R.id.tvTotalTugas)
        tvMenunggu = findViewById(R.id.tvMenunggu)
        tvDiproses = findViewById(R.id.tvDiproses)
        tvSelesai = findViewById(R.id.tvSelesai)

        btnSemua = findViewById(R.id.btnSemua)
        btnMenunggu = findViewById(R.id.btnFilterMenunggu)
        btnDiproses = findViewById(R.id.btnFilterDiproses)

        btnSemua.setOnClickListener {
            filterTugas("Semua")
        }

        btnMenunggu.setOnClickListener {
            filterTugas("Menunggu")
        }

        btnDiproses.setOnClickListener {
            filterTugas("Diproses")
        }

        findViewById<View>(R.id.navBeranda).setOnClickListener {
            val intent = Intent(this, DashboardActivity::class.java)
            intent.flags = Intent.FLAG_ACTIVITY_CLEAR_TOP or
                    Intent.FLAG_ACTIVITY_SINGLE_TOP
            startActivity(intent)
            finish()
        }

        findViewById<View>(R.id.navTugas).setOnClickListener {
            // Halaman tugas sedang terbuka.
        }

        findViewById<View>(R.id.navRiwayat).setOnClickListener {
            startActivity(
                Intent(this, RiwayatActivity::class.java)
            )
        }

        findViewById<View>(R.id.navProfil).setOnClickListener {
            startActivity(Intent(this, ProfilActivity::class.java))
            finish()
        }

        filterTugas("Semua")
        muatTugas()
    }

    private fun muatTugas() {
        if (permintaanSedangBerjalan) return

        if (token.isBlank()) {
            Toast.makeText(
                this,
                "Sesi login tidak ditemukan. Silakan login kembali.",
                Toast.LENGTH_LONG
            ).show()
            finish()
            return
        }

        permintaanSedangBerjalan = true
        tvPesanKosong.visibility = View.VISIBLE
        tvPesanKosong.text = "Memuat daftar tugas..."

        RetrofitClient.api.daftarTugas("Bearer $token")
            .enqueue(object : Callback<TugasResponse> {

                override fun onResponse(
                    call: Call<TugasResponse>,
                    response: Response<TugasResponse>
                ) {
                    permintaanSedangBerjalan = false

                    if (isFinishing || isDestroyed) return

                    val hasil = response.body()

                    if (response.isSuccessful && hasil?.success == true) {
                        semuaTugas = hasil.data.orEmpty()
                        perbaruiStatistik()
                        tampilkanTugas()
                    } else {
                        semuaTugas = emptyList()
                        perbaruiStatistik()
                        containerTugas.removeAllViews()

                        tvPesanKosong.text = when (response.code()) {
                            401, 403 ->
                                "Sesi login berakhir atau akses ditolak."
                            else ->
                                hasil?.message
                                    ?: "Gagal memuat tugas (${response.code()})."
                        }

                        tvPesanKosong.visibility = View.VISIBLE
                    }
                }

                override fun onFailure(
                    call: Call<TugasResponse>,
                    t: Throwable
                ) {
                    permintaanSedangBerjalan = false

                    if (isFinishing || isDestroyed) return

                    tvPesanKosong.text =
                        "Koneksi gagal. Periksa server dan jaringan kamu."
                    tvPesanKosong.visibility = View.VISIBLE

                    Toast.makeText(
                        this@TugasActivity,
                        t.localizedMessage ?: "Terjadi kesalahan koneksi",
                        Toast.LENGTH_LONG
                    ).show()
                }
            })
    }

    private fun perbaruiStatistik() {
        tvTotalTugas.text = semuaTugas.size.toString()

        tvMenunggu.text = semuaTugas.count {
            it.status.equals("Menunggu", ignoreCase = true)
        }.toString()

        tvDiproses.text = semuaTugas.count {
            it.status.equals("Diproses", ignoreCase = true)
        }.toString()

        tvSelesai.text = semuaTugas.count {
            it.status.equals("Selesai", ignoreCase = true)
        }.toString()
    }

    private fun filterTugas(status: String) {
        filterAktif = status

        aturWarnaTombol(btnSemua, status == "Semua")
        aturWarnaTombol(btnMenunggu, status == "Menunggu")
        aturWarnaTombol(btnDiproses, status == "Diproses")

        if (::containerTugas.isInitialized) {
            tampilkanTugas()
        }
    }

    private fun aturWarnaTombol(
        tombol: Button,
        aktif: Boolean
    ) {
        tombol.backgroundTintList = ColorStateList.valueOf(
            if (aktif) warnaEmas else warnaKrem
        )
        tombol.setTextColor(warnaCokelat)
    }

    private fun tampilkanTugas() {
        containerTugas.removeAllViews()

        val tugasAktif = semuaTugas.filter {
            it.status.equals("Menunggu", ignoreCase = true) ||
                    it.status.equals("Diproses", ignoreCase = true)
        }

        val tugasDitampilkan = when (filterAktif) {
            "Menunggu" -> tugasAktif.filter {
                it.status.equals("Menunggu", ignoreCase = true)
            }

            "Diproses" -> tugasAktif.filter {
                it.status.equals("Diproses", ignoreCase = true)
            }

            else -> tugasAktif
        }

        if (tugasDitampilkan.isEmpty()) {
            tvPesanKosong.text = when {
                tugasAktif.isEmpty() ->
                    "Belum ada tugas aktif. Tugas yang selesai bisa dilihat di Riwayat."

                else ->
                    "Tidak ada tugas berstatus $filterAktif."
            }

            tvPesanKosong.visibility = View.VISIBLE
            return
        }

        tvPesanKosong.visibility = View.GONE

        tugasDitampilkan.forEach { tugas ->
            containerTugas.addView(buatKartuTugas(tugas))
        }
    }


    private fun buatKartuTugas(tugas: TugasData): View {
        val laporan = tugas.laporan

        val kartu = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            setPadding(dp(16), dp(14), dp(16), dp(14))
            background = bentuk(warnaKrem, 16)
            isClickable = true
            isFocusable = true
            elevation = dp(2).toFloat()
        }

        kartu.layoutParams = LinearLayout.LayoutParams(
            LinearLayout.LayoutParams.MATCH_PARENT,
            LinearLayout.LayoutParams.WRAP_CONTENT
        ).apply {
            bottomMargin = dp(12)
        }

        // Baris ID laporan dan status
        val barisAtas = LinearLayout(this).apply {
            orientation = LinearLayout.HORIZONTAL
            gravity = Gravity.CENTER_VERTICAL
        }

        val tvId = TextView(this).apply {
            text = tugas.laporan_id?.let {
                "Laporan #LP-${it.toString().padStart(4, '0')}"
            } ?: "Laporan #${tugas.id ?: "-"}"

            textSize = 12f
            setTextColor(warnaCokelat)
            setTypeface(null, Typeface.BOLD)
        }

        barisAtas.addView(
            tvId,
            LinearLayout.LayoutParams(0, -2, 1f)
        )

        val status = tugas.status
            ?.takeIf { it.isNotBlank() }
            ?: "Tidak diketahui"

        val warnaStatus = when (status.lowercase()) {
            "menunggu" -> warnaEmas
            "diproses" -> warnaBiru
            "selesai" -> warnaHijau
            else -> Color.LTGRAY
        }

        val tvStatus = TextView(this).apply {
            text = status
            textSize = 10f
            setTypeface(null, Typeface.BOLD)
            setTextColor(
                if (status.equals("Menunggu", true)) {
                    warnaCokelat
                } else {
                    Color.WHITE
                }
            )
            setPadding(dp(10), dp(5), dp(10), dp(5))
            background = bentuk(warnaStatus, 20)
        }

        barisAtas.addView(tvStatus)
        kartu.addView(barisAtas)

        // Judul gangguan
        val tvJudul = TextView(this).apply {
            text = laporan?.judul
                ?.takeIf { it.isNotBlank() }
                ?: tugas.perintah_admin
                    ?.takeIf { it.isNotBlank() }
                        ?: "Gangguan WiFi"

            textSize = 15f
            setTextColor(warnaCokelat)
            setTypeface(null, Typeface.BOLD)
            setPadding(0, dp(10), 0, dp(4))
            maxLines = 2
            ellipsize = android.text.TextUtils.TruncateAt.END
        }

        kartu.addView(tvJudul)

        // Petunjuk membuka detail
        val tvDetail = TextView(this).apply {
            text = "Lihat detail  ›"
            textSize = 11f
            setTextColor(warnaCokelat)
            gravity = Gravity.END
            setPadding(0, dp(8), 0, 0)
        }

        kartu.addView(tvDetail)

        kartu.setOnClickListener {
            val id = tugas.id

            if (id == null) {
                Toast.makeText(
                    this,
                    "ID tugas tidak valid",
                    Toast.LENGTH_SHORT
                ).show()
            } else {
                bukaDetail(id)
            }
        }

        return kartu
    }


    private fun barisInfo(label: String, isi: String): View {
        val baris = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            setPadding(0, dp(5), 0, dp(5))
        }

        baris.addView(TextView(this).apply {
            text = label
            textSize = 11f
            setTextColor(warnaTeksSekunder)
        })

        baris.addView(TextView(this).apply {
            text = isi
            textSize = 13f
            setTextColor(warnaCokelat)
        })

        return baris
    }

    private fun bentuk(warna: Int, radiusDp: Int): GradientDrawable {
        return GradientDrawable().apply {
            setColor(warna)
            cornerRadius = dp(radiusDp).toFloat()
        }
    }

    private fun dp(nilai: Int): Int {
        return (nilai * resources.displayMetrics.density).toInt()
    }

    private fun bukaDetail(idTugas: Int) {
        val intent = Intent(
            this,
            DetailTugasActivity::class.java
        )
        intent.putExtra("id_tugas", idTugas)
        startActivity(intent)
    }

    override fun onResume() {
        super.onResume()

        if (::containerTugas.isInitialized) {
            muatTugas()
        }
    }
}