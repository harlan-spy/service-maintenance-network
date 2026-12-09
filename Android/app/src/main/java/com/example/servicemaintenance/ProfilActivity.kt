package com.example.servicemaintenance

import android.content.Intent
import android.os.Bundle
import android.widget.TextView
import android.widget.Toast
import androidx.appcompat.app.AlertDialog
import androidx.appcompat.app.AppCompatActivity

class ProfilActivity : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_profil)

        tampilkanDataProfil()
        aturNavigasi()
        aturMenuProfil()
    }

    private fun tampilkanDataProfil() {
        val prefs = getSharedPreferences(
            "ServiceMaintenance",
            MODE_PRIVATE
        )

        val nama = prefs.getString("nama", null)
            ?: prefs.getString("name", null)
            ?: "Teknisi"

        val email = prefs.getString("email", null)
            ?: "Email belum tersedia"

        findViewById<TextView>(R.id.tvNamaProfil).text = nama
        findViewById<TextView>(R.id.tvEmailProfil).text = email
    }

    private fun aturNavigasi() {
        findViewById<android.view.View>(R.id.navBeranda)
            .setOnClickListener {
                val intent = Intent(this, DashboardActivity::class.java)
                intent.flags = Intent.FLAG_ACTIVITY_CLEAR_TOP or
                        Intent.FLAG_ACTIVITY_SINGLE_TOP
                startActivity(intent)
                finish()
            }

        findViewById<android.view.View>(R.id.navTugas)
            .setOnClickListener {
                startActivity(Intent(this, TugasActivity::class.java))
                finish()
            }

        findViewById<android.view.View>(R.id.navRiwayat)
            .setOnClickListener {
                startActivity(Intent(this, RiwayatActivity::class.java))
                finish()
            }

        findViewById<android.view.View>(R.id.navProfil)
            .setOnClickListener {
                // Sudah berada di halaman Profil.
            }
    }

    private fun aturMenuProfil() {
        findViewById<android.view.View>(R.id.menuDataDiri)
            .setOnClickListener {
                startActivity(
                    Intent(this, DataDiriActivity::class.java)
                )
            }

        findViewById<android.view.View>(R.id.menuKeamanan)
            .setOnClickListener {
                val intent = Intent(this, SecurityAccountActivity::class.java)
                startActivity(intent)
            }

        findViewById<android.view.View>(R.id.menuNotifikasi).setOnClickListener {
            startActivity(
                Intent(this, NotifikasiActivity::class.java)
            )
        }

        findViewById<android.view.View>(R.id.menuTentang)
            .setOnClickListener {
                AlertDialog.Builder(this)
                    .setTitle("Tentang Aplikasi")
                    .setMessage(
                        "Lapor WiFi\nAplikasi layanan dan pemeliharaan WiFi."
                    )
                    .setPositiveButton("Tutup", null)
                    .show()
            }

        findViewById<android.view.View>(R.id.btnLogoutProfil)
            .setOnClickListener {
                AlertDialog.Builder(this)
                    .setTitle("Keluar dari Akun")
                    .setMessage("Yakin ingin keluar dari akun?")
                    .setNegativeButton("Batal", null)
                    .setPositiveButton("Keluar") { _, _ ->
                        getSharedPreferences(
                            "ServiceMaintenance",
                            MODE_PRIVATE
                        ).edit().clear().apply()

                        val intent = Intent(
                            this,
                            MainActivity::class.java
                        )
                        intent.flags =
                            Intent.FLAG_ACTIVITY_NEW_TASK or
                                    Intent.FLAG_ACTIVITY_CLEAR_TASK

                        startActivity(intent)
                        finish()
                    }
                    .show()
            }
    }
}
