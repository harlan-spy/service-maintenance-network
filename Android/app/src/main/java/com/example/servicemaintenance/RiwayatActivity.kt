package com.example.servicemaintenance

import android.content.Intent
import android.graphics.Color
import android.graphics.Typeface
import android.graphics.drawable.GradientDrawable
import android.os.Bundle
import android.text.Editable
import android.text.TextWatcher
import android.view.Gravity
import android.view.View
import android.widget.EditText
import android.widget.LinearLayout
import android.widget.ScrollView
import android.widget.TextView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class RiwayatActivity : AppCompatActivity() {

    private lateinit var containerRiwayat: LinearLayout
    private lateinit var tvRiwayatKosong: TextView
    private lateinit var etCariRiwayat: EditText

    private var semuaRiwayat = listOf<TugasData>()

    private val cokelat = Color.rgb(56, 38, 0)
    private val krem = Color.rgb(255, 248, 234)
    private val kuning = Color.rgb(255, 204, 0)
    private val hijau = Color.rgb(24, 135, 76)
    private val teksCokelat = Color.rgb(94, 71, 43)

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_riwayat)

        containerRiwayat = findViewById(R.id.containerRiwayat)
        tvRiwayatKosong = findViewById(R.id.tvRiwayatKosong)
        etCariRiwayat = findViewById(R.id.etCariRiwayat)

        etCariRiwayat.addTextChangedListener(object : TextWatcher {
            override fun beforeTextChanged(
                s: CharSequence?, start: Int, count: Int, after: Int
            ) {}

            override fun onTextChanged(
                s: CharSequence?, start: Int, before: Int, count: Int
            ) {
                tampilkanRiwayat(s?.toString().orEmpty())
            }

            override fun afterTextChanged(s: Editable?) {}
        })

        aturNavigasi()
        ambilRiwayat()
    }

    private fun ambilRiwayat() {
        val token = getSharedPreferences(
            "ServiceMaintenance",
            MODE_PRIVATE
        ).getString("token", "").orEmpty()

        if (token.isBlank()) {
            Toast.makeText(
                this,
                "Silakan login kembali.",
                Toast.LENGTH_SHORT
            ).show()
            return
        }

        RetrofitClient.api.daftarTugas("Bearer $token")
            .enqueue(object : Callback<TugasResponse> {

                override fun onResponse(
                    call: Call<TugasResponse>,
                    response: Response<TugasResponse>
                ) {
                    if (response.isSuccessful) {
                        semuaRiwayat = response.body()?.data
                            .orEmpty()
                            .filter {
                                it.status.equals(
                                    "Selesai",
                                    ignoreCase = true
                                )
                            }
                            .sortedByDescending {
                                it.tanggal_selesai.orEmpty()
                            }

                        tampilkanRiwayat(etCariRiwayat.text.toString())
                    } else {
                        Toast.makeText(
                            this@RiwayatActivity,
                            "Gagal mengambil riwayat tugas (${response.code()}).",
                            Toast.LENGTH_LONG
                        ).show()
                    }
                }

                override fun onFailure(
                    call: Call<TugasResponse>,
                    t: Throwable
                ) {
                    Toast.makeText(
                        this@RiwayatActivity,
                        "Koneksi gagal: ${t.localizedMessage ?: "periksa internet"}",
                        Toast.LENGTH_LONG
                    ).show()
                }
            })
    }

    private fun tampilkanRiwayat(kataKunci: String) {
        containerRiwayat.removeAllViews()

        val kata = kataKunci.trim()

        val hasil = semuaRiwayat.filter { tugas ->
            val judul = tugas.laporan?.judul.orEmpty()
            val idLaporan = tugas.laporan_id.toString()

            judul.contains(kata, ignoreCase = true) ||
                    idLaporan.contains(kata, ignoreCase = true)
        }

        if (hasil.isEmpty()) {
            tvRiwayatKosong.text = if (semuaRiwayat.isEmpty()) {
                "Belum ada riwayat tugas yang selesai."
            } else {
                "Riwayat tugas tidak ditemukan."
            }

            tvRiwayatKosong.visibility = View.VISIBLE
            return
        }

        tvRiwayatKosong.visibility = View.GONE

        hasil.forEach { tugas ->
            containerRiwayat.addView(buatKartuRiwayat(tugas))
        }
    }

    private fun buatKartuRiwayat(tugas: TugasData): View {
        val kartu = LinearLayout(this).apply {
            orientation = LinearLayout.HORIZONTAL
            gravity = Gravity.CENTER_VERTICAL
            setPadding(dp(14), dp(18), dp(12), dp(18))
            background = bentuk(krem, 18)
        }

        val jarak = LinearLayout.LayoutParams(
            LinearLayout.LayoutParams.MATCH_PARENT,
            LinearLayout.LayoutParams.WRAP_CONTENT
        ).apply {
            bottomMargin = dp(12)
        }

        val lingkaran = TextView(this).apply {
            text = "✓"
            textSize = 27f
            setTextColor(Color.WHITE)
            gravity = Gravity.CENTER
            typeface = Typeface.DEFAULT_BOLD
            background = bentuk(hijau, 100)
        }

        kartu.addView(
            lingkaran,
            LinearLayout.LayoutParams(dp(54), dp(54)).apply {
                marginEnd = dp(14)
            }
        )

        val kolomInfo = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
        }

        val judul = tugas.laporan?.judul
            ?.takeIf { it.isNotBlank() }
            ?: "Laporan #${tugas.laporan_id}"

        val id = TextView(this).apply {
            text = "Laporan #${tugas.laporan_id}"
            textSize = 13f
            setTextColor(teksCokelat)
        }

        val tvJudul = TextView(this).apply {
            text = judul
            textSize = 16f
            setTextColor(cokelat)
            typeface = Typeface.DEFAULT_BOLD
            maxLines = 2
        }

        val perangkat = tugas.laporan?.perangkat
            ?.takeIf { it.isNotBlank() }
            ?: "Perangkat tidak tersedia"

        val tvPerangkat = TextView(this).apply {
            text = "▣  $perangkat"
            textSize = 13f
            setTextColor(teksCokelat)
            setPadding(0, dp(7), 0, 0)
        }

        val tanggal = tugas.tanggal_selesai
            ?.takeIf { it.isNotBlank() }
            ?: "Tanggal tidak tersedia"

        val tvTanggal = TextView(this).apply {
            text = "▢  Selesai · $tanggal"
            textSize = 12f
            setTextColor(teksCokelat)
            setPadding(0, dp(5), 0, 0)
        }

        kolomInfo.addView(id)
        kolomInfo.addView(tvJudul)
        kolomInfo.addView(tvPerangkat)
        kolomInfo.addView(tvTanggal)

        kartu.addView(
            kolomInfo,
            LinearLayout.LayoutParams(0, LinearLayout.LayoutParams.WRAP_CONTENT, 1f)
        )

        val sisiKanan = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            gravity = Gravity.CENTER
        }

        val badge = TextView(this).apply {
            text = "Selesai"
            textSize = 12f
            setTextColor(Color.WHITE)
            typeface = Typeface.DEFAULT_BOLD
            gravity = Gravity.CENTER
            setPadding(dp(12), dp(8), dp(12), dp(8))
            background = bentuk(hijau, 100)
        }

        val panah = TextView(this).apply {
            text = "›"
            textSize = 30f
            setTextColor(teksCokelat)
            gravity = Gravity.CENTER
        }

        sisiKanan.addView(badge)
        sisiKanan.addView(panah)

        kartu.addView(
            sisiKanan,
            LinearLayout.LayoutParams(
                LinearLayout.LayoutParams.WRAP_CONTENT,
                LinearLayout.LayoutParams.WRAP_CONTENT
            ).apply {
                marginStart = dp(8)
            }
        )

        kartu.setOnClickListener {
            val intent = Intent(this, DetailTugasActivity::class.java)
            intent.putExtra("id_tugas", tugas.id)
            startActivity(intent)
        }

        return kartu.also {
            it.layoutParams = jarak
        }
    }

    private fun aturNavigasi() {
        findViewById<View>(R.id.navBeranda).setOnClickListener {
            val intent = Intent(this, DashboardActivity::class.java)
            intent.flags = Intent.FLAG_ACTIVITY_CLEAR_TOP or
                    Intent.FLAG_ACTIVITY_SINGLE_TOP
            startActivity(intent)
            finish()
        }

        findViewById<View>(R.id.navTugas).setOnClickListener {
            startActivity(Intent(this, TugasActivity::class.java))
            finish()
        }

        findViewById<View>(R.id.navRiwayat).setOnClickListener {
            // Sudah berada di halaman Riwayat.
        }

        findViewById<View>(R.id.navProfil).setOnClickListener {
            startActivity(Intent(this, ProfilActivity::class.java))
            finish()
        }
    }

    private fun bentuk(warna: Int, radius: Int): GradientDrawable {
        return GradientDrawable().apply {
            setColor(warna)
            cornerRadius = dp(radius).toFloat()
        }
    }

    private fun dp(nilai: Int): Int {
        return (nilai * resources.displayMetrics.density).toInt()
    }
}
