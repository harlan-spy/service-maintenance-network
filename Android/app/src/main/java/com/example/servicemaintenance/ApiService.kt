package com.example.servicemaintenance

import retrofit2.Call
import retrofit2.http.Field
import retrofit2.http.FormUrlEncoded
import retrofit2.http.POST
import retrofit2.http.GET
import retrofit2.http.Header
import retrofit2.http.Path

interface ApiService {

    // Login
    @FormUrlEncoded
    @POST("api/login")
    fun login(
        @Field("email") email: String,
        @Field("password") password: String
    ): Call<LoginResponse>

    // Dashboard teknisi
    @GET("api/teknisi/dashboard")
    fun dashboard(
        @Header("Authorization") token: String
    ): Call<DashboardResponse>

    // Daftar tugas teknisi
    @GET("api/teknisi/tugas")
    fun daftarTugas(
        @Header("Authorization") token: String
    ): Call<TugasResponse>

    // Detail tugas berdasarkan ID perbaikan
    @GET("api/teknisi/tugas/{id}")
    fun detailTugas(
        @Header("Authorization") token: String,
        @Path("id") id: Int
    ): Call<DetailTugasResponse>

    // Ambil tugas
    @POST("api/teknisi/tugas/{id}/ambil")
    fun ambilTugas(
        @Header("Authorization") token: String,
        @Path("id") id: Int
    ): Call<AksiTugasResponse>

    // Tandai tugas selesai
    @POST("api/teknisi/tugas/{id}/selesai")
    fun selesaikanTugas(
        @Header("Authorization") token: String,
        @Path("id") id: Int
    ): Call<AksiTugasResponse>
}
