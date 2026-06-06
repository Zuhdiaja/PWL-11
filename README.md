## Jobsheet 16
Muhammad Zuhdi Yudadharma <br>
244107020017 <br>
TI - 2F

## JOBSHEET – RESTful API

## Praktikum 1: Membuat autentikasi token pada RESTful API
## langkah-langkah

1. buat proyek baru PWL-11<br>
![alt text](imgjobhseet/api1.png)

2. Tambahkan package laravel sanctum<br>
![alt text](imgjobhseet/api2.png)

3. konfigurasi sanctum sesuai kebutuhan dan juga digunakan untuk
mendapatkan skema migration.<br>
![alt text](imgjobhseet/api3.png)

4. Sisipkan trait HasApiTokens ke dalam fileUser.php<br>
![alt text](imgjobhseet/api4.png)

5. buat database<br>
![alt text](imgjobhseet/api5.png)

6. tambahkan trait ApiResponse.php<br>
![alt text](imgjobhseet/api6.png)

7. Selain itu buatlah juga custom request untuk menangani request spesifik terhadap API.<br>
![alt text](imgjobhseet/api7.png)

8. class ApiRequest diganti menjadi abstract class ApiRequest<br>
![alt text](imgjobhseet/api8.png)

9. Buat controller dan Tambahkan Trait ApiResponse ke dalam Api/AuthController<br>
![alt text](imgjobhseet/api9.png)
![alt text](imgjobhseet/api10.png)

10. Buatlah custom request dan beri nama dengan RegisterRequest dan ubah parent class menjadi ApiRequest.<br>
![alt text](imgjobhseet/api11.png)
![alt text](imgjobhseet/api12.png)

11. Tambahkan function register dengan parameter RegisterRequest pada Api/AuthController.<Br>
![alt text](imgjobhseet/api13.png)

12. buatlah custom request dengan nama LoginRequest dan Modifikasi isi dari LoginRequest.php<br>
![alt text](imgjobhseet/api14.png)
![alt text](imgjobhseet/api15.png)

13. Letakkan function login berikut pada file Api/AuthController.php <br>
![alt text](imgjobhseet/api16.png)

14. file routes/api.php dan tambahkan route baru untuk register dan juga login.<br>
![alt text](imgjobhseet/api17.png)

15. ubah semua path {{baseurl}} menjadi path server development<br>
![alt text](imgjobhseet/api18.png)

16. pada header di menu Authorization pada postman dengan format Authorization: bearer <br>
![alt text](imgjobhseet/api19.png)

17. tambahkan fungsi untuk menghapus token sebagai implementasi fitur logout<br>
![alt text](imgjobhseet/api20.png)

18. Tambahkan route pada routes/api.php untuk endpoint logout.<br>
![alt text](imgjobhseet/api21.png)

19. mendapatkan balasan pesan “Tokens revoked” berarti anda telah berhasil<br>
![alt text](imgjobhseet/api22.png)


## Praktikum 2: CRUD dalam RESTful API
# Langkah-Langkah

1. Buatlah migration untuk mendefinisikan tabel todos<br>
![alt text](imgjobhseet/api23.png)

2. Lengkapi fungsi up pada migration todos<br>
![alt text](imgjobhseet/api24.png)

3. Buatlah controller dan model untuk melayani CRUD data todo dari seorang user.
![alt text](imgjobhseet/api25.png)

4. definisi relasi dengan model User<br>
![alt text](imgjobhseet/api26.png)

5. buatlah custom request dan Ubah parent/base class dari TodoRequest menjadi ApiRequest<br>
![alt text](imgjobhseet/api27.png)

6. Lengkapi fungsi authorize sehingga hanya bisa mengijinkan request dan rules<br>
![alt text](imgjobhseet/api28.png)

7. modifikasi penanganan exception untuk mengembalikan respon json jika pemanggilan dilakukan pada API.<br>
![alt text](imgjobhseet/api29.png)

8. Lengkapi proses untuk melakukan CRUD pada resource Todo.<br>
![alt text](imgjobhseet/api30.png)
![alt text](imgjobhseet/api31.png)

9. Tambahkan route resource pada route/api.php<br>
![alt text](imgjobhseet/api32.png)

10. testing postman todos<br>
List   : ![alt text](imgjobhseet/api33.png)<br>
Add    : ![alt text](imgjobhseet/api34.png)<br>
Get    : ![alt text](imgjobhseet/api35.png)<br>
Update : ![alt text](imgjobhseet/api36.png)<br>
Delete : ![alt text](imgjobhseet/api37.png)<br>