package com.example.servicemaintenance

import android.os.Bundle
import android.view.View
import android.widget.ImageView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity

class NotifikasiActivity : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_notifikasi)

        // Tombol kembali
        findViewById<ImageView>(R.id.btnBack).setOnClickListener {
            finish()
        }

        // Tandai semua notifikasi sudah dibaca
        findViewById<View>(R.id.btnTandaiDibaca).setOnClickListener {
            findViewById<View>(R.id.dotTugasBaru).visibility = View.GONE
            findViewById<View>(R.id.dotPengingat).visibility = View.GONE

            Toast.makeText(
                this,
                "Semua notifikasi ditandai sudah dibaca",
                Toast.LENGTH_SHORT
            ).show()
        }

        // Tandai notifikasi tugas baru sudah dibaca
        findViewById<View>(R.id.notifTugasBaru).setOnClickListener {
            findViewById<View>(R.id.dotTugasBaru).visibility = View.GONE
        }

        // Tandai notifikasi pengingat sudah dibaca
        findViewById<View>(R.id.notifPengingat).setOnClickListener {
            findViewById<View>(R.id.dotPengingat).visibility = View.GONE
        }
    }
}