package com.example.servicemaintenance

import android.os.Bundle
import android.view.View
import android.widget.Button
import android.widget.EditText
import android.widget.ProgressBar
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class MainActivity : AppCompatActivity() {

    private lateinit var etEmail: EditText
    private lateinit var etPassword: EditText
    private lateinit var btnLogin: Button
    private lateinit var progressBar: ProgressBar

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        setContentView(R.layout.activity_main)

        etEmail = findViewById(R.id.etEmail)
        etPassword = findViewById(R.id.etPassword)
        btnLogin = findViewById(R.id.btnLogin)
        progressBar = findViewById(R.id.progressBar)

        btnLogin.setOnClickListener {
            login()
        }
    }

    private fun login() {

        val email = etEmail.text.toString().trim()
        val password = etPassword.text.toString()

        if (email.isEmpty()) {
            etEmail.error = "Email wajib diisi"
            etEmail.requestFocus()
            return
        }

        if (password.isEmpty()) {
            etPassword.error = "Password wajib diisi"
            etPassword.requestFocus()
            return
        }

        progressBar.visibility = View.VISIBLE
        btnLogin.isEnabled = false

        RetrofitClient.api.login(email, password)
            .enqueue(object : Callback<LoginResponse> {

                override fun onResponse(
                    call: Call<LoginResponse>,
                    response: Response<LoginResponse>
                ) {
                    progressBar.visibility = View.GONE
                    btnLogin.isEnabled = true

                    if (response.isSuccessful && response.body()?.success == true) {

                        val data = response.body()

                        val token = data?.token

                        if (token != null) {
                            val prefs = getSharedPreferences(
                                "ServiceMaintenance",
                                MODE_PRIVATE
                            )

                            prefs.edit()
                                .putString("token", token)
                                .putString("nama", data?.user?.name ?: "Teknisi")
                                .putString("email", data?.user?.email ?: email)
                                .apply()
                        }

                        val intent = android.content.Intent(
                            this@MainActivity,
                            DashboardActivity::class.java
                        )

                        intent.putExtra(
                            "nama",
                            data?.user?.name ?: "Teknisi"
                        )

                        startActivity(intent)

                        finish()

                    } else {

                        Toast.makeText(
                            this@MainActivity,
                            response.body()?.message ?: "Email atau password salah",
                            Toast.LENGTH_LONG
                        ).show()
                    }
                }

                override fun onFailure(
                    call: Call<LoginResponse>,
                    t: Throwable
                ) {
                    progressBar.visibility = View.GONE
                    btnLogin.isEnabled = true

                    Toast.makeText(
                        this@MainActivity,
                        "Gagal terhubung ke server: ${t.message}",
                        Toast.LENGTH_LONG
                    ).show()
                }
            })
    }
}