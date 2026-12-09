package com.example.servicemaintenance

import android.app.AlertDialog
import android.content.Intent
import android.os.Bundle
import android.widget.ImageButton
import android.widget.LinearLayout
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity

class SecurityAccountActivity : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_security_account)

        findViewById<ImageButton>(R.id.btnBack).setOnClickListener {
            finish()
        }

        findViewById<LinearLayout>(R.id.menuChangePassword)
            .setOnClickListener {
                // Sesuaikan dengan nama Activity formulir milikmu.
                startActivity(
                    Intent(this, ChangePasswordActivity::class.java)
                )
            }

        findViewById<LinearLayout>(R.id.menuLogout)
            .setOnClickListener {
                showLogoutConfirmation()
            }
    }

    private fun showLogoutConfirmation() {
        AlertDialog.Builder(this)
            .setTitle("Keluar dari Akun")
            .setMessage("Apakah kamu yakin ingin keluar dari akun?")
            .setNegativeButton("Batal", null)
            .setPositiveButton("Keluar") { _, _ ->
                logout()
            }
            .show()
    }

    private fun logout() {
        // Sesuaikan nama penyimpanan dengan yang dipakai saat login.
        getSharedPreferences("user_session", MODE_PRIVATE)
            .edit()
            .clear()
            .apply()

        Toast.makeText(
            this,
            "Kamu telah keluar dari akun",
            Toast.LENGTH_SHORT
        ).show()

        val intent = Intent(this, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_NEW_TASK or
                    Intent.FLAG_ACTIVITY_CLEAR_TASK
        }
        startActivity(intent)
        finish()
    }
}
