package com.example.servicemaintenance

import android.os.Bundle
import android.text.InputType
import android.widget.Button
import android.widget.EditText
import android.widget.ImageButton
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity

class ChangePasswordActivity : AppCompatActivity() {

    private lateinit var etOldPassword: EditText
    private lateinit var etNewPassword: EditText
    private lateinit var etConfirmPassword: EditText

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_change_password)

        etOldPassword = findViewById(R.id.etOldPassword)
        etNewPassword = findViewById(R.id.etNewPassword)
        etConfirmPassword = findViewById(R.id.etConfirmPassword)

        findViewById<ImageButton>(R.id.btnBack).setOnClickListener {
            finish()
        }

        findViewById<Button>(R.id.btnSavePassword).setOnClickListener {
            validatePassword()
        }

        findViewById<ImageButton>(R.id.btnToggleOld).setOnClickListener {
            togglePassword(etOldPassword)
        }

        findViewById<ImageButton>(R.id.btnToggleNew).setOnClickListener {
            togglePassword(etNewPassword)
        }

        findViewById<ImageButton>(R.id.btnToggleConfirm).setOnClickListener {
            togglePassword(etConfirmPassword)
        }
    }

    private fun togglePassword(field: EditText) {
        val cursor = field.selectionStart
        val isVisible =
            field.inputType == (InputType.TYPE_CLASS_TEXT or
                    InputType.TYPE_TEXT_VARIATION_VISIBLE_PASSWORD)

        field.inputType = if (isVisible) {
            InputType.TYPE_CLASS_TEXT or
                    InputType.TYPE_TEXT_VARIATION_PASSWORD
        } else {
            InputType.TYPE_CLASS_TEXT or
                    InputType.TYPE_TEXT_VARIATION_VISIBLE_PASSWORD
        }

        field.setSelection(cursor.coerceIn(0, field.text.length))
    }

    private fun validatePassword() {
        val oldPassword = etOldPassword.text.toString()
        val newPassword = etNewPassword.text.toString()
        val confirmPassword = etConfirmPassword.text.toString()

        when {
            oldPassword.isBlank() ||
                    newPassword.isBlank() ||
                    confirmPassword.isBlank() -> {
                showMessage("Semua kolom wajib diisi.")
            }

            newPassword.length < 8 -> {
                showMessage("Kata sandi baru minimal 8 karakter.")
            }

            newPassword == oldPassword -> {
                showMessage("Kata sandi baru harus berbeda.")
            }

            newPassword != confirmPassword -> {
                showMessage("Konfirmasi kata sandi tidak cocok.")
            }

            else -> {
                // API ganti kata sandi akan dipanggil di sini.
                showMessage(
                    "Validasi berhasil. Integrasikan dengan backend API."
                )
            }
        }
    }

    private fun showMessage(message: String) {
        Toast.makeText(this, message, Toast.LENGTH_SHORT).show()
    }
}
