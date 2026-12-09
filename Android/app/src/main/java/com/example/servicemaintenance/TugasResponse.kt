package com.example.servicemaintenance

data class TugasResponse(
    val success: Boolean,
    val data: List<TugasData>?,
    val message: String? = null
)

data class DetailTugasResponse(
    val success: Boolean,
    val data: TugasDetailData?,
    val message: String? = null
)

data class TugasDetailData(
    val id: Int?,
    val laporan_id: Int?,
    val teknisi_id: Int?,
    val perintah_admin: String?,
    val status: String?,
    val catatan_teknisi: String?,
    val tanggal_mulai: String?,
    val tanggal_selesai: String?,
    val laporan: LaporanTugasData?
)

data class LaporanTugasData(
    val id: Int?,
    val user_id: Int?,
    val judul: String? = null,
    val deskripsi: String? = null,
    val alamat: String? = null,
    val perangkat: String? = null,
    val prioritas: String? = null,
    val status: String? = null,
    val user: PenggunaTugasData? = null
)

data class PenggunaTugasData(
    val id: Int?,
    val name: String? = null,
    val nama: String? = null,
    val email: String? = null,
    val no_hp: String? = null
)

data class AksiTugasResponse(
    val success: Boolean,
    val message: String? = null
)