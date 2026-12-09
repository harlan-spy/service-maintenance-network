package com.example.servicemaintenance

data class DashboardResponse(
    val success: Boolean,
    val data: DashboardData?,
    val message: String? = null
)

data class DashboardData(
    val teknisi: TeknisiData?,
    val statistik: StatistikData?,
    val tugas: List<TugasData>?
)

data class TeknisiData(
    val id: Int?,
    val user_id: Int?,
    val nama: String?,
    val no_hp: String?,
    val spesialisasi: String?,
    val status: String?
)

data class StatistikData(
    val total_tugas: Int?,
    val menunggu: Int?,
    val diproses: Int?,
    val selesai: Int?
)

data class TugasData(
    val id: Int?,
    val laporan_id: Int?,
    val teknisi_id: Int?,
    val perintah_admin: String?,
    val status: String?,
    val catatan_teknisi: String?,
    val tanggal_mulai: String?,
    val tanggal_selesai: String?,
    val laporan: LaporanTugasData? = null
)