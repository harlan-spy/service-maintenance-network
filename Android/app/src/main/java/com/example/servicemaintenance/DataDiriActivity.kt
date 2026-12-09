package com.example.servicemaintenance

import android.os.Bundle
import android.widget.TextView
import androidx.appcompat.app.AppCompatActivity

class DataDiriActivity : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_data_diri)

        val prefs = getSharedPreferences(
            "ServiceMaintenance",
            MODE_PRIVATE
        )

        val nama = prefs.getString("nama", null)
            ?: prefs.getString("name", null)
            ?: "Teknisi"

        val email = prefs.getString("email", null)
            ?: "Email belum tersedia"

        val telepon = prefs.getString("nomor_telepon", null)
            ?: prefs.getString("no_telepon", null)
            ?: "Nomor telepon belum tersedia"

        findViewById<TextView>(R.id.tvNamaDataDiri).text = nama
        findViewById<TextView>(R.id.tvEmailDataDiri).text = email
        findViewById<TextView>(R.id.tvTeleponDataDiri).text = telepon

        findViewById<android.widget.ImageView>(R.id.btnKembali)
            .setOnClickListener {
                finish()
            }
    }
}
